@props(['items' => []])

{{--
    BreadcrumbList JSON-LD for pages without a visible breadcrumb band, pushed
    to the layout's json-ld stack. `items` maps label => url; the homepage is
    added in front and a null url marks the current page.
--}}
@php
    $crumbs = collect([__('common.home') => localized_route('home')])->merge($items);

    $breadcrumbSchema = [
        '@context' => 'https://schema.org',
        '@type' => 'BreadcrumbList',
        'itemListElement' => $crumbs->map(fn (?string $url, string $label): array => ['name' => $label, 'url' => $url])
            ->values()
            ->map(fn (array $crumb, int $index): array => [
                '@type' => 'ListItem',
                'position' => $index + 1,
                'name' => $crumb['name'],
                'item' => $crumb['url'] ?? url()->current(),
            ])->all(),
    ];
@endphp

@push('json-ld')
    <script type="application/ld+json">{!! json_encode($breadcrumbSchema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG) !!}</script>
@endpush
