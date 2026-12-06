<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
class Seller extends Model
{
    use HasFactory;

    protected $fillable = ['name','rating','sales_count','is_verified'];
    protected $casts = ['is_verified' => 'boolean', 'rating' => 'decimal:2'];
    public function offers(): HasMany { return $this->hasMany(Offer::class); }
}
