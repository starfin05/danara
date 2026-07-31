<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Collector extends Model
{
    use HasFactory;

    /**
     * Mass Assignment
     */
    protected $fillable = [

        'user_id',

        'name',

        'email',

        'phone',

        'address',

        'area',

        'status',

    ];

    /*
    |--------------------------------------------------------------------------
    | Relasi
    |--------------------------------------------------------------------------
    */

    /**
     * Collector memiliki satu akun user
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Collector menangani banyak pinjaman
     */
    public function loans()
    {
        return $this->hasMany(Loan::class);
    }
}