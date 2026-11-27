<li>
    <strong>{{ __($product->tax->name) }} :</strong>
    <span class="value">{{ showAmount($product->tax->rate, currencyFormat: false) }}%</span>
</li>
