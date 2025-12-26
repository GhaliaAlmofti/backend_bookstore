<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    protected $fillable = ['name'];

    // A category has many subcategories
    public function subcategories() {
        return $this->hasMany(Subcategory::class);
    }

    // This is how you get books "through" subcategories
    public function books() {
        return $this->hasManyThrough(Book::class, Subcategory::class);
    }
}
