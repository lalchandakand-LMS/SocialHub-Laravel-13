<?php
use Illuminate\Database\Migrations\Migration; use Illuminate\Database\Schema\Blueprint; use Illuminate\Support\Facades\Schema;
return new class extends Migration {
 public function up(): void { Schema::create('services', function(Blueprint $t) {
  $t->id(); $t->foreignId('social_platform_id')->constrained()->restrictOnDelete();
  $t->string('name',160); $t->string('slug',180)->unique(); $t->text('description')->nullable();
  $t->decimal('unit_price',12,4); $t->unsignedInteger('min_quantity')->default(1);
  $t->unsignedInteger('max_quantity')->default(10000); $t->string('delivery_mode',20)->default('manual');
  $t->boolean('is_active')->default(true)->index(); $t->timestamps();
 }); }
 public function down(): void { Schema::dropIfExists('services'); }
};
