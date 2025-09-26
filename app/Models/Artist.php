<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Artist extends Model
{
    use HasFactory;

    public function states()
    {
        return $this->belongsTo(State::class, 'state','id');
    }

     public function cities()
    {
        return $this->belongsTo(Citie::class, 'city','id');
    }


    public function countries()
    {
        return $this->belongsTo(Country::class, 'country', 'id');
    }

        public function artist_gallary()
    {
        return $this->hasMany(ArtistGallary::class, 'artist_id');
    }
}




// use App\Models\State;

// public function statesWithCities()
// {
//     $data = State::with('cities:id,city_name,state_id')->get(['id','state_name']);
//     return response()->json($data);
// }

//  public function cities()
//     {
//         return $this->hasMany(City::class, 'state_id', 'id');
//     }
