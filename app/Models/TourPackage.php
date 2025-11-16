<?php

namespace App\Models;

use App\Models\Traits\OrderAble;
use Illuminate\Database\Eloquent\Casts\Attribute;
use App\Models\Membership;
use Illuminate\Support\Carbon;

class TourPackage extends Model
{
    use OrderAble;

    const DRAFT = 0;

    const PUBLISH = 1;

    public $ORDER_NAMES = ['name'];

    protected $cascadeDeletes = [];

    protected $fillable = [
        'slug',
        'name',
        'location_package',
        'day',
        'body',
        'price',
        'diskon',
        'total_harga',
        'cover_image',
        'is_publish',
    ];

    protected $appends = ['image_url'];

    protected $packageTitles;
    protected function imageUrl(): Attribute
    {
        return Attribute::make(
            get: fn () => asset($this->cover_image),
        );
    }
    public function detail($date, $price)
    {
        return ["
        <style>
            .price-real {
                opacity: 0.6;
                padding-right:6px;
            }
            .detail-tour {
                display: flex;
                flex-direction: column; /* Mengatur elemen di dalam .detail-tour agar tampil vertikal */
            }
            .icon-text {
                display: flex;
                align-items: center;
                margin-bottom: 8px; /* Memberikan jarak antar paragraf */
            }
            .icon-text svg {
                margin-right: 8px; /* Menyesuaikan jarak antara ikon dan teks */
            }
        </style>
        <div class='detail-tour'>
            <p class='icon-text'> 
                <svg width='20' height='20' viewBox='0 0 24 24' fill='#25314C' xmlns='http://www.w3.org/2000/svg'>
                    <g>
                        <path d='M12 2.5A8.51 8.51 0 0 0 3.5 11c0 4.983 4.629 8.041 7.692 10.064l.531.352a.5.5 0 0 0 .554 0l.531-.352C15.871 19.041 20.5 15.983 20.5 11A8.51 8.51 0 0 0 12 2.5Z' style='opacity: 0.4;'></path>
                        <circle cx='12' cy='11' r='2.5'></circle>
                    </g>
                </svg> 
                $this->name 
            </p>
            <p class='icon-text'>
                <svg width='20' height='20' viewBox='0 0 24 24' xmlns='http://www.w3.org/2000/svg'>
                    <g>
                        <path d='M3 18a2.652 2.652 0 0 0 3 3h12a2.652 2.652 0 0 0 3-3V9H3Z' style='opacity: 0.4; fill: #25314C;'></path>
                        <path d='M18 4.5h-1.25V3a.75.75 0 0 0-1.5 0v1.5h-6.5V3a.75.75 0 0 0-1.5 0v1.5H6a2.652 2.652 0 0 0-3 3V9h18V7.5a2.652 2.652 0 0 0-3-3ZM8.02 14a1 1 0 0 1-.01-2h.01a1 1 0 1 1 0 2Zm5-1a1 1 0 0 0-1-1h-.01a1 1 0 1 0 1.01 1Zm4 0a1 1 0 0 0-1-1h-.01a1 1 0 1 0 1.01 1Zm-8 4a1 1 0 0 0-1-1h-.01a1 1 0 1 0 1.01 1Zm4 0a1 1 0 0 0-1-1h-.01a1 1 0 1 0 1.01 1Zm4 0a1 1 0 0 0-1-1h-.01a1 1 0 1 0 1.01 1Z'></path>
                    </g>
                </svg>
                ".Carbon::parse($date)->format('d-m-Y')."
            </p>       
            <p class='icon-text'> 
                   <svg width='20' height='20' viewBox='0 0 24 24' fill='#25314C' xmlns='http://www.w3.org/2000/svg'>
                        <g>
                            <path d='M3 14.5v-7c-.2-1.2.7-2.3 1.9-2.5h10.6c1.2-.2 2.3.7 2.5 1.9v7.6c.2 1.2-.7 2.3-1.9 2.5H5.5c-1.2.2-2.3-.7-2.5-1.9v-.6z' style='opacity: 0.4;'></path>
                            <path d='M21 10.5v7c.2 1.2-.7 2.3-1.9 2.5H8.5c-1.2.2-2.3-.7-2.5-1.9V17h9.5c1.2.2 2.3-.7 2.5-1.9V8h.5c1.2-.2 2.3.7 2.5 1.9v.6zm-10.5-2c1.4 0 2.5 1.1 2.5 2.5s-1.1 2.5-2.5 2.5S8 12.4 8 11s1.1-2.5 2.5-2.5zm-5 1.5c.6 0 1 .4 1 1s-.4 1-1 1-1-.4-1-1 .4-1 1-1zm10 0c.6 0 1 .4 1 1s-.4 1-1 1-1-.4-1-1 .4-1 1-1z'></path>
                        </g>
                   </svg>
                <span class='price-real'>Rp".number_format($price, '0', ',', '.')."</span>
            </p>
        </div>
        ", $this->cover_image];
    }
    

    public function images()
    {
        return $this->hasMany(ModelImage::class, 'related_id');
    }

}
