<?php
namespace Database\Seeders;
use Illuminate\Database\Seeder;
use App\Models\Category;
class CategorySeeder extends Seeder {
 public function run():void {
  foreach(['Technology','Education','Travel','Food','Sports','Lifestyle','Entertainment','Gaming','Music','Comedy'] as $name)
   Category::firstOrCreate(['slug'=>str($name)->slug()],['name'=>$name]);
 }
}