<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
class DigitalKey extends Model
{
    use HasFactory;

    protected $fillable = ['offer_id','key_value','status','order_item_id','sold_at'];
    protected $casts = ['sold_at' => 'datetime'];
    public function offer(): BelongsTo { return $this->belongsTo(Offer::class); }
}
