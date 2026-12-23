@canany(['manage product display settings','create product display settings','edit product display settings'])
<button type="button" class="sh-display-btn" data-display-settings
    data-show-url="{{ route('shopify.product.display.show', ['id'=>basename($displayProduct['id'])]) }}"
    data-existing-url="{{ route('shopify.product.display.existing', ['id'=>basename($displayProduct['id'])]) }}"
    data-save-url="{{ route('shopify.product.display.save', ['id'=>basename($displayProduct['id'])]) }}">
    <i class="fas fa-image" aria-hidden="true"></i> Display Settings
</button>
@endcanany
