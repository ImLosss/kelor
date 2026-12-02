{!! html_entity_decode('&lt;?xml version="1.0" encoding="UTF-8"?&gt;') !!}
<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9" xmlns:image="http://www.google.com/schemas/sitemap-image/1.1">
    <url>
        <loc>{{ url('/') }}</loc>
        <changefreq>weekly</changefreq>
        <priority>1.0</priority>
    </url>
    @foreach ($products as $product)
        <url>
            <loc>{{ route('products.show', $product->slug) }}</loc>
            <lastmod>{{ $product->updated_at?->toAtomString() }}</lastmod>
            <changefreq>monthly</changefreq>
            <priority>0.8</priority>
            @if ($product->image)
                <image:image>
                    <image:loc>{{ media_url($product->image) }}</image:loc>
                    <image:title>{{ $product->name }}</image:title>
                </image:image>
            @endif
        </url>
    @endforeach
</urlset>
