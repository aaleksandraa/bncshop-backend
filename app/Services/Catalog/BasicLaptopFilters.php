<?php

namespace App\Services\Catalog;

use App\Models\Category;

class BasicLaptopFilters
{
    /** @var list<string> */
    private const ATTRIBUTE_LABELS = [
        'ram',
        'ssd kapacitet',
        'dijagonala ekrana',
        'operativni sistem',
        'proizvodjac procesora',
        'vrsta graficke kartice',
    ];

    public function appliesTo(Category $category): bool
    {
        $slug = mb_strtolower((string) $category->full_slug);

        return $slug === 'laptopi'
            || $slug === 'it-oprema/laptopi'
            || str_ends_with($slug, '/laptopi')
            || str_contains($slug, '/laptopi/');
    }

    public function allowsAttribute(string $label): bool
    {
        return in_array($this->normalize($label), self::ATTRIBUTE_LABELS, true);
    }

    private function normalize(string $label): string
    {
        $label = mb_strtolower(trim($label));
        $label = strtr($label, [
            'č' => 'c',
            'ć' => 'c',
            'đ' => 'dj',
            'š' => 's',
            'ž' => 'z',
        ]);
        $label = preg_replace('/\s+/', ' ', $label) ?? $label;

        return $label;
    }
}
