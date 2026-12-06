<h1>{{ __('common.checkout') }}</h1>

<form action="{{ route('order.store') }}" method="POST">
    @csrf

    <input type="text" name="customer_name" placeholder="{{ __('common.name') }}" required><br>

    <input type="text" name="customer_phone" placeholder="{{ __('common.phone') }}" required><br>

    <input type="email" name="customer_email" placeholder="{{ __('common.email') }}"><br>

    <input type="text" name="city" placeholder="{{ __('common.city') }}"><br>

    <textarea name="address" placeholder="{{ __('common.address') }}" required></textarea><br>

    <select name="payment_method">
        <option value="cash">{{ __('common.cash_on_delivery') }}</option>
    </select>

    <button type="submit">{{ __('common.place_order') }}</button>
</form>
