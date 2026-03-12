<?php
namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\InvoiceModel;
use App\Models\MenuModel;
use App\Models\Order;
use App\Models\ProductsModel;
use App\Models\User;
use App\Models\VendorModel;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use Spatie\LaravelPdf\Facades\Pdf;
use Barryvdh\DomPDF\Facade\Pdf as DomPDF;

class AdminController extends Controller
{
    public function showLogin(Request $request)
    {
        if (Auth::check()) {
            return redirect()->intended('/dashboard');
        }
        return view('welcome');
    }
    public function checkAuth(Request $request)
    {
        if (Auth::check()) {
            return response()->json(['authenticated' => true], 200);
        }

        return response()->json(['authenticated' => false], 401);
    }
    public function admin_login(Request $request)
    {
        $this->validateLogin($request);

        $key      = Str::lower($request->input('email')) . '|' . $request->ip();
        $remember = $request->filled('remember');

        /*check the limiter*/
        if (RateLimiter::tooManyAttempts($key, 5)) {
            return back()->withInput()->withErrors([
                'limit' => 'Too many login attempts. Please try again in 1 minute.',
            ]);
        }
        /*check the limiter countre increment per request*/
        RateLimiter::hit($key, 60);

        if (Auth::attempt($request->only('email', 'password'), $remember)) {
            RateLimiter::clear($key);
            $request->session()->regenerate();

            $user   = Auth::user();
            $roleId = $user->user_type ?? null;

            $admin_privilage_exits = DB::table('user_roles')->where('id', $roleId)->value('role_type');

            if ($admin_privilage_exits == 'admin' || $admin_privilage_exits == 'superadmin') {
                return redirect()->intended('/dashboard');
            } else {

                Auth::logout();
                $request->session()->invalidate();
                $request->session()->regenerateToken();

                return back()->withInput()->withErrors([
                    'cred' => 'The permision is not given to you for logging in.',
                ]);
            }
        }

        return back()->withInput()->withErrors([
            'cred' => 'The provided credentials are incorrect.',
        ]);
    }
    protected function validateLogin(Request $request)
    {
        $request->validate([
            'email'    => ['required', 'email', 'max:255'],
            'password' => ['required', 'string', 'min:6'],
        ]);
    }

    public function sign_out(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/');
    }
    public function dashboard(Request $request)
    {
        $subQuery = DB::table('ores_imported_from_vendors')
            ->select('vendor_id', DB::raw('MAX(total_purcase_quntinty) as max_quantity'))
            ->groupBy('vendor_id');

        $vendor_list = DB::table('ores_imported_from_vendors as o1')
            ->joinSub($subQuery, 'max_imports', function ($join) {
                $join->on('o1.vendor_id', '=', 'max_imports.vendor_id')
                    ->on('o1.total_purcase_quntinty', '=', 'max_imports.max_quantity');
            })
            ->join('vendors_details as vd', 'o1.vendor_id', '=', 'vd.vendor_id')
            ->join('products as p', 'o1.product_id', '=', 'p.id')
            ->join('vendors as v', 'o1.vendor_id', '=', 'v.id')
            ->where('o1.total_purcase_quntinty', '>=', 500)
            ->paginate(30);

        $orders = Order::paginate(30);

        // $orders = Order::where('created_at', '>=', Carbon::now()->subDays(3))
        // ->paginate(30);

        return view('dashboard', ['vendor_list' => $vendor_list, 'orders' => $orders]);
    }
    public function menu_privilage(Request $request)
    {
        $userData = User::join('user_roles as ur', 'users.user_type', '=', 'ur.id')
            ->select('users.id', 'users.firstname', 'users.lastname', 'users.user_type')
            ->get();

        return view('menu-privilage', ['userData' => $userData]);
    }
    public function getPrivileges(Request $request)
    {
        $userId = $request->input('user_id');

        $menuIds = DB::table('user_menu_permissions')
            ->where('user_id', $userId)
            ->where('can_view', 1)
            ->pluck('menu_id')
            ->toArray();

        return response()->json($menuIds);
    }
    public function saveUserPrivileges(Request $request)
    {
        $request->validate([
            'user_id' => 'required|exists:users,id',
            'menus'   => 'required|array',
            'menus.*' => 'exists:menus,id',
        ]);

        $userId  = $request->input('user_id');
        $menuIds = $request->input('menus');

        $validMenuIds = $this->filterValidPrivileges($menuIds);

        DB::transaction(function () use ($userId, $validMenuIds) {
            $existingMenuIds = DB::table('user_menu_permissions')
                ->where('user_id', $userId)
                ->pluck('menu_id')
                ->toArray();

            $toInsert = array_diff($validMenuIds, $existingMenuIds);
            $toUpdate = array_intersect($validMenuIds, $existingMenuIds);
            $toDelete = array_diff($existingMenuIds, $validMenuIds);

            if (! empty($toDelete)) {
                DB::table('user_menu_permissions')
                    ->where('user_id', $userId)
                    ->whereIn('menu_id', $toDelete)
                    ->delete();
            }

            if (! empty($toInsert)) {
                $insertData = array_map(function ($menuId) use ($userId) {
                    return [
                        'user_id'    => $userId,
                        'menu_id'    => $menuId,
                        'created_at' => now(),
                        'updated_at' => now(),
                    ];
                }, $toInsert);

                DB::table('user_menu_permissions')->insert($insertData);
            }

            if (! empty($toUpdate)) {
                DB::table('user_menu_permissions')
                    ->where('user_id', $userId)
                    ->whereIn('menu_id', $toUpdate)
                    ->update(['updated_at' => now()]);
            }
        });

        return response()->json(['message' => 'Privileges updated successfully']);
    }
    private function filterValidPrivileges(array $menuIds): array
    {
        $menus = MenuModel::all()->keyBy('id');

        $validMenuIds = [];
        foreach ($menuIds as $menuId) {
            $menu = $menus[$menuId] ?? null;
            if (! $menu) {
                continue;
            }

            if ($menu->parent_id == 0) {
                $validMenuIds[] = $menuId;
            } else {
                if (in_array($menu->parent_id, $menuIds)) {
                    $validMenuIds[] = $menuId;
                }
            }
        }

        return array_unique($validMenuIds);
    }
    // public function get_user_list(Request $request)
    // {
    //     $search = $request->searchValue;

