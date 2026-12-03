<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

// user_id sengaja TIDAK masuk Fillable: pemilik produk ditetapkan server lewat
// relasi ($merchant->products()->create([...])), bukan dari input form.
#[Fillable([
    'category_id',
    'name',
    'description',
    'normal_price',
    'surplus_price',
    'stock',
    'pickup_deadline',
    'image',
    'status',
])]
class Product extends Model
{
    public const STATUS_ACTIVE = 'active';
    public const STATUS_INACTIVE = 'inactive';

    protected function casts(): array
    {
        return [
            'normal_price' => 'decimal:2',
            'surplus_price' => 'decimal:2',
            'stock' => 'integer',
            'pickup_deadline' => 'datetime',
        ];
    }

    public function merchant(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function orderItems(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    /**
     * Produk yang boleh tampil di katalog: aktif, stok > 0, deadline belum lewat.
     */
    public function scopeAvailable(Builder $query): Builder
    {
        return $query->where('status', self::STATUS_ACTIVE)
            ->where('stock', '>', 0)
            ->where('pickup_deadline', '>', now());
    }

    /**
     * Persentase diskon dihitung di server dari data database.
     */
    protected function discountPercent(): Attribute
    {
        return Attribute::get(function () {
            $normal = (float) $this->normal_price;

            if ($normal <= 0) {
                return 0;
            }

            return (int) round((($normal - (float) $this->surplus_price) / $normal) * 100);
        });
    }
}