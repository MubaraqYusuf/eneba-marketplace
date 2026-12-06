<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
class Offer extends Model
{
    use HasFactory;

    protected $fillable = ['product_id','seller_id','price','region','stock_count','delivery_type'];
    protected $casts = ['price' => 'decimal:2'];
    public function product(): BelongsTo { return $this->belongsTo(Product::class); }
    public function seller(): BelongsTo { return $this->belongsTo(Seller::class); }
    public function digitalKeys(): HasMany { return $this->hasMany(DigitalKey::class); }
    public function orderItems(): HasMany { return $this->hasMany(OrderItem::class); }
}
