<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
class Product extends Model
{
    use HasFactory;

    protected $fillable = ['title','slug','description','aliases','genre','release_date','base_price','sales_count','cover_label','cover_gradient','cover_image_url','is_active'];
    protected $casts = ['is_active' => 'boolean', 'release_date' => 'date', 'base_price' => 'decimal:2'];
    public function platforms(): HasMany { return $this->hasMany(ProductPlatform::class); }
    public function offers(): HasMany { return $this->hasMany(Offer::class); }
}
