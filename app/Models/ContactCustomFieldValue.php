<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ContactCustomFieldValue extends Model
{
    use HasFactory;
      protected $table = 'contact_custom_field_values';

    protected $fillable = [
        'contact_id',
        'custom_field_id',
        'value',
        'merged_from_contact_id'
    ];

    /**
     * Contact relationship
     */
    public function contact()
    {
        return $this->belongsTo(Contact::class);
    }

      public function customField()
    {
        return $this->belongsTo(CustomField::class, 'custom_field_id');
    }
}