<?php
use Illuminate\Database\Migrations\Migration; use Illuminate\Database\Schema\Blueprint; use Illuminate\Support\Facades\Schema;
return new class extends Migration {
 public function up(): void { Schema::create('social_platforms', function(Blueprint $t) {
  $t->id(); $t->string('name',80); $t->string('slug',80)->unique(); $t->string('icon')->nullable();
  $t->boolean('is_active')->default(true)->index(); $t->unsignedInteger('sort_order')->default(0); $t->timestamps();
 }); }
 public function down(): void { Schema::dropIfExists('social_platforms'); }
};
