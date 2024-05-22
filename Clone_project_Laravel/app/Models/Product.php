<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory;
    protected $fillable = ['name', 'body'];

    public function keywords(){
        return $this->morphToMany(Keyword::class,'keywordable');
    }
    public function photos(){
        return $this->hasMany(Photo::class);
    }
    public function brand(){
        return $this->belongsTo(Brand::class);
    }
    public function productcategories(){
        return $this->belongsToMany(ProductCategory::class,'product_productcategory','product_id', 'productcategory_id');
    }
}
