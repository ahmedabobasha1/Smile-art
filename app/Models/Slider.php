<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;

use App\Traits\HasLanguage;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Slider extends Model
{
    use HasLanguage ,HasFactory;

    protected $table = 'sliders' ;

    protected $fillable = ['title_ar','title_en','title2_ar','title2_en','second_text_ar','second_text_en','text_en','text_ar','image','order','alt_img','status','type'];

    public static function getTypeSelect()
    {
        return [
            'home'          => __('dashboard.home'),
            'offer'         => __('dashboard.offer'),
            'top_header'   => __('dashboard.top_header'),
            
        ];
    }

    public function getTitleAttribute()
    {
        return $this->{'title_'.$this->lang};
    }
    public function getSubTitleAttribute()
    {
        return $this->{'title2_'.$this->lang};
    }
    public function getTextAttribute()
    {
        return $this->{'text_'.$this->lang};
    }
    public function getSecondTextAttribute()
    {
           return $this->{'second_text_'.$this->lang};
    }

    public function getImagePathAttribute()
    {
        return $this->attributes['image'] ? asset('storage/sliders/' . $this->attributes['image']) : asset('assets/dashboard/images/noimage.png');
    }

    public function scopeActive(Builder $query): void
    {
        $query->where('status', 1);
    }
    public function scopeType(Builder $query , $type): void
    {
        $query->where('type', $type);
    }
    
}
