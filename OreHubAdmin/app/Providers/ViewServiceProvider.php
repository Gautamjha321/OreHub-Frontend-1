<?php
namespace App\Providers;

use App\Models\MenuModel;
use App\Models\NotificationModel;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class ViewServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        View::composer(['include.headernav', 'include.sidenav', 'menu-privilage', 'add-product', 'profile-overview', 'sidenav'], function ($view) {
            $notifications = NotificationModel::orderBy('id', 'DESC')->limit(10)->get();

            $LoginUserData = Auth::user();

            if ($LoginUserData) {
                $role = DB::table('user_roles')->where('id', $LoginUserData->user_type)->value('role_type');
            }

            $menus         = MenuModel::orderBy('id')->get();
            $menusByParent = $menus->groupBy('parent_id');
            $category      = DB::table('categories')->get();

            $view->with([
                'notifications' => $notifications,
                'menusByParent' => $menusByParent,
                'LoginUserData' => $LoginUserData,
                'category'      => $category,
                'role'          => $role ?? null,
            ]);
        });
    }
}
