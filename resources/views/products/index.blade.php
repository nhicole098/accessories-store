
@extends('layouts.app')

@section('content')

<style>
    /* HERO BANNER */
    .hero {
        background: #e9e1d5;
        padding: 65px 55px;
        border-radius: 8px;
        margin-bottom: 55px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 30px;
        overflow: hidden;
    }

    .hero-content {
        max-width: 600px;
    }

    .hero-label {
        font-size: 12px;
        letter-spacing: 4px;
        font-weight: bold;
        color: #8b765e;
        margin-bottom: 18px;
    }

    .hero h1 {
        font-family: Georgia, serif;
        font-size: clamp(34px, 5vw, 55px);
        line-height: 1.15;
        color: #25221e;
        margin-bottom: 18px;
    }

    .hero p {
        color: #71685e;
        font-size: 15px;
        line-height: 1.8;
        margin-bottom: 25px;
    }

    .hero-button {
        display: inline-block;
        background: #22211f;
        color: white;
        padding: 13px 25px;
        text-decoration: none;
        font-size: 13px;
        letter-spacing: 1px;
        transition: 0.3s;
    }

    .hero-button:hover {
        background: #9b866b;
    }

    .hero-decoration {
        font-family: Georgia, serif;
        font-size: clamp(70px, 12vw, 145px);
        color: rgba(139, 118, 94, 0.25);
        font-style: italic;
        padding-right: 20px;
    }

    /* ALERT MESSAGES */
    .alert-message {
        padding: 15px 20px;
        border-radius: 5px;
        margin-bottom: 20px;
        font-size: 14px;
    }

    .success-message {
        background: #edf7ee;
        color: #28633b;
        border: 1px solid #c8e5ce;
    }

    .error-message {
        background: #fff0ee;
        color: #a33b32;
        border: 1px solid #edc7c2;
    }

    /* SECTION HEADINGS */
    .collection-heading {
        text-align: center;
        margin-bottom: 30px;
    }

    .collection-heading p {
        color: #9b866b;
        font-size: 12px;
        letter-spacing: 3px;
        margin-bottom: 8px;
    }

    .collection-heading h2 {
        font-family: Georgia, serif;
        font-size: 32px;
        margin-bottom: 8px;
    }

    .collection-heading span {
        color: #888;
        font-size: 14px;
    }

    /* SHOP BY CATEGORY */
    .category-section {
        margin-bottom: 55px;
    }

    .category-grid {
        display: grid;
        grid-template-columns: repeat(4, minmax(0, 1fr));
        gap: 15px;
    }

    .category-card {
        background: #fff;
        border: 1px solid #e7e2da;
        border-radius: 5px;
        padding: 22px 18px;
        text-decoration: none;
        color: #25221e;
        display: flex;
        justify-content: space-between;
        align-items: center;
        font-size: 14px;
        font-weight: 600;
        transition: 0.3s;
    }

    .category-card:hover {
        background: #e9e1d5;
        border-color: #cbb99f;
        transform: translateY(-3px);
    }

    .category-arrow {
        color: #9b7653;
        font-size: 20px;
    }

    /* SEARCH AND FILTER */
    .filter-form {
        display: grid;
        grid-template-columns: 2fr 2fr auto auto;
        gap: 10px;
        margin-bottom: 30px;
    }

    .filter-form input,
    .filter-form select {
        margin: 0;
    }

    .filter-form button,
    .filter-form a {
        display: flex;
        align-items: center;
        justify-content: center;
        min-width: 75px;
    }

    /* PRODUCT GRID */
    .product-grid {
        display: grid;
        grid-template-columns: repeat(5, minmax(0, 1fr));
        gap: 20px;
    }

    /* PRODUCT CARDS */
    .product-card {
        background: white;
        border: 1px solid #e7e2da;
        border-radius: 7px;
        overflow: hidden;
        transition: 0.3s;
    }

    .product-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 25px rgba(0,0,0,0.08);
    }

    .product-card img {
        width: 100%;
        height: 220px;
        object-fit: contain;
        background: white;
        display: block;
        padding: 10px;
        box-sizing: border-box;
    }

    .product-info {
        padding: 15px;
    }

    .product-category {
        color: #999;
        font-size: 12px;
        margin-bottom: 6px;
    }

    .product-name {
        font-size: 16px;
        line-height: 1.4;
        margin-bottom: 8px;
        min-height: 40px;
    }

    .product-price {
        color: #9b7653;
        font-size: 17px;
        margin-bottom: 8px;
    }

    .product-stock {
        color: #888;
        font-size: 13px;
    }

    .stock-available {
        color: #428052;
    }

    .stock-empty {
        color: #b83232;
    }

    /* PRODUCT ACTIONS */
    .product-actions {
        display: flex;
        flex-direction: column;
        gap: 9px;
        margin-top: 15px;
    }

    .add-cart-form {
        width: 100%;
    }

    .add-cart-btn {
        width: 100%;
        padding: 12px;
        background: #25221e;
        color: white;
        border: 1px solid #25221e;
        border-radius: 4px;
        cursor: pointer;
        font-size: 13px;
        font-weight: 600;
        transition: 0.3s;
    }

    .add-cart-btn:hover {
        background: #9b7653;
        border-color: #9b7653;
    }

    .out-of-stock {
        background: #aaa;
        border-color: #aaa;
        cursor: not-allowed;
    }

    .management-buttons {
        display: grid;
        grid-template-columns: 1.4fr 0.7fr 0.8fr;
        gap: 6px;
    }

    .action-btn {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 100%;
        box-sizing: border-box;
        padding: 9px 5px;
        border-radius: 4px;
        font-size: 11px;
        text-decoration: none;
        border: 1px solid transparent;
        cursor: pointer;
        text-align: center;
        font-weight: 600;
        transition: 0.3s;
    }

    .view-btn {
        background: #e9e1d5;
        color: #25221e;
        border-color: #e9e1d5;
    }

    .edit-btn {
        background: white;
        color: #71685e;
        border-color: #ded8ce;
    }

    .delete-btn {
        background: #fff0ee;
        color: #a33b32;
        border-color: #edc7c2;
    }

    .view-btn:hover,
    .edit-btn:hover {
        background: #d8cbbb;
    }

    .delete-btn:hover {
        background: #f9deda;
    }

    /* EMPTY PRODUCTS */
    .empty-products {
        background: white;
        padding: 50px 20px;
        text-align: center;
        border-radius: 7px;
    }

    /* PAGINATION */
    #products nav[role="navigation"] {
        display: flex;
        justify-content: center;
        margin-top: 25px;
        font-size: 13px;
    }

    #products nav[role="navigation"] a,
    #products nav[role="navigation"] span {
        padding: 6px 10px !important;
        font-size: 13px !important;
    }

    #products nav[role="navigation"] svg {
        width: 16px;
        height: 16px;
    }

    /* RESPONSIVE DESIGN */
    @media (max-width: 1000px) {
        .product-grid {
            grid-template-columns: repeat(3, minmax(0, 1fr));
        }
    }

    @media (max-width: 750px) {
        .hero {
            padding: 40px 25px;
        }

        .hero-decoration {
            display: none;
        }

        .filter-form {
            grid-template-columns: 1fr 1fr;
        }

        .category-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }
    }

    @media (max-width: 480px) {
        .hero {
            padding: 35px 20px;
        }

        .filter-form {
            grid-template-columns: 1fr;
        }

        .collection-heading h2 {
            font-size: 26px;
        }

        .product-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 12px;
        }

        .product-card img {
            height: 160px;
        }

        .product-info {
            padding: 10px;
        }

        .product-name {
            font-size: 14px;
        }

        .management-buttons {
            grid-template-columns: 1fr 1fr;
        }

        .management-buttons form {
            grid-column: span 2;
        }

        .action-btn {
            padding: 10px 5px;
        }
    }
