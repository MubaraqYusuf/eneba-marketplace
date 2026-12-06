<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
class OrderItem extends Model
{
    use HasFactory;

    protected $fillable = ['order_id','offer_id','price_paid','digital_key_id'];
    protected $casts = ['price_paid' => 'decimal:2'];
    public function order(): BelongsTo { return $this->belongsTo(Order::class); }
    public function offer(): BelongsTo { return $this->belongsTo(Offer::class); }
    public function digitalKey(): BelongsTo { return $this->belongsTo(DigitalKey::class); }
}
