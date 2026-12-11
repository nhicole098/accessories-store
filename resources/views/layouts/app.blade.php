
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>ACCESSORIES STORE</title>

    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        :root {
            --black: #22211f;
            --beige: #e9e1d5;
            --cream: #f8f6f2;
            --white: #ffffff;
            --gray: #77736e;
            --border: #e7e2da;
        }

        body {
            font-family: Arial, sans-serif;
            background: var(--cream);
            color: var(--black);
            line-height: 1.6;
        }

        /* HEADER */
        header {
            background: var(--black);
            color: var(--white);
            padding: 20px 7%;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 15px;
        }

        header h2 {
            letter-spacing: 3px;
            font-size: 23px;
            font-weight: 700;
        }

        header nav {
            display: flex;
            align-items: center;
            gap: 28px;
        }

        header a {
            color: var(--white);
            text-decoration: none;
            font-size: 14px;
            transition: 0.3s;
        }

        header a:hover {
            color: #cbb99f;
        }

        /* CART NAVIGATION */
        .cart-link {
            display: flex;
            align-items: center;
            gap: 7px;
        }

        .cart-count {
            background: var(--beige);
            color: var(--black);
            min-width: 21px;
            height: 21px;
            padding: 0 6px;
            border-radius: 50px;
            display: inline-flex;
            justify-content: center;
            align-items: center;
            font-size: 11px;
            font-weight: bold;
        }

        /* MAIN CONTAINER */
        .container {
            width: 86%;
            max-width: 1250px;
            margin: 40px auto;
            min-height: 65vh;
        }

        /* BUTTONS */
        .btn {
            display: inline-block;
            padding: 11px 19px;
            background: var(--black);
            color: var(--white);
            text-decoration: none;
            border: 1px solid var(--black);
            cursor: pointer;
            border-radius: 3px;
            font-size: 13px;
            transition: 0.3s;
        }

        .btn:hover {
            background: #9b866b;
            border-color: #9b866b;
        }

        button {
            font-family: inherit;
        }

        /* MESSAGES */
        .message {
            background: #e5efe4;
            color: #32613a;
            padding: 13px 17px;
            margin-bottom: 22px;
            border-radius: 4px;
            border: 1px solid #cbdcc9;
        }

        .error-message {
            background: #fff0ee;
            color: #a33b32;
            padding: 13px 17px;
            margin-bottom: 22px;
            border-radius: 4px;
            border: 1px solid #edc7c2;
        }

        /* FORMS */
        input, select, textarea {
            width: 100%;
            padding: 12px 14px;
            margin: 8px 0 18px;
            border: 1px solid #d8d2c9;
            border-radius: 3px;
            background: white;
            font-family: inherit;
            font-size: 14px;
            outline: none;
        }

        input:focus, select:focus, textarea:focus {
            border-color: #9b866b;
        }

        label {
            font-weight: 600;
            font-size: 14px;
        }

        /* PRODUCT GRID */
        .product-grid {
            display: grid;
            grid-template-columns: repeat(5, minmax(0, 1fr));
            gap: 20px;
        }

        .product-card {
            background: white;
            border: 1px solid var(--border);
            border-radius: 7px;
            overflow: hidden;
            transition: transform 0.25s, box-shadow 0.25s;
        }

        .product-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 8px 22px rgba(0,0,0,0.08);
        }

        .product-card img {
            width: 100%;
            height: 210px;
            object-fit: contain;
            background: white;
            display: block;
        }

        .product-card .product-info {
            padding: 13px;
        }

        /* PAGINATION */
        nav[role="navigation"] {
            display: flex;
            justify-content: center;
            margin-top: 25px;
            font-size: 13px;
        }

        nav[role="navigation"] a,
        nav[role="navigation"] span {
            padding: 6px 10px !important;
            font-size: 13px !important;
        }

        nav[role="navigation"] svg {
            width: 16px;
            height: 16px;
        }

        /* FOOTER */
        footer {
            text-align: center;
            padding: 30px 15px;
            background: var(--black);
            color: #ddd5ca;
            margin-top: 60px;
            font-size: 13px;
            letter-spacing: 0.5px;
        }

        /* RESPONSIVE */
        @media (max-width: 1000px) {
            .product-grid {
                grid-template-columns: repeat(3, minmax(0, 1fr));
            }
        }

        @media (max-width: 650px) {
            header {
                padding: 18px 5%;
            }

            header h2 {
                font-size: 19px;
            }

            header nav {
                gap: 15px;
                flex-wrap: wrap;
            }

            header a {
                font-size: 12px;
            }

            .container {
                width: 92%;
                margin: 25px auto;
            }

            .product-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
                gap: 12px;
            }

            .product-card img {
                height: 160px;
            }
        }
    </style>
</head>

<body>

    <header>

        <h2>ACCESSORIES STORE</h2>

        <nav>

            <a href="{{ route('products.index') }}">
                HOME
            </a>

            <a href="{{ route('products.create') }}">
                ADD PRODUCT
            </a>

            <a href="{{ route('cart.index') }}" class="cart-link">
                CART

                <span class="cart-count">
                    {{ collect(session('cart', []))->sum('quantity') }}
                </span>
            </a>

        </nav>

    </header>

    <main class="container">

        @if(session('success'))
            <div class="message">
                ✓ {{ session('success') }}
            </div>
        @endif

        @if(session('error'))
            <div class="error-message">
                ⚠ {{ session('error') }}
            </div>
        @endif

        @yield('content')

    </main>

    <footer>

        <p>© {{ date('Y') }} Accessories Store. All Rights Reserved.</p>

        <p>Style Starts With The Details.</p>

    </footer>

</body>
</html>
