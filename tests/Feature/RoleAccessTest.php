<?php
namespace Tests\Feature;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
use App\Models\User;
class RoleAccessTest extends TestCase
{
 use RefreshDatabase;
 public function test_customer_cannot_open_admin_dashboard(): void
 {
  $user = User::factory()->create(['role'=>'customer']);
  $this->actingAs($user)->get('/admin/dashboard')->assertForbidden();
 }
 public function test_reseller_can_open_reseller_dashboard(): void
 {
  $user = User::factory()->create(['role'=>'reseller']);
  $this->actingAs($user)->get('/reseller/dashboard')->assertOk();
 }
}
