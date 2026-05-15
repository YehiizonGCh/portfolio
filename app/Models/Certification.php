<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Certification extends Model
{
    protected $fillable = [
        'name', 'issuer', 'year', 'image',
        'verify_url', 'order'
    ];
}