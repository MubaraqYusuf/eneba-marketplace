<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class HomepageBlock extends Model
{
    protected $fillable = ['block_key','title','config','position','is_enabled'];
    protected $casts = ['config' => 'array', 'is_enabled' => 'boolean'];
}
