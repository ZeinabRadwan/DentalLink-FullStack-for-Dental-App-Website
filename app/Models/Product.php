<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Relations\MorphMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Product extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'category_id',
        'brand_id',
        'name',
        'slug',
        'sku',
        'description',
        'short_description',
        'price',
        'compare_at_price',
        'cost',
        'is_active',
        'is_featured',
        'is_premium',
        'weight',
        'stock_quantity',
        'track_quantity',
        'allow_backorder',
        'meta_title',
        'meta_description',
        'sort_order',
        'reviews_avg_rating',
        'reviews_count',
    ];

    protected function casts(): array
    {
        return [
            'price' => 'decimal:2',
            'compare_at_price' => 'decimal:2',
            'cost' => 'decimal:2',
            'weight' => 'decimal:3',
            'reviews_avg_rating' => 'decimal:2',
            'is_active' => 'boolean',
            'is_featured' => 'boolean',
            'is_premium' => 'boolean',
            'track_quantity' => 'boolean',
            'allow_backorder' => 'boolean',
        ];
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function brand(): BelongsTo
    {
        return $this->belongsTo(Brand::class);
    }

    public function variants(): HasMany
    {
        return $this->hasMany(ProductVariant::class, 'product_id')->orderBy('sort_order');
    }

    public function media(): MorphMany
    {
        return $this->morphMany(Media::class, 'model')->orderBy('sort_order');
    }

    /** First gallery image for list thumbnails (ordered by sort_order). */
    public function primaryGalleryMedia(): HasOne
    {
        return $this->hasOne(Media::class, 'model_id')
            ->where('model_type', static::class)
            ->where('collection', 'gallery')
            ->oldestOfMany('sort_order');
    }

    public function orderItems(): HasMany
    {
        return $this->hasMany(OrderItem::class, 'product_id');
    }

    public function wishlistUsers(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'wishlist_items')->withTimestamps();
    }

    public function offers(): BelongsToMany
    {
        return $this->belongsToMany(Offer::class, 'offer_product')
            ->withPivot('discount_value', 'discount_type')
            ->withTimestamps();
    }

    public function reviews(): MorphMany
    {
        return $this->morphMany(Review::class, 'reviewable');
    }

    public function approvedReviews(): MorphMany
    {
        return $this->morphMany(Review::class, 'reviewable')->where('is_approved', true);
    }

    public function hasSalePrice(): bool
    {
        return $this->compare_at_price !== null
            && (float) $this->compare_at_price > (float) $this->price;
    }

    public function isPremium(): bool
    {
        return (bool) $this->is_premium;
    }

    /** @deprecated Use isPremium() */
    public function isPremiumHighlight(): bool
    {
        return $this->isPremium();
    }

    public function premiumBadgeLabel(): ?string
    {
        if ($this->isPremium()) {
            return 'Best Selling';
        }

        return $this->secondaryBadgeLabel();
    }

    public function secondaryBadgeLabel(): ?string
    {
        if ($this->isPremium()) {
            return null;
        }
        if ($this->hasSalePrice()) {
            return 'Best value';
        }
        if ($this->reviews_count >= 5 && (float) $this->reviews_avg_rating >= 4.5) {
            return 'Top rated';
        }

        return null;
    }

    public function wasPurchasedBy(?int $userId): bool
    {
        if (! $userId) {
            return false;
        }

        return $this->orderItems()
            ->whereHas('order', fn ($q) => $q->where('user_id', $userId))
            ->exists();
    }

    /** Recalculate and update cached rating from approved reviews. */
    public function recalculateRating(): void
    {
        $agg = $this->reviews()->where('is_approved', true)->selectRaw('AVG(rating) as avg_rating, COUNT(*) as total')->first();
        $this->update([
            'reviews_avg_rating' => $agg && $agg->total > 0 ? round((float) $agg->avg_rating, 2) : null,
            'reviews_count' => $agg ? (int) $agg->total : 0,
        ]);
    }
}
