<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

#[Fillable('name', 'description', 'price', 'product_image')]
class Product extends Model
{
    public function getProductImageUrlAttribute(){
        return $this->product_image ? Storage::url($this->product_image) : null;
    }
}
