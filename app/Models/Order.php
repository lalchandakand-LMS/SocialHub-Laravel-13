<?php
namespace App\Models;
use App\Enums\OrderStatus;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
class Order extends Model
{
    protected $fillable = ['user_id','service_id','target_url','quantity','unit_price','charge','status','notes','provider_order_id'];
    protected function casts(): array { return ['status'=>OrderStatus::class,'unit_price'=>'decimal:4','charge'=>'decimal:4']; }
    public function user(): BelongsTo { return $this->belongsTo(User::class); }
    public function service(): BelongsTo { return $this->belongsTo(Service::class); }
}
