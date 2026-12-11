
@extends('layouts.app')

@section('content')

<style>
    .edit-header {
        margin-bottom: 25px;
    }

    .edit-label {
        color: #9b866b;
        font-size: 12px;
        font-weight: bold;
        letter-spacing: 3px;
        margin-bottom: 10px;
    }

    .edit-title {
        font-family: Georgia, serif;
        font-size: 32px;
        color: #25221e;
        margin-bottom: 8px;
    }

    .edit-subtitle {
        color: #888;
        font-size: 14px;
    }

    .edit-card {
        background: white;
        padding: 35px;
        max-width: 750px;
        border: 1px solid #e7e2da;
        border-radius: 8px;
    }

    .form-group {
        margin-bottom: 20px;
    }

    .form-group label {
        display: block;
        font-size: 14px;
        font-weight: 600;
        color: #38332d;
        margin-bottom: 9px;
    }

    .form-group input,
    .form-group select,
    .form-group textarea {
        width: 100%;
        padding: 12px 14px;
        border: 1px solid #ded8ce;
        border-radius: 4px;
        background: white;
        font-family: Arial, sans-serif;
        font-size: 14px;
        color: #333;
        box-sizing: border-box;
    }

    .form-group input:focus,
    .form-group select:focus,
    .form-group textarea:focus {
        outline: none;
        border-color: #9b7653;
    }

    .form-group textarea {
        resize: vertical;
        line-height: 1.6;
    }

    .current-image {
        background: #f8f6f2;
        border: 1px solid #e7e2da;
        border-radius: 6px;
        padding: 15px;
        display: inline-block;
        margin-top: 5px;
    }

    .current-image img {
        width: 200px;
        height: 200px;
        object-fit: contain;
        display: block;
    }

    .form-help {
        color: #999;
        font-size: 12px;
        margin-top: 8px;
        line-height: 1.6;
    }

    .error-box {
        background: #fff0ee;
        color: #a33b32;
        border: 1px solid #edc7c2;
        padding: 15px 20px;
        border-radius: 5px;
        margin-bottom: 20px;
        font-size: 14px;
    }

    .error-box ul {
        margin: 8px 0 0 20px;
    }

    .form-actions {
        display: flex;
        gap: 10px;
        flex-wrap: wrap;
        margin-top: 30px;
    }

    .cancel-button {
        background: #e9e1d5;
        color: #25221e;
    }

    .cancel-button:hover {
        background: #d8cbbb;
    }

    @media (max-width: 600px) {
        .edit-card {
            padding: 20px;
        }

        .edit-title {
            font-size: 27px;
        }

        .current-image img {
            width: 160px;
            height: 160px;
        }
    }
</style>


<div class="edit-header">
    <p class="edit-label">PRODUCT MANAGEMENT</p>

    <h1 class="edit-title">Edit Product</h1>

    <p class="edit-subtitle">
        Update the details of your selected product.
    </p>
</div>


@if($errors->any())
    <div class="error-box">
        <strong>Please fix the following errors:</strong>

        <ul>
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif


<form action="{{ route('products.update', $product->id) }}"
      method="POST"
      enctype="multipart/form-data"
      class="edit-card">

    @csrf
    @method('PUT')


    <div class="form-group">
        <label>Product Name</label>

        <input type="text"
               name="name"
               value="{{ old('name', $product->name) }}"
               required>
    </div>


    <div class="form-group">
        <label>Category</label>

        <select name="category_id" required>
            @foreach($categories as $category)
                <option value="{{ $category->id }}"
                    {{ old('category_id', $product->category_id) == $category->id ? 'selected' : '' }}>
                    {{ $category->name }}
                </option>
            @endforeach
        </select>
    </div>


    <div class="form-group">
        <label>Description</label>

        <textarea name="description"
                  rows="5">{{ old('description', $product->description) }}</textarea>
    </div>


    <div class="form-group">
        <label>Price (₱)</label>

        <input type="number"
               name="price"
               value="{{ old('price', $product->price) }}"
               step="0.01"
               min="0"
               required>
    </div>


    <div class="form-group">
        <label>Stock Quantity</label>

        <input type="number"
               name="stock"
               value="{{ old('stock', $product->stock) }}"
               min="0"
               required>
    </div>


    <div class="form-group">
        <label>Current Product Image</label>

        <div class="current-image">
            <img src="{{ asset('storage/' . $product->image) }}"
                 alt="{{ $product->name }}">
        </div>
    </div>


    <div class="form-group">
        <label>Replace Product Image (Optional)</label>

        <input type="file"
               name="image"
               accept="image/jpeg,image/png,image/jpg,image/webp">

        <p class="form-help">
            Leave this blank if you want to keep the current image.
            Accepted formats: JPG, JPEG, PNG, WEBP. Maximum size: 2MB.
        </p>
    </div>


    <div class="form-actions">

        <button type="submit" class="btn">
            Update Product
        </button>

        <a href="{{ route('products.index') }}"
           class="btn cancel-button">
            Cancel
        </a>

    </div>

</form>

@endsection
