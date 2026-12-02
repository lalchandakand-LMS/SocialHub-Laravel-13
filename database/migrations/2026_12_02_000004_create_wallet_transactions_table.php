<?php
use Illuminate\Database\Migrations\Migration; use Illuminate\Database\Schema\Blueprint; use Illuminate\Support\Facades\Schema;
return new class extends Migration {
 public function up(): void { Schema::create('wallet_transactions', function(Blueprint $t) {
  $t->id(); $t->foreignId('user_id')->constrained()->restrictOnDelete();
  $t->string('type',20); $t->decimal('amount',12,2); $t->decimal('balance_after',12,2);
  $t->string('reference',100)->unique(); $t->string('description')->nullable(); $t->timestamps();
  $t->index(['user_id','created_at']);
 }); }
 public function down(): void { Schema::dropIfExists('wallet_transactions'); }
};