</style>


<!-- SUCCESS AND ERROR MESSAGES -->
@if(session('success'))
    <div class="alert-message success-message">
        ✓ {{ session('success') }}
    </div>
@endif

@if(session('error'))
    <div class="alert-message error-message">
        ⚠ {{ session('error') }}
    </div>
@endif


<!-- HERO BANNER -->
<section class="hero">

    <div class="hero-content">

        <div class="hero-label">
            THE ACCESSORIES COLLECTION
        </div>

        <h1>Style Starts With The Details.</h1>

    </div>

    <div class="hero-decoration">
        Elegance
    </div>

</section>

<!-- PRODUCT COLLECTION -->
<section id="products">

    <div class="collection-heading">

        <h2>Our Accessories</h2>

    </div>


    <!-- SEARCH AND CATEGORY FILTER -->
    <form action="{{ route('products.index') }}"
          method="GET"
          class="filter-form">

        <input type="text"
               name="search"
               placeholder="Search products..."
               value="{{ request('search') }}">

        <select name="category">

            <option value="">All Categories</option>

            @foreach($categories as $category)

                <option value="{{ $category->id }}"
                    {{ request('category') == $category->id ? 'selected' : '' }}>

                    {{ $category->name }}

                </option>

            @endforeach

        </select>

        <button type="submit" class="btn">
            Search
        </button>

        <a href="{{ route('products.index') }}" class="btn">
            Reset
        </a>

    </form>


    @if($products->count() > 0)

        <div class="product-grid">

            @foreach($products as $product)

                <div class="product-card">

                    <img src="{{ asset('storage/' . $product->image) }}"
                         alt="{{ $product->name }}">

                    <div class="product-info">

                        <p class="product-category">
                            {{ $product->category->name }}
                        </p>

                        <h3 class="product-name">
                            {{ $product->name }}
                        </h3>

                        <h3 class="product-price">
                            ₱{{ number_format($product->price, 2) }}
                        </h3>

                        <p class="product-stock {{ $product->stock > 0 ? 'stock-available' : 'stock-empty' }}">
                            @if($product->stock > 0)
                                Stock: {{ $product->stock }} available
                            @else
                                Out of Stock
                            @endif
                        </p>


                        <!-- PRODUCT ACTIONS -->
                        <div class="product-actions">

                            <!-- ADD TO CART -->
                            @if($product->stock > 0)

                                <form action="{{ route('cart.add', $product->id) }}"
                                      method="POST"
                                      class="add-cart-form">

                                    @csrf

                                    <input type="hidden" name="quantity" value="1">

                                    <button type="submit" class="add-cart-btn">
                                        + Add to Cart
                                    </button>

                                </form>

                            @else

                                <button type="button"
                                        class="add-cart-btn out-of-stock"
                                        disabled>
                                    Out of Stock
                                </button>

                            @endif


                            <!-- VIEW, EDIT, DELETE -->
                            <div class="management-buttons">

                                <a href="{{ route('products.show', $product->id) }}"
                                   class="action-btn view-btn">
                                    View Details
                                </a>

                                <a href="{{ route('products.edit', $product->id) }}"
                                   class="action-btn edit-btn">
                                    Edit
                                </a>

                                <form action="{{ route('products.destroy', $product->id) }}"
                                      method="POST"
                                      onsubmit="return confirm('Are you sure you want to delete this product?');">

                                    @csrf
                                    @method('DELETE')

                                    <button type="submit" class="action-btn delete-btn">
                                        Delete
                                    </button>

                                </form>

                            </div>

                        </div>

                    </div>

                </div>

            @endforeach

        </div>


        <!-- PAGINATION -->
        <div style="margin-top:30px;">
            {{ $products->links() }}
        </div>


    @else

        <div class="empty-products">

            <h2>No Products Found</h2>

            <p style="margin:12px 0;">
                There are currently no products to display.
            </p>

            <a href="{{ route('products.create') }}" class="btn">
                Add Your First Product
            </a>

        </div>

    @endif

</section>

@endsection
