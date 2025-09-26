<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ConsumersGallary extends Model
{
    use HasFactory;

    public function consumer()
    {
        return $this->belongsTo(Consumer::class, 'consumer_id');
    }
}


