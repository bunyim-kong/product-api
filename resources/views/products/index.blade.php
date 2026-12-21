<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Skincare Products</title>
    @vite(['resources/css/products.css', 'resources/js/app.js'])
</head>

<body>

    <section class="products">
        <div class="product-header">
            <h1>Skincare Products</h1>

            <button class="add-product-btn"
                    onclick="document.getElementById('createModal').showModal()">
                + Add Product
            </button>
        </div>

        <div class="product-list">

            @foreach ($products as $product)

            <div class="product-card">

                <img src="{{ asset($product->image) }}"
                    alt="{{ $product->name }}">

                <div class="product-info">
                    <h3>{{ $product->name }}</h3>
                    <span>{{ $product->catgory }}</span>
                    <p>{{ $product->des }}</p>
                </div>

                <p class="price">${{ $product->price }}</p>

                <button>Add to Cart</button>

            </div>

            @endforeach

        </div>

        <div class="pagination-wrapper">
            {{ $products->links('pagination::simple-default') }}
        </div>
    </section>

    @include('products.create')
    @include('products.notification')

</body>

</html>