<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Post extends Model
{
    use HasFactory;

 
  protected $fillable = ['name','phone','email','courses','address','files'];


  
    protected $casts = ['files' => 'array'];



   public function scopeSearch($query, $searchTerm)
{
    return $query->where(function ($q) use ($searchTerm) {
        $q->where('name', 'like', "%{$searchTerm}%")
          ->orWhere('email', 'like', "%{$searchTerm}%")
          ->orWhere('phone', 'like', "%{$searchTerm}%")
          ->orWhere('address', 'like', "%{$searchTerm}%")
          ->orWhere('courses', 'like', "%{$searchTerm}%")
          ->orWhere('files', 'like', "%{$searchTerm}%");
    });
}

}
