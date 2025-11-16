<?php

namespace App\Models;

use App\Models\Traits\CascadeSoftDeletes;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Support\Str;
use Illuminate\Database\Eloquent\Relations\HasMany;


class Customer extends Authenticatable
{
    use HasFactory, HasUuids, SoftDeletes, CascadeSoftDeletes;

    const DEACTIVE = 0;

    const ACTIVE = 1;

    protected $cascadeDeletes = [];

    protected $fillable = [
        'name',
        'email',
        'phone',
        'password',
        'address',
        'remember_token',
        'reset_token',
        'is_active',
        'email_varified_at',
        'token',
        'id_membership'
    ];

    public function orders()
    {
        return $this->hasMany(Order::class);
    }
    
    public function testimonials()
    {
        return $this->hasMany(Testimonial::class);
    }
    public static function hardSearch($phone, $email, $data = []): Customer
    {
        $phone = str_replace([' ', '+'], ['', ''], $phone);
        $customers = [
            Customer::withTrashed()->where('email', $email)->first(),
            Customer::withTrashed()->where('phone', 'like', "%$phone%")->first(),
        ];

        $customer = collect($customers)->filter(function ($v) {
            return $v != null;
        });

        if (count($customer) <= 0) {
            $customer = Customer::create([
                'name' => $data['name'],
                'phone' => $phone,
                'email' => $email,
                'is_active' => Customer::DEACTIVE,
                'password' => bcrypt(Str::random(10)),
            ]);
        } else {
            $customer = $customer->first();
        }

        return $customer;
    }
    
}
