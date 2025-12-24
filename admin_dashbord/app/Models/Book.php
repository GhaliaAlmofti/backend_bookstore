<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Book extends Model
{
    protected $fillable = ['title', 'price', 'stock', 'subcategory_id'];
public function subcategory()
    {

        return $this->belongsTo(Subcategory::class);
    }

}