    //     // Decode if not a known keyword
    //     if (! in_array($search, ['active', 'inactive', 'all'])) {
    //         $search = base64_decode($search);
    //     }

    //     $query = User::join('user_roles', 'users.user_type', '=', 'user_roles.id')
    //         ->join('user_details', 'users.id', '=', 'user_details.user_id')
    //         ->where('user_roles.role_type', '!=', 'admin')
    //         ->select(
    //             'users.*',
    //             'user_details.address',
    //             'user_details.aadhar_number',
    //             'user_details.aadhar_document',
    //             'user_details.pan_number',
    //             'user_details.pan_document',
    //             'user_details.passport_number',
    //             'user_details.passport_document',
    //             'user_details.gstin',
    //             'user_details.gst_document',
    //             'user_details.bank_details',
    //             'user_details.bank_documents',
    //         );

    //     if ($search && strtolower($search) !== 'all')
    //     {
    //         $query->where(function ($q) use ($search) {

    //             $date = null;
    //             try {
    //                 $date = \Carbon\Carbon::createFromFormat('m/d/Y', $search)->format('Y-m-d');
    //             } catch (\Exception $e) {}

    //             $lowerSearch = strtolower($search);
    //             if ($lowerSearch === 'active') {
    //                 $q->where('users.status', '=', '1');
    //             } elseif ($lowerSearch === 'inactive') {
    //                 $q->where('users.status', '=', '0');
    //             } else {
    //                 $q->where(function ($subQ) use ($search) {
    //                     $subQ->where('users.firstname', 'like', "%{$search}%")
    //                         ->orWhere('users.lastname', 'like', "%{$search}%")
    //                         ->orWhere('users.email', 'like', "%{$search}%")
    //                         ->orWhere('users.phone_number', 'like', "%{$search}%");
    //                 });

    //                 if ($date) {
    //                     $q->orWhereDate('users.created_at', $date);
    //                 }
    //             }
    //         });
    //     }

    //     $user_list = $query->orderBy('users.id', 'desc')->paginate(15);

    //     return view('user-lists', ['user_list' => $user_list]);
    // }

    public function get_user_list(Request $request)
    {
        $search = $request->searchValue;

        // Decode if not a known keyword
        if (! in_array($search, ['active', 'inactive', 'all'])) {
            $search = base64_decode($search);
        }

        $query = User::join('user_roles', 'users.user_type', '=', 'user_roles.id')
            ->join('user_details', 'users.id', '=', 'user_details.user_id')
            ->where('user_roles.role_type', '!=', 'admin')
            ->select(
                'users.*',
                'user_details.address',
                'user_details.aadhar_number',
                'user_details.aadhar_document',
                'user_details.pan_number',
                'user_details.pan_document',
                'user_details.passport_number',
                'user_details.passport_document',
                'user_details.gstin',
                'user_details.gst_document',
                'user_details.bank_details',
                'user_details.bank_documents'
            );

        if ($search && strtolower($search) !== 'all') {
            $query->where(function ($q) use ($search) {

                $date = null;
                try {
                    $date = \Carbon\Carbon::createFromFormat('m/d/Y', $search)->format('Y-m-d');
                } catch (\Exception $e) {}

                $lowerSearch = strtolower($search);
                if ($lowerSearch === 'active') {
                    $q->where('users.status', '=', '1');
                } elseif ($lowerSearch === 'inactive') {
                    $q->where('users.status', '=', '0');
                } else {
                    $q->where(function ($subQ) use ($search) {
                        $subQ->where('users.firstname', 'like', "%{$search}%")
                            ->orWhere('users.lastname', 'like', "%{$search}%")
                            ->orWhere('users.email', 'like', "%{$search}%")
                            ->orWhere('users.phone_number', 'like', "%{$search}%");
                    });

                    if ($date) {
                        $q->orWhereDate('users.created_at', $date);
                    }
                }
            });
        }

        $user_list = $query->orderBy('users.id', 'desc')->paginate(15);
// dd($user_list);
        foreach ($user_list as $user) {
            $fields = [
                $user->firstname,
                $user->lastname,
                $user->phone_number,
                $user->email,
                $user->address,
                $user->aadhar_number ?: $user->pan_number ?: $user->passport_number,
            ];

            $totalFields  = count($fields);
            $filledFields = collect($fields)->filter(fn($value) => ! empty(trim($value)))->count();

            $user->profile_percentage = round(($filledFields / $totalFields) * 100);
        }
        // dd($user_list);
        return view('user-lists', ['user_list' => $user_list]);
    }

