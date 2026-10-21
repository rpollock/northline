<?php

namespace App\Services;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Support\Str;
use RuntimeException;
use Throwable;

class ProductCsvImporter
{
    /** @return array{created: int, updated: int, skipped: int, errors: array<int, string>} */
    public function import(string $path): array
    {
        $handle = fopen($path, 'rb');
        if ($handle === false) {
            throw new RuntimeException('The CSV file could not be opened.');
        }

        $headers = fgetcsv($handle);
        if (! is_array($headers)) {
            fclose($handle);
            throw new RuntimeException('The CSV file has no header row.');
        }

        $headers = array_map(fn ($header) => $this->normaliseHeader((string) $header), $headers);
        $result = ['created' => 0, 'updated' => 0, 'skipped' => 0, 'errors' => []];
        $rowNumber = 1;
        $previous = [];

        while (($values = fgetcsv($handle)) !== false) {
            $rowNumber++;
            if (count(array_filter($values, fn ($value) => trim((string) $value) !== '')) === 0) {
                continue;
            }
            if (count($values) !== count($headers)) {
                $result['skipped']++;
                $result['errors'][] = "Row {$rowNumber}: column count does not match the header.";
                continue;
            }

            $row = array_combine($headers, $values);
            if (! is_array($row)) {
                continue;
            }

            $handleValue = trim((string) ($row['handle'] ?? $row['slug'] ?? ''));
            if ($handleValue !== '' && $handleValue !== ($previous['handle'] ?? null)) {
                $previous = [];
            }
            foreach (['handle', 'title', 'body_html', 'vendor', 'type', 'published', 'seo_title', 'seo_description', 'status'] as $field) {
                if (filled($row[$field] ?? null)) {
                    $previous[$field] = $row[$field];
                } elseif (array_key_exists($field, $previous)) {
                    $row[$field] = $previous[$field];
                }
            }

            try {
                $wasCreated = $this->importRow($row);
                $result[$wasCreated ? 'created' : 'updated']++;
            } catch (Throwable $exception) {
                $result['skipped']++;
                $result['errors'][] = "Row {$rowNumber}: {$exception->getMessage()}";
            }
        }

        fclose($handle);

        return $result;
    }

    /** @param array<string, string|null> $row */
    private function importRow(array $row): bool
    {
        $externalId = $this->digits($this->value($row, ['external_variant_id', 'variant_id', 'shopify_variant_id']));
        $baseSlug = Str::slug($this->value($row, ['slug', 'handle']));
        $option = $this->value($row, ['option1_value', 'variant_option', 'strength']);
        $slug = $baseSlug ?: Str::slug($this->value($row, ['name', 'title']));

        $existing = $externalId !== ''
            ? Product::query()->where('external_variant_id', $externalId)->first()
            : Product::query()->where('slug', $slug)->first();

        if ($existing && Product::query()->where('slug', $slug)->whereKeyNot($existing->getKey())->exists()) {
            $slug = $existing->slug;
        }

        if (! $existing && $option !== '' && strcasecmp($option, 'Default Title') !== 0) {
            $optionSlug = Str::slug($option);
            if ($optionSlug !== '' && Product::query()->where('slug', $slug)->exists()) {
                $slug .= '-'.$optionSlug;
            }
        }

        $name = $this->value($row, ['name', 'title']) ?: ($existing?->name ?? '');
        if ($name === '' || $slug === '') {
            throw new RuntimeException('name/title and slug/handle are required.');
        }
        if ($option !== '' && strcasecmp($option, 'Default Title') !== 0 && ! str_contains(strtolower($name), strtolower($option))) {
            $name .= ' — '.$option;
        }

        $price = $this->value($row, ['price', 'variant_price']);
        if ($price === '' && ! $existing) {
            throw new RuntimeException('price/Variant Price is required.');
        }
        if ($price !== '' && (! is_numeric($price) || (float) $price < 0)) {
            throw new RuntimeException('price must be a positive number.');
        }

        $categoryName = $this->value($row, ['category', 'category_name', 'type', 'product_type']) ?: 'Imported';
        $categorySlug = Str::slug($this->value($row, ['category_slug']) ?: $categoryName);
        $category = Category::query()->firstOrCreate(
            ['slug' => $categorySlug],
            ['name' => $categoryName, 'description' => null, 'sort_order' => 999]
        );

        $data = [
            'category_id' => $category->id,
            'name' => $name,
            'slug' => $slug,
            'external_variant_id' => $externalId !== '' ? $externalId : null,
            'summary' => $this->nullableValue($row, ['summary']),
            'description' => $this->nullableValue($row, ['description', 'body_html']),
            'image_url' => $this->nullableValue($row, ['image_url', 'image_src']),
            'image_alt' => $this->nullableValue($row, ['image_alt', 'image_alt_text']),
            'seo_title' => $this->nullableValue($row, ['seo_title']),
            'seo_description' => $this->nullableValue($row, ['seo_description']),
            'is_bestseller' => $this->boolean($row, ['is_bestseller', 'bestseller'], $existing?->is_bestseller ?? false),
            'is_featured' => $this->boolean($row, ['is_featured', 'featured'], $existing?->is_featured ?? false),
            'is_listed' => $this->listed($row, $existing?->is_listed ?? true),
            'sort_order' => max(0, (int) ($this->value($row, ['sort_order']) ?: ($existing?->sort_order ?? 0))),
        ];
        if ($price !== '') {
            $data['price'] = round((float) $price, 2);
        }

        $product = $existing ?? new Product();
        $wasCreated = ! $product->exists;
        $product->fill($data)->save();

        return $wasCreated;
    }

    private function normaliseHeader(string $header): string
    {
        return (string) Str::of($header)->replace("\xEF\xBB\xBF", '')->trim()->lower()
            ->replace([' ', '-', '/', '(', ')'], '_')->replaceMatches('/_+/', '_')->trim('_');
    }

    /** @param array<string, string|null> $row @param array<int, string> $keys */
    private function value(array $row, array $keys): string
    {
        foreach ($keys as $key) {
            if (filled($row[$key] ?? null)) {
                return trim((string) $row[$key]);
            }
        }

        return '';
    }

    /** @param array<string, string|null> $row @param array<int, string> $keys */
    private function nullableValue(array $row, array $keys): ?string
    {
        $value = $this->value($row, $keys);

        return $value === '' ? null : $value;
    }

    /** @param array<string, string|null> $row @param array<int, string> $keys */
    private function boolean(array $row, array $keys, bool $default): bool
    {
        $value = strtolower($this->value($row, $keys));

        return $value === '' ? $default : in_array($value, ['1', 'true', 'yes', 'y', 'on', 'active'], true);
    }

    /** @param array<string, string|null> $row */
    private function listed(array $row, bool $default): bool
    {
        $explicit = $this->value($row, ['is_listed', 'listed', 'visible']);
        if ($explicit !== '') {
            return in_array(strtolower($explicit), ['1', 'true', 'yes', 'y', 'on', 'active'], true);
        }
        $status = strtolower($this->value($row, ['status']));
        if ($status !== '') {
            return in_array($status, ['active', 'published'], true);
        }
        $published = $this->value($row, ['published']);

        return $published === '' ? $default : in_array(strtolower($published), ['1', 'true', 'yes', 'y', 'on'], true);
    }

    private function digits(string $value): string
    {
        return preg_match('/(\d{6,32})(?:\D*)$/', $value, $match) ? $match[1] : '';
    }
}
