<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
class Service extends Model
{
    protected $fillable = ['social_platform_id','name','slug','description','unit_price','min_quantity','max_quantity','delivery_mode','is_active'];
    protected function casts(): array { return ['unit_price'=>'decimal:4','is_active'=>'boolean']; }
    public function platform(): BelongsTo { return $this->belongsTo(SocialPlatform::class, 'social_platform_id'); }
}
