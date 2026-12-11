
@extends('layouts.app')

@section('content')

<style>
    .back-button {
        display: inline-block;
        color: #71685e;
        text-decoration: none;
        font-size: 14px;
        margin-bottom: 25px;
        transition: 0.3s;
    }

    .back-button:hover {
        color: #9b7653;
    }

    .product-detail {
        display: grid;
        grid-template-columns: 1.1fr 1fr;
        gap: 50px;
        background: white;
        padding: 35px;
        border: 1px solid #e7e2da;
        border-radius: 8px;
    }

    .detail-image {
        background: #f8f6f2;
        border-radius: 6px;
        display: flex;
        align-items: center;
        justify-content: center;
        min-height: 400px;
        padding: 20px;
    }

    .detail-image img {
        width: 100%;
        max-height: 480px;
        object-fit: contain;
    }

    .detail-info {
        padding: 20px 0;
    }

    .detail-label {
        color: #9b866b;
        font-size: 12px;
        letter-spacing: 3px;
        font-weight: bold;
        margin-bottom: 15px;
    }

    .detail-category {
        color: #999;
        font-size: 14px;
        margin-bottom: 12px;
    }

    .detail-title {
        font-family: Georgia, serif;
        font-size: 35px;
        line-height: 1.3;
        margin-bottom: 18px;
        color: #25221e;
    }

    .detail-price {
        color: #9b7653;
        font-size: 27px;
        margin-bottom: 25px;
    }

    .detail-description {
        color: #71685e;
        line-height: 1.9;
        font-size: 15px;
        margin-bottom: 25px;
    }

    .detail-divider {
        border: none;
        border-top: 1px solid #e7e2da;
        margin: 22px 0;
    }

    .stock-info {
        background: #f8f6f2;
        padding: 15px;
        border-radius: 5px;
        margin-bottom: 25px;
        font-size: 14px;
    }

    .detail-actions {
        display: flex;
        gap: 12px;
        flex-wrap: wrap;
    }

    .back-products {
        background: #e9e1d5;
        color: #25221e;
        border: 1px solid #e9e1d5;
    }

    .back-products:hover {
        background: #d8cbbb;
    }

    @media (max-width: 750px) {
        .product-detail {
            grid-template-columns: 1fr;
            gap: 20px;
            padding: 20px;
        }

        .detail-image {
            min-height: 280px;
        }

        .detail-title {
            font-size: 28px;
        }

        .detail-info {
            padding: 10px 0;
        }
    }
</style>


<!-- BACK BUTTON -->
<a href="{{ route('products.index') }}" class="back-button">
    ← Back to Collection
</a>


<!-- PRODUCT DETAILS -->
<div class="product-detail">

    <!-- PRODUCT IMAGE -->
    <div class="detail-image">

        <img src="{{ asset('storage/' . $product->image) }}"
             alt="{{ $product->name }}">

    </div>


    <!-- PRODUCT INFORMATION -->
    <div class="detail-info">

        <p class="detail-label">
            ACCESSORIES COLLECTION
        </p>

        <p class="detail-category">
            {{ $product->category->name }}
        </p>

        <h1 class="detail-title">
            {{ $product->name }}
        </h1>

        <h2 class="detail-price">
            ₱{{ number_format($product->price, 2) }}
        </h2>

        <hr class="detail-divider">

        <h3 style="font-size:16px; margin-bottom:10px;">
            Product Description
        </h3>

        <p class="detail-description">
            {{ $product->description ?: 'No description available.' }}
        </p>

        <div class="stock-info">
            <strong>Available Stock:</strong>
            {{ $product->stock }} items
        </div>

        <div class="detail-actions">

            <a href="{{ route('products.edit', $product->id) }}"
               class="btn">
                Edit Product
            </a>

            <a href="{{ route('products.index') }}"
               class="btn back-products">
                Back to Products
            </a>

        </div>

    </div>

</div>

@endsection
