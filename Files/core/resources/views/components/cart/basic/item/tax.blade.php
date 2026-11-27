@if ($item['product']->tax_status == 'taxable')
    <li><span class="cart-tax-text">{{ __($item['tax_name']) }}:</span> <span class="text--base cart-value">{{ showAmount($item['tax_rate'], currencyFormat: false) }}% ({{ showAmount($item['tax_amount']) }})</span></li>
    <li><span class="cart-tax-text">@lang('After Tax'):</span> <span class="text--base cart-value">{{ showAmount($item['after_tax']) }}</span></li>
@endif