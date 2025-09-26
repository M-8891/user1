<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Consumers extends Model
{
    use HasFactory;
     use HasFactory;

    //for single relationship

    public function states()
    {
        return $this->belongsTo(State::class, 'state');
    }

     public function cities()
    {
        return $this->belongsTo(Citie::class, 'city');
    }


    // for multiple relationship
    public function consumer_gallary()
    {
        return $this->hasMany(ConsumersGallary::class, 'consumer_id');
    }

   }

