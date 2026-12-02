<?php
namespace Database\Seeders;
use Illuminate\Database\Seeder;
use App\Models\SocialPlatform;
use App\Models\Service;
class DatabaseSeeder extends Seeder
{
 public function run(): void {
  $platforms = [
   ['YouTube','youtube'],['Facebook','facebook'],['TikTok','tiktok'],['Instagram','instagram'],
   ['Telegram','telegram'],['X','x'],['LinkedIn','linkedin'],['Pinterest','pinterest'],['Snapchat','snapchat']
  ];
  foreach ($platforms as [$name,$slug]) SocialPlatform::firstOrCreate(['slug'=>$slug],['name'=>$name]);
  // Seed compliant marketing/analytics services only; no fake followers, bot views or watch-time.
  $youtube = SocialPlatform::where('slug','youtube')->firstOrFail();
  Service::firstOrCreate(['slug'=>'youtube-channel-audit'],[
   'social_platform_id'=>$youtube->id,'name'=>'YouTube Channel SEO & Analytics Audit',
   'description'=>'Human-reviewed channel audit and organic growth recommendations.',
   'unit_price'=>500.0000,'min_quantity'=>1,'max_quantity'=>1,'delivery_mode'=>'manual'
  ]);
 }
}
