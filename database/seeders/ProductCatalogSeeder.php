<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Product;
use App\Models\Category;

class ProductCatalogSeeder extends Seeder
{
    public function run(): void
    {
        $file = base_path('product_catalog.csv');

        if (!file_exists($file)) {
            throw new \Exception('Product catalog CSV not found.');
        }

        $handle = fopen($file, 'r');

        $headers = fgetcsv($handle);

        // Remove hidden UTF-8 BOM from the first header
        $headers[0] = preg_replace('/^\xEF\xBB\xBF/', '', $headers[0]);

        while (($row = fgetcsv($handle)) !== false) {
            if (count($row) !== count($headers)) {
                continue;
            }

            $data = array_combine($headers, $row);

            $category = Category::where('name', trim($data['category']))->first();

            if (!$category) {
                throw new \Exception('Category not found: ' . $data['category']);
            }

            Product::updateOrCreate(
                ['name' => trim($data['name'])],
                [
                    'category_id' => $category->id,
                    'description' => $data['description'],
                    'price' => $data['price'],
                    'stock' => $data['stock'],
                    'image' => $data['image'],
                ]
            );
        }

        fclose($handle);
    }
}
