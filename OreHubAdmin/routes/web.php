<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\TestController;
use App\Http\Middleware\CheckUserAuthenticated;
use Illuminate\Support\Facades\Route;

Route::get('/', [AdminController::class, 'showLogin'])->name('login');
Route::post('/login', [AdminController::class, 'admin_login']);
#Authenticated Routes
Route::middleware([CheckUserAuthenticated::class])->group(function () {
    Route::get('/dashboard', [AdminController::class, 'dashboard']);
    Route::get('/sign-out', [AdminController::class, 'sign_out']);
    Route::get('/menu-privilage', [AdminController::class, 'menu_privilage']);
    Route::post('/get-user-privileges', [AdminController::class, 'getPrivileges']);
    Route::post('/save-user-privileges', [AdminController::class, 'saveUserPrivileges'])->name('save-user-privileges');
    Route::get('/all-buyers', [AdminController::class, 'get_user_list']);
    Route::get('/all-buyers/{searchValue}', [AdminController::class, 'get_user_list']);
    Route::get('/customers/filter', [AdminController::class, 'index'])->name('customers.filter');
    Route::post('/customers/delete', [AdminController::class, 'delete'])->name('customers.delete');
    Route::post('/customers/bulk-delete', [AdminController::class, 'bulkDelete'])->name('customers.bulkDelete');
    Route::get('/customers/export', [AdminController::class, 'export'])->name('customers.export');
    Route::get('/add-products-view', [AdminController::class, 'add_products_view']);
    Route::post('/add-products', [AdminController::class, 'add_products']);
    Route::post('/check-slug', [AdminController::class, 'checkSlug'])->name('check-slug');
    Route::get('/all-products', [AdminController::class, 'all_products']);
    Route::get('/profile-overview', [AdminController::class, 'profile_overview']);
    Route::post('/update-product-status', [AdminController::class, 'updateStockStatus']);
    Route::get('/edit-product/{id}', [AdminController::class, 'edit_product'])->name('edit_product');
    Route::put('/update-product/{id}', [AdminController::class, 'update_product'])->name('update_product');
    Route::get('/all-vendors', [AdminController::class, 'vendors'])->name('vendors');
    Route::get('/add-vendors', [AdminController::class, 'add_vendors'])->name('add.vendors');
    Route::post('/create-vendor', [AdminController::class, 'create_vendors'])->name('create.vendors');
    Route::get('/import-ores-from-vendor', [AdminController::class, 'import_from_vendors'])->name('import.vendors');
    Route::post('/import-vendors-post', [AdminController::class, 'import_from_vendors_post'])->name('import.post');
    Route::get('/imported-oers', [AdminController::class, 'imported_ores'])->name('imported.ores');
    Route::get('/all-orders', [AdminController::class, 'orders'])->name('orders');
    Route::get('/generate-invoice/{orderid}', [AdminController::class, 'invoice'])->name('invoice');
    Route::post('/get-invoice-status', [AdminController::class, 'invoice_status'])->name('invoice.status');
    Route::get('/order-details/{orderid}', [AdminController::class, 'order_details'])->name('order.details');
    Route::post('/update-shipment', [AdminController::class, 'shipment_update']);
    Route::post('/update-order-status', [AdminController::class, 'update_order_status']);
    Route::post('/invoice/save', [AdminController::class, 'save'])->name('invoice.save');
    Route::get('/view-invoice/{orderid}', [AdminController::class, 'show'])->name('invoice.view');
    Route::get('/download-invoice/{orderid}', [AdminController::class, 'downloadInvoice'])->name('invoice.download');
    Route::get('/test', [TestController::class, 'create'])->name('test.create');
    Route::post('/testsubmit', [TestController::class, 'store'])->name('test.submit');
    Route::get('/check-auth', [AdminController::class, 'checkAuth']);
    Route::get('/edit-vendor/{vendorid}', [AdminController::class, 'edit_vendor'])->name('edit.vendor');
    Route::post('/update-vendor', [AdminController::class, 'update_vendor'])->name('update.vendor');
    Route::get('/delete-vendor/{vendorid}', [AdminController::class, 'delete_vendor'])->name('delete.vendor');
    Route::get('/tag-manager', [AdminController::class, 'tag_manager']);
    Route::get('/get-tags/{page_id}', [AdminController::class, 'getTags'])->name('get.tags');
    Route::post('/save-tags', [AdminController::class, 'saveTags'])->name('save.tags');
    Route::get('/manage-content', [AdminController::class, 'manage_content']);
    Route::get('/all-testimonials', [AdminController::class, 'testimonials'])->name('testimonials.getData');
    Route::get('testimonials-delete/{id}', [AdminController::class, 'delete_testimonials'])->name('testimonials.delete');
    Route::post('/store-testimonials', [AdminController::class, 'store'])->name('testimonials.store');
});
