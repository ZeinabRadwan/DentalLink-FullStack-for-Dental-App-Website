@php
    $name = $name ?? 'quantity';
    $value = (int) ($value ?? 1);
    $min = (int) ($min ?? 1);
    $max = (int) ($max ?? 99);
    $id = $id ?? 'qty-' . uniqid();
    $size = $size ?? 'md';
@endphp
<div class="store-qty store-qty--{{ $size }}" data-qty-stepper>
    <button type="button" class="store-qty__btn" data-qty-minus aria-label="Decrease quantity">−</button>
    <input
        type="number"
        id="{{ $id }}"
        name="{{ $name }}"
        value="{{ $value }}"
        min="{{ $min }}"
        max="{{ $max }}"
        class="store-qty__input"
        data-qty-input
        aria-label="Quantity"
    >
    <button type="button" class="store-qty__btn" data-qty-plus aria-label="Increase quantity">+</button>
</div>
