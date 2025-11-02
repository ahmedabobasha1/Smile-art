<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Media extends Model
{
    protected $fillable = [
        'file_name',
        'file_type',
        'order',
    ];

    public function mediable()
    {
        return $this->morphTo();
    }
    public function image_path($folder = 'uploads'  , $model = null)
    {
        return asset('storage/'.$folder . $model .'/images/' . $this->file_name);
    }
}
