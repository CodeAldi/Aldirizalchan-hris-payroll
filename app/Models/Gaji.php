<?php

namespace App\Models;

use App\Enums\RoleWiraniaga;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Gaji extends Model
{
    use HasFactory;
    protected $table = 'gaji';
    protected $guarded = ['id'];
    protected $cast = [
        'jabatan' => RoleWiraniaga::class,
    ];
}
