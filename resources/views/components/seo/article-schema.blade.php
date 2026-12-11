@props(['article', 'url'])

{{-- Article JSON-LD for a blog post or insight, pushed to the layout's json-ld stack. --}}
@php
    $company ??= app(\App\Support\CompanyProfile::class);
    $organization = ['@type' => 'Organization', '@id' => url('/').'#organization', 'name' => $company->name(), 'url' => url('/')];

    $articleSchema = array_filter([
        '@context' => 'https://schema.org',
        '@type' => 'Article',
        'headline' => $article->title,
        'description' => $article->seo_description ?: $article->excerpt,
        'image' => $article->image ? asset('uploads/'.$article->image) : null,
        'mainEntityOfPage' => $url,
        'datePublished' => $article->published_at?->toIso8601String(),
        'dateModified' => $article->updated_at?->toIso8601String(),
        'author' => filled($article->author) ? ['@type' => 'Person', 'name' => $article->author] : $organization,
        'publisher' => $organization,
    ]);
@endphp

@push('json-ld')
    <script type="application/ld+json">{!! json_encode($articleSchema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG) !!}</script>
@endpush
