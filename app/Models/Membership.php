<?php

namespace App\Models;


class Membership extends Model
{
    protected $table = 'membership';
    protected $fillable = [
        'id_membership',
        'name_membership',
        'discount_membership',
    ];
}