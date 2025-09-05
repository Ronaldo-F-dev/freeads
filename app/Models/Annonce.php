<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Annonce extends Model
{
    use HasFactory;
        protected $fillable = ['title', 'description', 'price', 'location', 'category_id', 'user_id', 'image'];

}
