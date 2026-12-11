
@extends('layouts.app')

@section('content')

<style>
    .cart-heading {
        text-align: center;
        margin-bottom: 35px;
    }

    .cart-heading p {
        color: #9b866b;
        font-size: 12px;
        letter-spacing: 3px;
        margin-bottom: 8px;
    }

    .cart-heading h1 {
        font-family: Georgia, serif;
        font-size: 32px;
        color: #25221e;
    }

    .cart-container {
        background: white;
        padding: 20px;
        border: 1px solid #e7e2da;
        border-radius: 7px;
    }

    .cart-item {
        display: grid;
        grid-template-columns: 85px 1fr auto;
        align-items: center;
        gap: 20px;
        padding: 20px 0;
        border-bottom: 1px solid #eee;
    }

    .cart-item img {
        width: 85px;
        height: 85px;
        object-fit: contain;
    }

    .cart-item-info h3 {
        font-size: 15px;
        margin-bottom: 8px;
    }

    .cart-item-info p {
        color: #888;
        font-size: 13px;
        margin-bottom: 5px;
    }

    .cart-subtotal {
        color: #9b7653 !important;
        font-weight: bold;
    }

    /* QUANTITY CONTROLS */
    .quantity-section {
        display: flex;
        align-items: center;
        gap: 8px;
        margin: 12px 0;
        flex-wrap: wrap;
    }

    .quantity-section label {
        font-size: 13px;
        color: #71685e;
    }

    .quantity-control {
        display: flex;
        align-items: center;
        border: 1px solid #d8d2c9;
        border-radius: 4px;
        overflow: hidden;
    }

    .quantity-btn {
        width: 32px;
        height: 32px;
        background: #f8f6f2;
        border: none;
        cursor: pointer;
        font-size: 18px;
        color: #25221e;
    }

    .quantity-btn:hover {
        background: #e9e1d5;
    }

    .quantity-input {
        width: 48px;
        height: 32px;
        margin: 0;
        padding: 4px;
        border: none;
        border-left: 1px solid #d8d2c9;
        border-right: 1px solid #d8d2c9;
        border-radius: 0;
        text-align: center;
        font-size: 13px;
    }

    .update-btn {
        background: #e9e1d5;
        color: #25221e;
        border: 1px solid #e9e1d5;
        padding: 8px 13px;
        border-radius: 4px;
        cursor: pointer;
        font-size: 12px;
        font-weight: 600;
    }

    .update-btn:hover {
        background: #d8cbbb;
    }

    .remove-btn {
        background: #fff0ee;
        color: #a33b32;
        border: 1px solid #edc7c2;
        padding: 9px 14px;
        border-radius: 4px;
        cursor: pointer;
        font-size: 12px;
    }

    .remove-btn:hover {
        background: #f9deda;
    }

    /* CART TOTAL */
    .cart-total {
        text-align: right;
        padding: 25px 0;
    }

    .cart-total p {
        font-size: 14px;
        margin-bottom: 12px;
    }

    .cart-total h2 {
        font-family: Georgia, serif;
        color: #9b7653;
        font-size: 25px;
    }

    .cart-total small {
        display: block;
        color: #999;
        font-size: 12px;
        margin-top: 10px;
    }

    /* CART FOOTER BUTTONS */
    .cart-footer {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 15px;
        margin-top: 10px;
    }

    .continue-btn {
        background: #22211f;
        color: white;
        padding: 12px 18px;
        text-decoration: none;
        border-radius: 3px;
        font-size: 13px;
    }

    .continue-btn:hover {
        background: #9b866b;
    }

    .clear-btn {
        background: #777;
        color: white;
        border: none;
        padding: 12px 18px;
        border-radius: 3px;
        cursor: pointer;
        font-size: 13px;
    }

    .clear-btn:hover {
        background: #555;
    }

    /* EMPTY CART */
    .empty-cart {
        text-align: center;
        background: white;
        padding: 60px 20px;
        border: 1px solid #e7e2da;
        border-radius: 7px;
    }

    .empty-cart h2 {
        font-family: Georgia, serif;
        margin-bottom: 12px;
    }

    .empty-cart p {
        color: #888;
        margin-bottom: 22px;
    }

    @media (max-width: 600px) {
        .cart-container {
            padding: 12px;
        }

        .cart-item {
            grid-template-columns: 65px 1fr;
            gap: 12px;
        }

        .cart-item img {
            width: 65px;
            height: 65px;
        }

        .cart-item-actions {
            grid-column: 2;
        }

        .quantity-section {
            gap: 6px;
        }

        .cart-heading h1 {
            font-size: 26px;
        }

        .cart-footer {
            flex-direction: column;
            align-items: stretch;
        }

        .cart-footer a,
        .cart-footer button {
            text-align: center;
        }
    }