    // Delete single customer
    public function delete(Request $request)
    {
        $user = User::find($request->id);

        if ($user) {
            // Delete related user_details first
            DB::table('user_details')->where('user_id', $user->id)->delete();

            // Now delete the user
            $user->delete();

            return response()->json(['success' => true]);
        }

        return response()->json(['success' => false], 400);
    }

    // Bulk delete customers
    public function bulkDelete(Request $request)
    {
        $ids = $request->ids;

        if (! empty($ids)) {
            // Delete related user_details first
            DB::table('user_details')->whereIn('user_id', $ids)->delete();

            // Now delete users
            User::whereIn('id', $ids)->delete();

            return response()->json(['success' => true]);
        }

        return response()->json(['success' => false], 400);
    }
    // Export customers as CSV
    public function export()
    {
        $headers = [
            'Content-Type'        => 'text/csv',
            'Content-Disposition' => 'attachment; filename="customers.csv"',
        ];

        $columns  = ['ID', 'First Name', 'Last Name', 'Email', 'Phone', 'Status', 'Created At'];
        $callback = function () use ($columns) {
            $file = fopen('php://output', 'w');
            fputcsv($file, $columns);

            User::chunk(100, function ($users) use ($file) {
                foreach ($users as $user) {
                    fputcsv($file, [
                        $user->id,
                        $user->firstname,
                        $user->lastname,
                        $user->email,
                        $user->phone_number,
                        $user->status ? 'Active' : 'In Active',
                        \Carbon\Carbon::parse($user->created_at)->format('m/d/Y'),
                    ]);
                }
            });

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }
    public function index(Request $request)
    {
        $query = User::join('user_roles', 'users.user_type', '=', 'user_roles.id')
            ->where('user_roles.role_type', '!=', 'admin')
            ->select('users.*');

        // Apply search filter
        if ($request->has('search') && $request->search) {
            $search = $request->search;

            // Try to parse the search term as a date (e.g., 08/18/2023)
            $formattedDate = null;
            try {
                $formattedDate = Carbon::createFromFormat('m/d/Y', $search)->format('Y-m-d');
            } catch (\Exception $e) {
                // Not a valid date, skip date search
            }

            $query->where(function ($q) use ($search, $formattedDate) {
                $q->where('firstname', 'like', "%{$search}%")
                    ->orWhere('lastname', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%")
                    ->orWhere('phone_number', 'like', "%{$search}%");

                if ($formattedDate) {
                    $q->orWhereDate('created_at', $formattedDate);
                }
            });
        }

        // Apply status filter (only for explicit 0 or 1)
        if ($request->has('status') && in_array($request->status, ['0', '1'])) {
            $query->where('status', $request->status);
        }

        $user_list = $query->orderBy('users.id', 'desc')->paginate(15);

        if ($request->ajax()) {
            return response()->json([
                'data'       => $user_list->items(), // Send only the data items
                'pagination' => $user_list->appends($request->query())->links('pagination::bootstrap-5')->render(),
            ], 200);
        }

        return view('user-lists', compact('user_list'));
    }
    public function add_products_view(Request $request)
    {
        return view('add-product');
    }
    public function add_products(Request $request)
    {
        $validated = $request->validate([
            'product_title'       => 'required',
            'product_description' => 'required',
            'product_usage'       => 'required',
            'product_slug'        => 'required',
            'per_unit_price'      => 'required',
            'in_stock'            => 'nullable',
            'main_image'          => 'required|image',
            'product_images.*'    => 'nullable|image',
            'category'            => 'required',
            'compositions'        => 'nullable',
        ]);

        if ($request->hasFile('main_image')) {
            $mainImage     = $request->file('main_image');
            $mainExtension = $mainImage->getClientOriginalExtension();
            $mainImageName = time() . '.' . $mainExtension;
            $destination   = public_path('images/ProductMainImages');

            if (! file_exists($destination)) {
                mkdir($destination, 0777, true);
            }

            $mainImage->move($destination, $mainImageName);
            $mainImagePath = $mainImageName;
        }

        $productData = [
            'name'           => $request->product_title,
            'description'    => $request->product_description,
            'uses_app'       => $request->product_usage,
            'slug'           => $request->product_slug,
            'price_per_unit' => $request->per_unit_price,
            'catg_id'        => $request->category,
            'in_stock'       => $request->has('in_stock') ? '1' : '0',
            'product_image'  => $mainImagePath,
            'compositions'   => $request->compositions,
            'created_at'     => now(),
            'updated_at'     => now(),
        ];

        $productId = DB::table('products')->insertGetId($productData);

        if ($request->hasFile('product_images')) {
            foreach ($request->file('product_images') as $index => $image) {
                if ($image->isValid()) {
                    $extension   = $image->getClientOriginalExtension();
                    $imageName   = time() . '_' . $index . '.' . $extension;
                    $destination = public_path('images/ProductGalleryImages');

                    if (! file_exists($destination)) {
                        mkdir($destination, 0777, true);
                    }

                    $image->move($destination, $imageName);
                    $imagePath = $imageName;

                    DB::table('product_images')->insert([
                        'product_id' => $productId,
                        'image_url'  => $imagePath,
                        'created_at' => now(),
                    ]);
                } else {
                    return back()->withErrors(['upload' => 'Invalid file uploaded.']);
                }
            }
        }

        return redirect()->back()->with('success', 'Product added successfully!');
    }
    public function checkSlug(Request $request)
    {
        $slug   = $request->input('slug');
        $exists = ProductsModel::where('slug', $slug)->exists();
        return response()->json(['exists' => $exists]);
    }
    public function all_products(Request $request)
    {
        $product_list = ProductsModel::join('categories', 'products.catg_id', '=', 'categories.id')
            ->select('products.*', 'categories.name as category_name')
            ->get();

        return view('all-products', ['product_list' => $product_list]);
    }
    public function profile_overview(Request $request)
    {
        return view('profile-overview');
    }
    public function updateStockStatus(Request $request)
    {
        $product = ProductsModel::find($request->id);

        if (! $product) {
            return response()->json(['success' => false, 'message' => 'Product not found.']);
        }

        $product->status = $request->status;
        $product->save();

        return response()->json(['success' => true]);
    }

    public function edit_product($id)
    {
        $product    = ProductsModel::where('id', $id)->first();
        $categories = DB::table('categories')->get(); // Assuming a categories table
        return view('edit-product', compact('product', 'categories'));
    }

    public function update_product(Request $request, $id)
    {
        $validated = $request->validate([
            'product_title'       => 'required',
            'product_description' => 'required',
            'product_usage'       => 'required',
            'product_slug'        => 'required',
            'per_unit_price'      => 'required',
            'in_stock'            => 'nullable',
            'main_image'          => 'nullable',
            'product_images.*'    => 'nullable',
            'category'            => 'required',
            'removed_images'      => 'nullable',
            'status'              => 'required',
            'compositions'        => 'nullable',
        ]);

        $productData = [
            'name'           => $request->product_title,
            'description'    => $request->product_description,
            'uses_app'       => $request->product_usage,
            'slug'           => $request->product_slug,
            'price_per_unit' => $request->per_unit_price,
            'total_stock'    => $request->total_stock,
            'catg_id'        => $request->category,
            'in_stock'       => $request->has('in_stock') ? '1' : '0',
            'compositions'   => $request->compositions,
            'status'         => $request->status,
            'updated_at'     => now(),
        ];

        if ($request->hasFile('main_image')) {
            $mainImage     = $request->file('main_image');
            $mainExtension = $mainImage->getClientOriginalExtension();
            $mainImageName = time() . '.' . $mainExtension;
            $destination   = public_path('images/ProductMainImages');
            if (! file_exists($destination)) {
                mkdir($destination, 0777, true);
            }
            $mainImage->move($destination, $mainImageName);
            $productData['product_image'] = $mainImageName;

            // Delete old main image if exists
            $oldImage = DB::table('products')->where('id', $id)->value('product_image');
            if ($oldImage && file_exists(public_path('images/ProductMainImages/' . $oldImage))) {
                unlink(public_path('images/ProductMainImages/' . $oldImage));
            }
        }

        // Update product
        DB::table('products')->where('id', $id)->update($productData);

        // Handle removed gallery images
        if ($request->filled('removed_images')) {
            $removedImages = json_decode($request->removed_images, true);
            if (! empty($removedImages)) {
                $images = DB::table('product_images')->whereIn('id', $removedImages)->get();
                foreach ($images as $image) {
                    if (file_exists(public_path('images/ProductGalleryImages/' . $image->image_url))) {
                        unlink(public_path('images/ProductGalleryImages/' . $image->image_url));
                    }
                }
                DB::table('product_images')->whereIn('id', $removedImages)->delete();
            }
        }

        // Handle new gallery images
        if ($request->hasFile('product_images')) {
            foreach ($request->file('product_images') as $index => $image) {
                if ($image->isValid()) {
                    $extension   = $image->getClientOriginalExtension();
                    $imageName   = time() . '_' . $index . '.' . $extension;
                    $destination = public_path('images/ProductGalleryImages');
                    if (! file_exists($destination)) {
                        mkdir($destination, 0777, true);
                    }
                    $image->move($destination, $imageName);
                    DB::table('product_images')->insert([
                        'product_id' => $id,
                        'image_url'  => $imageName,
                        'created_at' => now(),
                    ]);
                }
            }
        }

        return redirect()->back()->with('success', 'Product updated successfully!');
    }
    public function vendors(Request $request)
    {
        $vendor_list = VendorModel::join('vendors_details', 'vendors.id', '=', 'vendors_details.vendor_id')
            ->select(
                'vendors.*',
                'vendors_details.address',
                'vendors_details.aadhar_number',
                'vendors_details.aadhar_document',
                'vendors_details.pan_number',
                'vendors_details.pan_document',
                'vendors_details.passport_number',
                'vendors_details.passport_document',
                'vendors_details.gstin',
                'vendors_details.gst_document',
                'vendors_details.bank_details',
                'vendors_details.bank_documents',
                'vendors_details.company_name',
            )->paginate(15);

        return view('vendors', ['vendor_list' => $vendor_list]);
    }
    public function add_vendors(Request $request)
    {
        return view('add-vendors');
    }
    public function create_vendors(Request $request)
    {
        $rules = [
            'firstName'     => 'required',
            'lastName'      => 'required',
            'phone'         => 'required',
            'email'         => 'required',
            'address'       => 'required',
            'state'         => 'required',
            'zip'           => 'required',
            'country'       => 'required',
            'aadhaar'       => 'required',
            'pan'           => 'required',
            'gstin'         => 'nullable',
            'bankName'      => 'required',
            'accountNumber' => 'required',
            'ifsc'          => 'required',
            'accountHolder' => 'required',
            'profileImage'  => 'nullable|file',
            'aadhaarDoc'    => 'nullable|file',
            'panDoc'        => 'nullable|file',
            'bankDoc'       => 'nullable|file',
        ];

        $validator = Validator::make($request->all(), $rules);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        try {
            DB::beginTransaction();

            $filePaths = [
                'profileImage' => null,
                'aadhaarDoc'   => null,
                'panDoc'       => null,
                'bankDoc'      => null,
            ];

            foreach (['profileImage', 'aadhaarDoc', 'panDoc', 'bankDoc'] as $fileField) {
                if ($request->hasFile($fileField)) {
                    $file = $request->file($fileField);

                    if ($fileField === 'profileImage') {
                        $fileName    = time() . '_profile.' . $file->getClientOriginalExtension();
                        $destination = public_path('/images/logos');
                    } else {
                        $fileName    = time() . '_docs_' . $fileField . '.' . $file->getClientOriginalExtension();
                        $destination = public_path('assets/documents');
                    }

                    if (! file_exists($destination)) {
                        mkdir($destination, 0777, true);
                    }

                    $file->move($destination, $fileName);
                    $filePaths[$fileField] = $fileName;
                } else {
                    // No file uploaded for this field
                    $filePaths[$fileField] = null;
                }
            }

            $vendorData = [
                'firstname'     => $request->firstName,
                'lastname'      => $request->lastName,
                'phone_number'  => $request->phone,
                'email'         => $request->email,
                'profile_photo' => $filePaths['profileImage'],
                'status'        => '1',
                'added_by'      => Auth::user()->id,
            ];

            $vendorId = VendorModel::insertGetId($vendorData);

            $vendorDetailsData = [
                'vendor_id'       => $vendorId,
                'address'         => $request->address,
                'state'           => $request->state,
                'pincode'         => $request->zip,
                'company_name'    => $request->companyName,
                'country'         => $request->country,
                'aadhar_number'   => $request->aadhaar,
                'pan_number'      => $request->pan,
                'gstin'           => $request->gstin,
                'bank_details'    => json_encode([
                    'bank_name'      => $request->bankName,
                    'account_number' => $request->accountNumber,
                    'ifsc'           => $request->ifsc,
                    'account_holder' => $request->accountHolder,
                ]),
                'aadhar_document' => $filePaths['aadhaarDoc'],
                'pan_document'    => $filePaths['panDoc'],
                'bank_documents'  => $filePaths['bankDoc'],
            ];

            DB::table('vendors_details')->insert($vendorDetailsData);

            DB::commit();

            return redirect()->back()->with('success', 'Vendor created successfully');

        } catch (\Exception $e) {
            DB::rollBack();

            Log::error('Vendor creation failed', [
                'error' => $e->getMessage(),
                'line'  => $e->getLine(),
                'file'  => $e->getFile(),
            ]);

            return redirect()->back()->with('error', 'Failed to create vendor: ' . $e->getMessage());
        }
    }

    public function import_from_vendors(Request $request)
    {
        $product_list = ProductsModel::join('categories', 'products.catg_id', '=', 'categories.id')
            ->select('products.*', 'categories.name as category_name')
            ->get();

        $vendor_list = VendorModel::join('vendors_details', 'vendors.id', '=', 'vendors_details.vendor_id')
            ->select(
                'vendors.firstname',
                'vendors.lastname',
                'vendors_details.id as vendor_id',
            )->paginate(15);

        return view('import-from-vendors', ['product_list' => $product_list, 'vendor_list' => $vendor_list]);
    }
    public function import_from_vendors_post(Request $request)
    {
        $rules = [
            'product'   => 'required',
            'quantinty' => 'required',
            'vendor'    => 'required',
        ];

        $fileName = '';

        try {
            if ($request->hasFile('document')) {
                $file     = $request->file('document');
                $fileName = time() . '_docs' . '.' . $file->getClientOriginalExtension();

                $destination = public_path('/assets/documents');

                if (! file_exists($destination)) {
                    mkdir($destination, 0777, true);
                }

                $file->move($destination, $fileName);
            }

            DB::beginTransaction();

            $ImportData = [
                'vendor_id'              => $request->vendor,
                'product_id'             => $request->product,
                'total_purcase_quntinty' => $request->quantity,
                'created_at'             => $request->orderDate,
                'product_document'       => $fileName,
                'add_to_stock'           => $request->addToStock ?? '1',
                'added_by'               => Auth::user()->id,
                'price_per_quantinty'    => $request->UnitPrice,
            ];
            DB::table('ores_imported_from_vendors')->insert($ImportData);

            $total_stock = ProductsModel::where('id', $request->product)->value('total_stock');

            $total_stock += $request->quantity;

            ProductsModel::where('id', $request->product)->update(['total_stock' => $total_stock]);

            DB::commit();
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->with('error', 'Failed to create vendor: ' . $e->getMessage());
        }
        return redirect()->back()->with('success', 'Imported successfully');
    }
    public function imported_ores(Request $request)
    {
        $import_log = DB::table('ores_imported_from_vendors')
            ->join('vendors', 'ores_imported_from_vendors.vendor_id', '=', 'vendors.id')
            ->join('products', 'ores_imported_from_vendors.product_id', '=', 'products.id')
            ->join('users', 'ores_imported_from_vendors.added_by', '=', 'users.id')
            ->select(
                'ores_imported_from_vendors.*',
                'vendors.firstname as vendorFirstname',
                'vendors.lastname as vendorLastname',
                'users.firstname as userFirstname',
                'users.lastname as userLastname',
                'products.name as pname'
            )
            ->orderByDesc('ores_imported_from_vendors.created_at')
            ->paginate(30);

        return view('importlog', ['import_log' => $import_log]);
    }
    public function orders(Request $request)
    {
        $orders = Order::paginate(30);
        return view('orders', ['orders' => $orders]);
    }
    public function invoice(Request $request)
    {
        if (! $request->orderid) {
            return redirect()->back()->with('error', 'Order Id is required');
        }

        $order_data = Order::where('orders.orderid', '=', $request->orderid)
            ->leftJoin('ordered_products', 'orders.orderid', '=', 'ordered_products.order_id')
            ->join('users', 'orders.user_id', '=', 'users.id')
            ->join('user_details', 'orders.user_id', '=', 'user_details.user_id')
            ->select('orders.*', 'ordered_products.*', 'orders.created_at as orderDate', 'users.*', 'user_details.*')
            ->get();

        return view('invoice', ['order_data' => $order_data]);
    }
    public function invoice_status(Request $request)
    {
        $orderId = $request->orderId;

        if ($orderId) {
            $status = InvoiceModel::where('order_id', '=', $orderId)->first();

            if (! empty($status)) {
                $status = 'found';
            } else {
                $status = 'notfound';
            }

            return response()->json([
                'status' => $status,
            ]);
        }
        return response()->json([
            'status' => 'Order Id is required',
        ]);
    }
    public function order_details(Request $request)
    {
        $order_data = DB::table('ordered_products')
            ->join('orders', 'ordered_products.order_id', '=', 'orders.orderid')
            ->join('products', 'ordered_products.product_id', '=', 'products.id')
            ->select('orders.tracking_id as tracking_id', 'orders.tracking_url as tracking_url', 'orders.shipment_partner as shipmentPartner', 'orders.status as orderStatus', 'orders.orderid as OrderId', 'orders.created_at as orderdate', 'ordered_products.*', 'products.*')
            ->where('order_id', '=', $request->orderid)->get();

        return view('order-details', ['order_data' => $order_data]);
    }
    public function shipment_update(Request $request)
    {
        try {
            Order::where('orderid', $request->orderId)
                ->update([
                    'shipment_partner' => $request->partnerName,
                    'tracking_url'     => $request->trackingUrl,
                    'tracking_id'      => $request->trackingId,
                    'updated_at'       => now(),
                ]);

            return response()->json(['success' => true, 'message' => 'Shipment updated successfully.']);

        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => 'Failed to update: ' . $e->getMessage()], 500);
        }
    }
    public function update_order_status(Request $request)
    {
        $validated = $request->validate([
            'orderId' => 'required',
            'status'  => 'required',
        ]);

        try {
            Order::where('orderid', $validated['orderId'])
                ->update([
                    'status'     => $validated['status'],
                    'updated_at' => now(),
                ]);

            return response()->json(['success' => true, 'status' => $validated['status'], 'orderId' => $validated['orderId']]);

        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => 'Failed to update: ' . $e->getMessage()], 500);
        }
    }
    public function save(Request $request)
    {
        // dd($request->all());
        try {
            $validated = $request->validate([
                'invoice_date'     => 'required',
                'invoice_number'   => 'required',
                'order_by'         => 'required',
                'order_date'       => 'required',
                'phone_number'     => 'required',
                'email'            => 'required',
                'state'            => 'nullable',
                'country'          => 'nullable',
                'pincode'          => 'nullable',
                'address'          => 'nullable',
                'shipment_partner' => 'nullable',
                'tracking_url'     => 'nullable',
                'tracking_id'      => 'nullable',
                'order_id'         => 'required',
            ]);

            $invoice = InvoiceModel::where('order_id', $request->order_id)
                ->first();

            if ($invoice) {
                // Update existing invoice
                $invoice->update([
                    'invoice_date'     => $request->invoice_date,
                    'invoice_number'   => $request->invoice_number,
                    'order_by'         => $request->order_by,
                    'order_date'       => $request->order_date,
                    'phone_number'     => $request->phone_number,
                    'email'            => $request->email,
                    'state'            => $request->state,
                    'country'          => $request->country,
                    'pincode'          => $request->pincode,
                    'address'          => $request->address,
                    'shipment_partner' => $request->shipment_partner,
                    'tracking_url'     => $request->tracking_url,
                    'tracking_id'      => $request->tracking_id,
                ]);
            } else {
                // Create new invoice
                InvoiceModel::create([
                    'order_id'         => $request->order_id,
                    'invoice_date'     => $request->invoice_date,
                    'invoice_number'   => $request->invoice_number,
                    'order_by'         => $request->order_by,
                    'order_date'       => $request->order_date,
                    'phone_number'     => $request->phone_number,
                    'email'            => $request->email,
                    'state'            => $request->state,
                    'country'          => $request->country,
                    'pincode'          => $request->pincode,
                    'address'          => $request->address,
                    'shipment_partner' => $request->shipment_partner,
                    'tracking_url'     => $request->tracking_url,
                    'tracking_id'      => $request->tracking_id,
                ]);
            }

            return response()->json(['success' => true, 'orderid' => $request->order_id]);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => 'An error occurred: ' . $e->getMessage()], 500);
        }
    }
    public function show($order_id)
    {
        try
        {
            $invoice      = InvoiceModel::where('order_id', $order_id)->first();
            $product_data = DB::table('ordered_products')->where('order_id', $order_id)->get();

            return view('view-invoice', [
                'product_data' => $product_data,
                'order_data'   => $invoice,
            ]);

        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'An error occurred: ' . $e->getMessage());
        }
    }

    public function downloadInvoice($orderid)
    {
        $order_data   = InvoiceModel::where('order_id', $orderid)->first();
        $product_data = DB::table('ordered_products')->where('order_id', $orderid)->get();

        $pdf = DomPDF::setOptions(['isRemoteEnabled' => true, 'isHtml5ParserEnabled' => true])
            ->loadView('download-invoice', compact('order_data', 'product_data'))
            ->setPaper('a4', 'portrait');

        return $pdf->download('invoice_' . $orderid . '.pdf');
    }
    public function edit_vendor($vendor_id)
    {
        try
        {
            $vendor = VendorModel::join('vendors_details', 'vendors.id', '=', 'vendors_details.vendor_id')
                ->where('vendors.id', '=', $vendor_id)
                ->first();
            return view('edit-vendor', compact('vendor'));

        } catch (\Exception $e) {
            Log::error('Failed to fetch vendor for editing', [
                'error' => $e->getMessage(),
                'line'  => $e->getLine(),
                'file'  => $e->getFile(),
            ]);

        }
    }
    public function update_vendor(Request $request)
    {
        $rules = [
            'firstName'     => 'required',
            'lastName'      => 'required',
            'phone'         => 'required',
            'email'         => 'required',
            'address'       => 'required',
            'state'         => 'required',
            'zip'           => 'required',
            'country'       => 'required',
            'aadhaar'       => 'required',
            'pan'           => 'required',
            'gstin'         => 'nullable',
            'bankName'      => 'required',
            'accountNumber' => 'required',
            'ifsc'          => 'required',
            'accountHolder' => 'required',
            'profileImage'  => 'nullable|file',
            'aadhaarDoc'    => 'nullable|file',
            'panDoc'        => 'nullable|file',
            'bankDoc'       => 'nullable|file',
        ];

        $validator = Validator::make($request->all(), $rules);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        try {
            DB::beginTransaction();

            $vendor        = VendorModel::findOrFail($request->vendor_id);
            $vendorDetails = DB::table('vendors_details')->where('vendor_id', $request->vendor_id)->first();

            $filePaths = [
                'profileImage' => $vendor->profile_photo,
                'aadhaarDoc'   => null,
                'panDoc'       => null,
                'bankDoc'      => null,
            ];

            if ($vendorDetails) {
                $filePaths['aadhaarDoc'] = $vendorDetails->aadhar_document;
                $filePaths['panDoc']     = $vendorDetails->pan_document;
                $filePaths['bankDoc']    = $vendorDetails->bank_documents;
            }

            foreach (['profileImage', 'aadhaarDoc', 'panDoc', 'bankDoc'] as $fileField) {
                if ($request->hasFile($fileField)) {
                    $file = $request->file($fileField);

                    if ($fileField === 'profileImage') {
                        $fileName    = time() . '_profile.' . $file->getClientOriginalExtension();
                        $destination = public_path('/images/logos');
                    } else {
                        $fileName    = time() . '_docs_' . $fileField . '.' . $file->getClientOriginalExtension();
                        $destination = public_path('assets/documents');
                    }

                    if (! file_exists($destination)) {
                        mkdir($destination, 0777, true);
                    }

                    $file->move($destination, $fileName);
                    $filePaths[$fileField] = $fileName;
                }
            }

            $vendorData = [
                'firstname'     => $request->firstName,
                'lastname'      => $request->lastName,
                'phone_number'  => $request->phone,
                'email'         => $request->email,
                'profile_photo' => $filePaths['profileImage'],
                'added_by'      => Auth::user()->id,
            ];

            VendorModel::where('id', $request->vendor_id)->update($vendorData);

            $vendorDetailsData = [
                'vendor_id'       => $request->vendor_id,
                'address'         => $request->address,
                'state'           => $request->state,
                'pincode'         => $request->zip,
                'company_name'    => $request->companyName,
                'country'         => $request->country,
                'aadhar_number'   => $request->aadhaar,
                'pan_number'      => $request->pan,
                'gstin'           => $request->gstin,
                'bank_details'    => json_encode([
                    'bank_name'      => $request->bankName,
                    'account_number' => $request->accountNumber,
                    'ifsc'           => $request->ifsc,
                    'account_holder' => $request->accountHolder,
                ]),
                'aadhar_document' => $filePaths['aadhaarDoc'],
                'pan_document'    => $filePaths['panDoc'],
                'bank_documents'  => $filePaths['bankDoc'],
            ];

            DB::table('vendors_details')->where('vendor_id', $request->vendor_id)->update($vendorDetailsData);

            DB::commit();

            return redirect()->back()->with('success', 'Vendor updated successfully');

        } catch (\Exception $e) {
            DB::rollBack();

            Log::error('Vendor update failed', [
                'error' => $e->getMessage(),
                'line'  => $e->getLine(),
                'file'  => $e->getFile(),
            ]);

            return redirect()->back()->with('error', 'Failed to update vendor: ' . $e->getMessage());
        }
    }
    public function delete_vendor(Request $request)
    {
        DB::beginTransaction();
        try {

            DB::table('vendors_details')->where('vendor_id', $request->vendorid)->delete();
            VendorModel::findOrFail($request->vendorid)->delete();

            DB::commit();
            return redirect()->back()->with('success', 'Vendor deleted successfully.');
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->with('error', 'Error deleting vendor.');
        }
    }
    public function tag_manager(Request $request)
    {
        $page_url = DB::table('pages')
            ->get();
        return view('tag-manager', ['page_url' => $page_url]);
    }

    public function getTags($page_id)
    {
        try {
            $page = DB::table('pages')
                ->join('page_tags', 'pages.id', '=', 'page_tags.page_id')
                ->select('page_tags.head_tags', 'page_tags.body_tags', 'page_tags.meta_title', 'page_tags.meta_keywords', 'page_tags.meta_description', 'page_tags.og_title', 'page_tags.og_description', 'page_tags.og_image_url', 'pages.id as page_id')
                ->where('pages.id', $page_id)
                ->first();

            return response()->json([
                'success' => true,
                'data'    => [
                    'meta_title'       => $page->meta_title ?? '',
                    'meta_keywords'    => $page->meta_keywords ?? '',
                    'meta_description' => $page->meta_description ?? '',
                    'og_title'         => $page->og_title ?? '',
                    'og_description'   => $page->og_description ?? '',
                    'og_image_url'     => $page->og_image_url ?? '',
                    'page_id'          => $page->page_id ?? '',
                    'head_tags'        => $page->head_tags ?? '',
                    'body_tags'        => $page->body_tags ?? '',
                ],
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error occurred: ' . $e->getMessage(),
            ], 500);
        }
    }
    public function saveTags(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'page_name'        => 'required',
            'meta_title'       => 'nullable',
            'meta_keywords'    => 'nullable',
            'meta_description' => 'nullable',
            'og_title'         => 'nullable',
            'og_description'   => 'nullable',
            'og_image_url'     => 'nullable',
            'head_tags'        => 'nullable',
            'body_tags'        => 'nullable',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors'  => $validator->errors(),
            ]);
        }

        try {
            $pageId = $request->input('page_name');
            $data   = [
                'meta_title'       => $request->input('meta_title') ?? '',
                'meta_keywords'    => $request->input('meta_keywords') ?? '',
                'meta_description' => $request->input('meta_description') ?? '',
                'og_title'         => $request->input('og_title') ?? '',
                'og_description'   => $request->input('og_description') ?? '',
                'og_image_url'     => $request->input('og_image_url') ?? '',
                'head_tags'        => $request->input('head_tags') ?? '',
                'body_tags'        => $request->input('body_tags') ?? '',
            ];

            $exists = DB::table('page_tags')
                ->where('page_id', $pageId)
                ->exists();

            if ($exists) {
                DB::table('page_tags')
                    ->where('page_id', $pageId)
                    ->update($data);
            } else {
                $data['page_id'] = $pageId;
                DB::table('page_tags')->insert($data);
            }

            return response()->json([
                'success' => true,
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error occurred: ' . $e->getMessage(),
            ], 500);
        }
    }
    public function manage_content(Request $request)
    {
        $groupedData = DB::table('website_content_management')
            ->get()
            ->groupBy('key_s')
            ->toArray();

// dd($groupedData);
        return view('manage-content', compact('groupedData'));
    }
    public function testimonials(Request $request)
    {
        $query = DB::table('testimonials');

        if ($request->has('searchValue')) {
            $searchValue = base64_decode($request->searchValue);
            $query->where(function ($q) use ($searchValue) {
                $q->where('name', 'like', "%{$searchValue}%")
                    ->orWhere('company', 'like', "%{$searchValue}%");
            });
        }

        if ($request->has('status') && $request->status !== 'all') {
            $query->where('is_active', $request->status === 'active' ? 1 : 0);
        }

        $testimonials = $query->orderBy('id', 'desc')->paginate(15);
        // dd($testimonials);
        return view('testimonials', compact('testimonials'));
    }

    public function store(Request $request)
    {
        try 
        {
            $validated = $request->validate([
                'name'        => 'required|string|max:255',
                'designation' => 'required|string|max:255',
                'company'     => 'required|string|max:255',
                'testimonial' => 'required|string',
                'image'       => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            ]);

            $data = [
                'name'        => $validated['name'],
                'designation' => $validated['designation'],
                'company'     => $validated['company'],
                'testimonial' => $validated['testimonial'],
                'is_active'   => 1,
            ];

            if ($request->hasFile('image')) {
                $image = $request->file('image');
                $imageName = time() . '_' . $image->getClientOriginalName();
            
                $destinationPath = 'D:/OdishaOreHub/src/assets/image/';
            
                if (!file_exists($destinationPath)) {
                    mkdir($destinationPath, 0755, true);
                }
            
                $image->move($destinationPath, $imageName);
            
                $data['image'] = $imageName;
            }

            DB::table('testimonials')->insert($data);

            return response()->json([
                'success' => true,
                'message' => 'Testimonial added successfully',
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
            ], 500);
        }
    }

    public function delete_testimonials($id)
    {
        $testimonial = DB::table('testimonials')->where('id', $id)->delete();
        return response()->json(['success' => true]);
    }
}
