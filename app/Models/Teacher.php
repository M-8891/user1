<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Teacher extends Model
{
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


    //for multiple relationship
    public function teacher_gallery()
    {
        return $this->hasMany(TeachersGallary::class, 'teacher_id');
    }


}




