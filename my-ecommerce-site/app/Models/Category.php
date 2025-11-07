<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

public function up(): void 
{
    Schema::create('categories', function (Blueprint $table) {
        $table->id();
        $table->string('name');
        $table->string('slug')->unique(); // For clean URLs like /categories/electronics
        $table->timestamps();
    });

}

// Add this import
use Illuminate\Database\Eloquent\Relations\HasMany;

class Category extends Model
{
    use HasFactory;

    // Add $fillable
    protected $fillable = ['name', 'slug'];

    // Add this method
    public function products(): HasMany
    {
        // A Category HAS MANY Products
        return $this->hasMany(Product::class);
    }
}


