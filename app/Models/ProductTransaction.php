<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;

class ProductTransaction extends Model
{

  use HasFactory,
  SoftDeletes;

  protected $fillable = [
"name",
"phone",
"email",
"booking_trx_id",
"city",
"post_code",
"proof",
"shoe_size",
"address",
"quantity",
"sub_total_amount",
"grand_total_amount",
"discount_amount",
"is_paid",
"shoe_id",
"promo_code_id",
  ];

}