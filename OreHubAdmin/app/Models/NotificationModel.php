<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class NotificationModel extends Model
{
    protected $table    = 'contact_us';
    protected $fillable = [
        'name',
        'email',
        'phone',
        'message',
    ];
    public $timestamps = true;
}
