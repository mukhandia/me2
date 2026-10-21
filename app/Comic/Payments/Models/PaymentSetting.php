<?php

namespace App\Comic\Payments\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['currency'])]
class PaymentSetting extends Model
{
    protected $table = 'comic_payment_settings';
}
