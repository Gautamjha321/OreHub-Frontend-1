<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MenuModel extends Model
{
    protected $table = 'menus';

    public function children()
    {
        return $this->hasMany(MenuModel::class, 'parent_id')->orderBy('order_no');
    }

    public function parent()
    {
        return $this->belongsTo(MenuModel::class, 'parent_id');
    }
}
