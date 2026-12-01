<?php

declare(strict_types=1);

namespace App\Models;

use App\Models\Concerns\HasPublicUuid;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Property extends Model
{
    use HasFactory;
    use HasPublicUuid;

    protected $fillable = [
        'public_id',
        'organization_id',
        'name',
        'slug',
        'category',
        'status',
        'description',
        'address_line',
        'city',
        'region',
        'country_code',
        'latitude',
        'longitude',
        'contact_email',
        'contact_phone',
        'house_rules',
        'check_in_info',
        'check_out_info',
        'cancellation_policy',
        'min_stay_nights',
        'max_stay_nights',
        'max_guests_per_unit',
        'base_price_rwf',
        'verified_at',
        'published_at',
    ];

    protected $casts = [
        'latitude' => 'decimal:7',
        'longitude' => 'decimal:7',
        'verified_at' => 'datetime',
        'published_at' => 'datetime',
        'base_price_rwf' => 'integer',
        'min_stay_nights' => 'integer',
        'max_stay_nights' => 'integer',
        'max_guests_per_unit' => 'integer',
    ];

    public function organization(): BelongsTo
    {
        return $this->belongsTo(Organization::class);
    }

    public function images(): HasMany
    {
        return $this->hasMany(PropertyImage::class)->orderBy('sort_order');
    }

    public function primaryImage(): HasMany
    {
        return $this->hasMany(PropertyImage::class)->where('is_primary', true);
    }

    public function amenities(): BelongsToMany
    {
        return $this->belongsToMany(Amenity::class, 'property_amenities');
    }

    public function roomTypes(): HasMany
    {
        return $this->hasMany(RoomType::class);
    }

    public function scopePublished($query)
    {
        return $query->where('status', 'published');
    }
}
