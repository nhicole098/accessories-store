
@extends('layouts.app')

@section('content')

<style>
    .create-header {
        margin-bottom: 25px;
    }

    .create-label {
        color: #9b866b;
        font-size: 12px;
        font-weight: bold;
        letter-spacing: 3px;
        margin-bottom: 10px;
    }

    .create-title {
        font-family: Georgia, serif;
        font-size: 32px;
        color: #25221e;
        margin-bottom: 8px;
    }

    .create-subtitle {
        color: #888;
        font-size: 14px;
    }

    .create-card {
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
        background: #fff;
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

    .form-help {
        color: #999;
        font-size: 12px;
        margin-top: 8px;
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
        .create-card {
            padding: 20px;
        }

        .create-title {
            font-size: 27px;
        }
    }
</style>


<div class="create-header">
    <p class="create-label">PRODUCT MANAGEMENT</p>

    <h1 class="create-title">Add New Product</h1>

    <p class="create-subtitle">
        Add a new item to your accessories collection.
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


<form action="{{ route('products.store') }}"
      method="POST"
      enctype="multipart/form-data"
      class="create-card">

    @csrf

    <div class="form-group">
        <label>Product Name</label>

        <input type="text"
               name="name"
               value="{{ old('name') }}"
               placeholder="Enter product name"
               required>
    </div>


    <div class="form-group">
        <label>Category</label>

        <select name="category_id" required>
            <option value="">Select Category</option>

            @foreach($categories as $category)
                <option value="{{ $category->id }}"
                    {{ old('category_id') == $category->id ? 'selected' : '' }}>
                    {{ $category->name }}
                </option>
            @endforeach
        </select>
    </div>


    <div class="form-group">
        <label>Description</label>

        <textarea name="description"
                  rows="5"
                  placeholder="Enter product description">{{ old('description') }}</textarea>
    </div>


    <div class="form-group">
        <label>Price (₱)</label>

        <input type="number"
               name="price"
               value="{{ old('price') }}"
               step="0.01"
               min="0"
               placeholder="Enter product price"
               required>
    </div>


    <div class="form-group">
        <label>Stock Quantity</label>

        <input type="number"
               name="stock"
               value="{{ old('stock', 0) }}"
               min="0"
               placeholder="Enter stock quantity"
               required>
    </div>


    <div class="form-group">
        <label>Product Image</label>

        <input type="file"
               name="image"
               accept="image/jpeg,image/png,image/jpg,image/webp"
               required>

        <p class="form-help">
            Accepted formats: JPG, JPEG, PNG, WEBP. Maximum size: 2MB.
        </p>
    </div>


    <div class="form-actions">

        <button type="submit" class="btn">
            Save Product
        </button>

        <a href="{{ route('products.index') }}"
           class="btn cancel-button">
            Cancel
        </a>

    </div>

</form>

@endsection
