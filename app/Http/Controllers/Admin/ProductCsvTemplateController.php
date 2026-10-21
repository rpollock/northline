<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ProductCsvTemplateController extends Controller
{
    public function __invoke(): StreamedResponse
    {
        $headers = [
            'name', 'slug', 'category', 'price', 'external_variant_id', 'summary',
            'description', 'image_url', 'image_alt', 'seo_title', 'seo_description',
            'is_bestseller', 'is_featured', 'is_listed', 'sort_order',
        ];

        return response()->streamDownload(function () use ($headers): void {
            $output = fopen('php://output', 'wb');
            fputcsv($output, $headers);
            fputcsv($output, [
                'Example product', 'example-product', 'Imported', '19.99', '12345678901234',
                'Short product summary', '<p>Product description</p>', 'https://example.com/product.jpg',
                'Example product', 'Example product', 'Example product description',
                'false', 'false', 'true', '0',
            ]);
            fclose($output);
        }, 'product-import-template.csv', ['Content-Type' => 'text/csv']);
    }
}
