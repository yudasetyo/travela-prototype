<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class PackageTour extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'category_id',
        'name',
        'slug',
        'thumbnail',
        'about',
        'location',
        'price',
        'days',
    ];

    /**
     * Get the category that owns the PackageTour
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    /**
     * Get all of the photo for the PackageTour
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function packagePhotos(): HasMany
    {
        return $this->hasMany(PackagePhoto::class);
    }
}
