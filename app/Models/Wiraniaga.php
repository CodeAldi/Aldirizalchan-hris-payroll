<?php

namespace App\Models;

use App\Enums\RoleWiraniaga;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Wiraniaga extends Model
{
    use HasFactory;
    protected $table = 'wiraniaga';
    protected $guarded = ['id'];
    protected $cast = [
        'jabatan' => RoleWiraniaga::class,
    ];
}