</style>


<!-- CART HEADING -->
<div class="cart-heading">

    <p>YOUR SHOPPING BAG</p>

    <h1>My Shopping Cart</h1>

</div>


@if(count($cart) > 0)

    @php
        $total = 0;
    @endphp

    <div class="cart-container">

        @foreach($cart as $id => $item)

            @php
                $subtotal = $item['price'] * $item['quantity'];
                $total += $subtotal;
            @endphp

            <div class="cart-item">

                <!-- PRODUCT IMAGE -->
                <img src="{{ asset('storage/' . $item['image']) }}"
                     alt="{{ $item['name'] }}">

                <!-- PRODUCT INFORMATION -->
                <div class="cart-item-info">

                    <h3>{{ $item['name'] }}</h3>

                    <p>
                        Price: ₱{{ number_format($item['price'], 2) }}
                    </p>

                    <!-- UPDATE QUANTITY FORM -->
                    <form action="{{ route('cart.update', $id) }}"
                          method="POST">

                        @csrf
                        @method('PUT')

                        <div class="quantity-section">

                            <label>Quantity:</label>

                            <div class="quantity-control">

                                <button type="button"
                                        class="quantity-btn"
                                        onclick="changeQuantity(this, -1)">
                                    −
                                </button>

                                <input type="number"
                                       name="quantity"
                                       class="quantity-input"
                                       value="{{ $item['quantity'] }}"
                                       min="1"
                                       required>

                                <button type="button"
                                        class="quantity-btn"
                                        onclick="changeQuantity(this, 1)">
                                    +
                                </button>

                            </div>

                            <button type="submit" class="update-btn">
                                Update
                            </button>

                        </div>

                    </form>

                    <p class="cart-subtotal">
                        Subtotal: ₱{{ number_format($subtotal, 2) }}
                    </p>

                </div>


                <!-- REMOVE PRODUCT -->
                <div class="cart-item-actions">

                    <form action="{{ route('cart.remove', $id) }}"
                          method="POST">

                        @csrf
                        @method('DELETE')

                        <button type="submit" class="remove-btn">
                            Remove
                        </button>

                    </form>

                </div>

            </div>

        @endforeach


        <!-- TOTAL AMOUNT -->
        <div class="cart-total">

            <p>Total Amount</p>

            <h2>₱{{ number_format($total, 2) }}</h2>

            <small>This is your current cart total.</small>

        </div>


        <!-- CART FOOTER -->
        <div class="cart-footer">

            <a href="{{ route('products.index') }}"
               class="continue-btn">
                Continue Shopping
            </a>

            <form action="{{ route('cart.clear') }}"
                  method="POST"
                  onsubmit="return confirm('Are you sure you want to clear your cart?');">

                @csrf
                @method('DELETE')

                <button type="submit" class="clear-btn">
                    Clear Cart
                </button>

            </form>

        </div>

    </div>

@else

    <!-- EMPTY CART -->
    <div class="empty-cart">

        <h2>Your Cart is Empty</h2>

        <p>
            You haven't added any products to your shopping cart yet.
        </p>

        <a href="{{ route('products.index') }}" class="continue-btn">
            Start Shopping
        </a>

    </div>

@endif


<!-- QUANTITY BUTTON SCRIPT -->
<script>
    function changeQuantity(button, amount) {
        const input = button.parentElement.querySelector('.quantity-input');

        let quantity = parseInt(input.value) || 1;

        quantity += amount;

        if (quantity < 1) {
            quantity = 1;
        }

        input.value = quantity;
    }
</script>

@endsection
