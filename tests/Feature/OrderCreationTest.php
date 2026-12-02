<?php
namespace Tests\Feature;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
use App\Models\User;
use App\Models\SocialPlatform;
use App\Models\Service;
class OrderCreationTest extends TestCase
{
 use RefreshDatabase;
 public function test_customer_can_create_a_pending_payment_order_for_an_active_service(): void
 {
  $user = User::factory()->create();
  $platform = SocialPlatform::create(['name'=>'YouTube','slug'=>'youtube']);
  $service = Service::create(['social_platform_id'=>$platform->id,'name'=>'Channel Audit','slug'=>'channel-audit','unit_price'=>500,'min_quantity'=>1,'max_quantity'=>1,'delivery_mode'=>'manual','is_active'=>true]);
  $this->actingAs($user)->post('/orders',['service_id'=>$service->id,'target_url'=>'https://youtube.com/@example','quantity'=>1])
   ->assertRedirect('/orders');
  $this->assertDatabaseHas('orders',['user_id'=>$user->id,'service_id'=>$service->id,'status'=>'awaiting_payment']);
 }
}
