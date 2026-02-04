<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Contact extends Model
{
    use HasFactory;

    protected $fillable = [
        'name','email','phone','gender',
        'profile_image','document',
        'is_merged','merged_into'
    ];

   
    public function customValues()
    {
        return $this->hasMany(ContactCustomFieldValue::class);
    }


}
