<?php
use Illuminate\Database\Migrations\Migration; use Illuminate\Database\Schema\Blueprint; use Illuminate\Support\Facades\Schema;
return new class extends Migration {
 public function up(): void { Schema::create('orders', function(Blueprint $t) {
  $t->id(); $t->foreignId('user_id')->constrained()->restrictOnDelete();
  $t->foreignId('service_id')->constrained()->restrictOnDelete();
  $t->string('target_url',2048); $t->unsignedInteger('quantity');
  $t->decimal('unit_price',12,4); $t->decimal('charge',12,2);
  $t->string('status',30)->default('pending')->index(); $t->string('provider_order_id')->nullable()->index();
  $t->text('notes')->nullable(); $t->timestamps(); $t->index(['user_id','created_at']);
 }); }
 public function down(): void { Schema::dropIfExists('orders'); }
};
