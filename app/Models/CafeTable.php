<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['table_number', 'qr_code_token', 'status'])]
class CafeTable extends Model
{
    protected $table = 'tables';
}
