<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'slug',
        'description',
        'price',
        'stock',
        'category_id',
        'collection',
        'availability',
        'is_featured',
        'sales_count',
        'image',
    ];

    protected $casts = [
        'price' => 'decimal:2',
        'is_featured' => 'boolean',
    ];

    // Available collections
    public static $collections = [
        'christmas' => 'Різдво',
        'easter' => 'Великдень',
        'mothers_day' => 'День матері',
        'flowers' => 'Квіти',
        'animals' => 'Тварини',
        'travel' => 'Подорожі',
        'coffee' => 'Кава',
        'tea' => 'Чай',
    ];

    // Available availability statuses
    public static $availabilityStatuses = [
        'in_stock' => 'В наявності',
        'pre_order' => 'Під замовлення',
    ];

    /**
     * Get the category that owns the product.
     */
    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    /**
     * Scope for filtering by collection
     */
    public function scopeCollection($query, $collection)
    {
        if ($collection) {
            return $query->where('collection', $collection);
        }
        return $query;
    }

    /**
     * Scope for filtering by availability
     */
    public function scopeAvailability($query, $availability)
    {
        if ($availability) {
            return $query->where('availability', $availability);
        }
        return $query;
    }

    /**
     * Scope for featured products
     */
    public function scopeFeatured($query)
    {
        return $query->where('is_featured', true);
    }

    /**
     * Scope for price range filtering
     */
    public function scopePriceRange($query, $from, $to)
    {
        if ($from) {
            $query->where('price', '>=', $from);
        }
        if ($to) {
            $query->where('price', '<=', $to);
        }
        return $query;
    }

    /**
     * Get collection name in Ukrainian
     */
    public function getCollectionNameAttribute()
    {
        return self::$collections[$this->collection] ?? $this->collection;
    }

    /**
     * Get availability name in Ukrainian
     */
    public function getAvailabilityNameAttribute()
    {
        return self::$availabilityStatuses[$this->availability] ?? $this->availability;
    }
}
