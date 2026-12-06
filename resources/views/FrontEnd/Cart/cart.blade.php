<h1>{{ __('common.cart') }}</h1>

@php $total = 0; @endphp

@if (session('cart'))

    @foreach (session('cart') as $item)
        <p>

            {{ $item['name'] }}

            <br>

            {{ $item['variant_name'] ?? __('common.default') }}
            :
            {{ $item['variant_value'] ?? '' }}

            <br>

            {{ __('common.qty') }} :
            {{ $item['qty'] }}

            <br>

            {{ __('common.price') }} :
            ৳ {{ $item['price'] }}

            <br>

            {{ __('common.total') }} :
            ৳ {{ $item['price'] * $item['qty'] }}

        </p>
    @endforeach

    <h3>{{ __('common.total') }}: {{ $total }}</h3>

    <a href="{{ route('checkout') }}">{{ __('common.checkout') }}</a>
@else
    <h3>{{ __('common.cart_is_empty') }}</h3>
@endif
