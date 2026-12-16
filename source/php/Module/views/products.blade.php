@if (empty($products))
    @if (current_user_can('edit_modules'))
        @notice([
            'type' => 'info',
            'message' => [
                'title' => __('Products', 'modularity-products'),
                'text' => __('Add a product to display this module.', 'modularity-products'),
            ],
            'icon' => ['name' => 'info'],
        ])
        @endnotice
    @endif
    @php return; @endphp
@endif
@if (!$hideTitle && !empty($postTitle))
    @typography([
        'element' => 'h2',
        'classList' => ['u-margin--0']
    ])
        {{ $postTitle }}
    @endtypography
@endif

<div class="o-grid modularity-products-container u-height--100">
    @foreach ($products as $product)
        <div class="o-grid-{{ 12/count($products) }}@md">
            @product([
                'heading' => $product['heading'],
                'backgroundColor' => $product['backgroundColor'] ?? 'primary',
                'label' => $product['label'],
                'image' => [
                    'src' => $product['image']['url'],
                    'alt' => $product['image']['alt'] ?? $product['image']['name']
                ],
                'meta' => $product['metaText'] ?? '',
                'prices' => $product['prices'],
                'bulletPoints' => $product['bulletPoints'],
                'button' => !empty($product['button']['label']) ? [
                    'text' => $product['button']['label'],
                    'href' => $product['button']['href'] ?? null
                ] : null,
                'featured' => $product['featured'],
                'attributeList' => $product['backgroundColor'] === 'custom' ? [
                    'style' => '--c-product-custom-color: ' . $product['customColor'] . ';'
                ] : []
            ])
            @endproduct
        </div>
    @endforeach
</div>
