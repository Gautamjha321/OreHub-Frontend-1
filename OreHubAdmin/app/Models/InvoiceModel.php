<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class InvoiceModel extends Model
{
    protected $table = 'invoice';
    protected $fillable = [
        'order_id', 'invoice_date', 'invoice_number', 'order_by', 'order_date',
        'phone_number', 'email', 'state', 'country', 'pincode', 'address',
        'shipment_partner', 'tracking_url', 'tracking_id',
    ];
}