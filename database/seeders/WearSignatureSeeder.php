<?php

namespace Database\Seeders;

use App\Models\Wear\WearCollection;
use App\Models\Wear\WearProduct;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

final class WearSignatureSeeder extends Seeder
{
    public function run(): void
    {
        $prices = ['T-Shirts' => 44000, 'Caps' => 25000, 'Hoodies' => 68000];
        $items = [
            ['T-Shirts', 'Carbon Konfidence T-Shirt', 'Carbon Black', 'A crowned mouse and a city skyline frame the Konfidence signature.'],
            ['T-Shirts', 'Burgundy Block T-Shirt', 'Burgundy', 'A torn-paper KP graphic pairs cream lettering with coral accents.'],
            ['T-Shirts', 'Cobalt Konfidence T-Shirt', 'Cobalt Blue', 'A small crowned mouse on the chest and bold orange lettering across the back.'],
            ['T-Shirts', 'KP Racing 04 T-Shirt', 'Ivory / Forest Green', 'Forest green raglan sleeves and a checkered stripe echo the racing number on the back.'],
            ['T-Shirts', 'Ember Halftone T-Shirt', 'Burnt Orange', 'An oversized halftone mouse rises from the side of this orange tee.'],
            ['T-Shirts', 'Lilac Redefined T-Shirt', 'Dusty Lilac', 'Plum outlines trace the KP mouse across the back.'],
            ['T-Shirts', 'Cocoa Varsity T-Shirt', 'Chocolate Brown', 'Ice blue varsity lettering and cream stripes frame the Kipanya signature.'],
            ['T-Shirts', 'Kipanya Signature T-Shirt', 'White', 'The crowned mouse meets a black brush signature with a red underline.'],
            ['T-Shirts', 'Olive Redefined T-Shirt', 'Olive', 'A cream chest mark pairs with a bold stencil graphic on the back.'],
            ['T-Shirts', 'Style Lives Here T-Shirt', 'Heather Grey', 'A red torn-paper stripe cuts across oversized black lettering.'],
            ['Caps', 'Black Crown Cap', 'Black', 'A cream mouse with a red crown sits above a curved black brim.'],
            ['Caps', 'Sand Signature Cap', 'Sand', 'Espresso script and a red underline pair with a small mouse above the back strap.'],
            ['Caps', 'Forest Block Cap', 'Forest Green', 'A cream KP monogram with a gold accent and Style Lives Here above the strap.'],
            ['Hoodies', 'Black Signature Hoodie', 'Black', 'A small chest logo pairs with a cream Kipanya signature on the back.'],
            ['Hoodies', 'Style Lives Here Hoodie', 'Ash Grey', 'Forest green lettering and gold script sit above the KP mouse and pouch pocket.'],
            ['Hoodies', 'Burgundy Konfidence Hoodie', 'Burgundy', 'A gold crown accents the cream mouse and the Nothing But Konfidence back print.'],
        ];

        DB::transaction(function () use ($items, $prices) {
            foreach ($items as $index => [$category, $name, $color, $description]) {
                $slug = 'kp-'.Str::slug($name);
                if (WearProduct::where('slug', $slug)->exists()) {
                    continue;
                }

                $folder = Str::slug($category);
                $base = "assets/wear/catalog/products/{$folder}/{$slug}";
                $product = WearProduct::create([
                    'name' => $name, 'slug' => $slug, 'category' => $category,
                    'description' => $description, 'price' => $prices[$category],
                    'image_path' => $base.'-front.webp', 'badge' => 'New',
                    'is_active' => true, 'is_featured' => false, 'sort_order' => 100 + $index,
                ]);

                foreach (['front', 'back'] as $position => $role) {
                    $path = "{$base}-{$role}.webp";
                    if (! is_file(public_path($path))) {
                        throw new \RuntimeException("Missing image: {$path}");
                    }
                    $product->images()->create([
                        'path' => $path, 'role' => $role,
                        'alt_text' => "{$name} in {$color} — {$role}", 'sort_order' => $position + 1,
                    ]);
                }

                $sizes = $category === 'Caps' ? ['One Size'] : ['S', 'M', 'L', 'XL', 'XXL'];
                foreach ($sizes as $size) {
                    $product->variants()->create([
                        'size' => $size, 'color' => $color, 'stock' => 0,
                        'sku' => strtoupper($slug.'-'.Str::slug($size)),
                    ]);
                }

                $collection = WearCollection::firstOrCreate(['slug' => $folder], [
                    'name' => $category, 'cover_path' => $product->image_path,
                    'is_active' => true, 'sort_order' => 10 + $index,
                ]);
                $collection->products()->attach($product->id, ['sort_order' => 100 + $index]);
            }
        });
    }
}
