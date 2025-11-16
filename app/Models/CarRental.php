<?php

namespace App\Models;

use App\Models\Traits\OrderAble;
use App\Models\Membership;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Support\Carbon;

class CarRental extends Model
{
    use OrderAble;

    protected $ORDER_NAMES = ['name'];

    const UNREADY = 0;

    const READY = 1;

    protected $cascadeDeletes = [];

    protected $fillable = [
        'name',
        'price',
        'capacity',
        'transmission',
        'cover_image',
        'is_publish',
    ];

    protected $appends = ['image_url'];

    public function imageUrl(): Attribute
    {
        return Attribute::make(
            get: fn () => asset($this->cover_image),
        );
    }
    


    public function detail($date)
    {
        return ["
        <style>
            .price-real {
                padding-right:6px;
            }
            .detail-car {
                display: flex;
                flex-direction: column;
            }
            .icon-text {
                display: flex;
                align-items: center;
                margin-bottom: 8px;
            }
            .icon-text svg {
                margin-right: 8px;
            }
        </style>

        <div class='detail-car'>
            <p class='icon-text' style='font-weight:normal'>
            <svg width='20' height='20' viewBox='0 0 24 24' fill='#25314C' xmlns='http://www.w3.org/2000/svg'>
                <g>
                    <path d='m21.475 13.31-.39 3.124c-.178 1.427-.69 3.066-3.084 3.066H6c-2.395 0-2.906-1.638-3.084-3.066l-.39-3.124c-.1-.795.096-1.516.55-2.031.313-.355.903-.779 1.929-.779h13.99c1.026 0 1.616.424 1.929.779.455.515.65 1.236.55 2.031ZM21.75 9c0 .41-.34.75-.75.75h-1.04l-.19-1.5H21c.41 0 .75.34.75.75ZM3 8.25c-.41 0-.75.34-.75.75s.34.75.75.75h1.04l.19-1.5H3Z' style='opacity: 0.4;'></path>
                    <path d='M19.25 19.31V21c0 .41-.34.75-.75.75s-.75-.34-.75-.75v-1.5H18c.49 0 .91-.07 1.25-.19ZM6 19.5c-.49 0-.91-.07-1.25-.19V21c0 .41.34.75.75.75s.75-.34.75-.75v-1.5H6Zm7.5-15.75h-3a.75.75 0 0 1 0-1.5h3a.75.75 0 0 1 0 1.5Zm6.16 3.64c-.24-1.47-.52-3.14-3.7-3.14H8.04c-3.18 0-3.46 1.67-3.7 3.16l-.42 3.29c.29-.12.64-.2 1.08-.2h.45l.37-2.87c.23-1.41.31-1.88 2.22-1.88h7.92c1.91 0 1.99.47 2.22 1.86l.37 2.89H19c.44 0 .79.08 1.08.2l-.42-3.31Zm-5.16 8.36h-5a.75.75 0 0 1 0-1.5h5a.75.75 0 0 1 0 1.5Zm3-1.495a.75.75 0 1 0 0 1.5.75.75 0 0 0 0-1.5Zm-11 0a.75.75 0 1 0 0 1.5.75.75 0 0 0 0-1.5Z'></path>
                </g>
            </svg>
            $this->name</p>
            <p class='icon-text' style='font-weight:normal'>
                    <svg width='20' height='20' viewBox='0 0 24 24' xmlns='http://www.w3.org/2000/svg'>
                        <g>
                            <path d='M3 18a2.652 2.652 0 0 0 3 3h12a2.652 2.652 0 0 0 3-3V9H3Z' style='opacity: 0.4; fill: #25314C;'></path>
                            <path d='M18 4.5h-1.25V3a.75.75 0 0 0-1.5 0v1.5h-6.5V3a.75.75 0 0 0-1.5 0v1.5H6a2.652 2.652 0 0 0-3 3V9h18V7.5a2.652 2.652 0 0 0-3-3ZM8.02 14a1 1 0 0 1-.01-2h.01a1 1 0 1 1 0 2Zm5-1a1 1 0 0 0-1-1h-.01a1 1 0 1 0 1.01 1Zm4 0a1 1 0 0 0-1-1h-.01a1 1 0 1 0 1.01 1Zm-8 4a1 1 0 0 0-1-1h-.01a1 1 0 1 0 1.01 1Zm4 0a1 1 0 0 0-1-1h-.01a1 1 0 1 0 1.01 1Zm4 0a1 1 0 0 0-1-1h-.01a1 1 0 1 0 1.01 1Z'></path>
                        </g>
                    </svg>
            ".Carbon::parse($date)->format('d-m-Y')."</p>
            <p class='icon-text' style='font-weight:normal'>
                <svg width='20' height='20' viewBox='0 0 24 24' fill='#25314C' xmlns='http://www.w3.org/2000/svg'>
                    <g>
                        <path d='M3 14.5v-7c-.2-1.2.7-2.3 1.9-2.5h10.6c1.2-.2 2.3.7 2.5 1.9v7.6c.2 1.2-.7 2.3-1.9 2.5H5.5c-1.2.2-2.3-.7-2.5-1.9v-.6z' style='opacity: 0.4;'></path>
                        <path d='M21 10.5v7c.2 1.2-.7 2.3-1.9 2.5H8.5c-1.2.2-2.3-.7-2.5-1.9V17h9.5c1.2.2 2.3-.7 2.5-1.9V8h.5c1.2-.2 2.3.7 2.5 1.9v.6zm-10.5-2c1.4 0 2.5 1.1 2.5 2.5s-1.1 2.5-2.5 2.5S8 12.4 8 11s1.1-2.5 2.5-2.5zm-5 1.5c.6 0 1 .4 1 1s-.4 1-1 1-1-.4-1-1 .4-1 1-1zm10 0c.6 0 1 .4 1 1s-.4 1-1 1-1-.4-1-1 .4-1 1-1z'></path>
                    </g>
                </svg>
            <span class='price-real'>Rp".number_format($this->price, '0', ',', '.')."</span>
            </p>

        </div>

        ", $this->cover_image];
    }

}
