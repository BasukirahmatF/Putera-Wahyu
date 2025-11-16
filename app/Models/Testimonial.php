<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Testimonial extends Model
{
    use HasFactory;
    protected $table = 'testimonial';
    protected $fillable = ['description_testimonial', 'customer_id', 'star_rating'];
    
    public function customer()
    {
        return $this->belongsTo(Customer::class);
    }
}
