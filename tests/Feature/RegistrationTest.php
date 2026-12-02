<?php
namespace Tests\Feature;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
use App\Models\User;
class RegistrationTest extends TestCase
{
 use RefreshDatabase;
 public function test_customer_can_register_and_is_not_allowed_to_choose_privileged_role(): void
 {
  $response = $this->post('/register',[
   'name'=>'Test Customer','email'=>'customer@example.com',
   'password'=>'Strong-Passphrase-2026!','password_confirmation'=>'Strong-Passphrase-2026!',
   'role'=>'admin'
  ]);
  $response->assertRedirect('/dashboard');
  $this->assertAuthenticated();
  $this->assertSame('customer', User::whereEmail('customer@example.com')->firstOrFail()->role->value);
 }
}
