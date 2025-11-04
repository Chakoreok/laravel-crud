<!DOCTYPE html>
<html>

<head>
    <title>View Product - Product Inventory System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background: #f8f9fa;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        .container {
            margin-top: 70px;
            width: 60%;
        }

        .card {
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
            border-radius: 10px;
        }

        h2 {
            color: #0d6efd;
            text-align: center;
            margin-bottom: 20px;
        }

        .info {
            font-size: 1.1rem;
            line-height: 2rem;
        }
    </style>
</head>

<body>

    <div class="container">
        <div class="card p-4">
            <h2>📦 Product Details</h2>

            <div class="info">
                <strong>ID:</strong> {{ $product->id }} <br>
                <strong>Name:</strong> {{ $product->name }} <br>
                <strong>Description:</strong> {{ $product->description }} <br>
                <strong>Price:</strong> ₱{{ $product->price }} <br>
                <strong>Quantity:</strong> {{ $product->quantity }} <br>
                <strong>Created At:</strong> {{ $product->created_at->format('M d, Y h:i A') }} <br>
                <strong>Updated At:</strong> {{ $product->updated_at->format('M d, Y h:i A') }}
            </div>

            <div class="text-center mt-4">
                <a href="{{ route('products.index') }}" class="btn btn-secondary">Back</a>
            </div>
        </div>
    </div>

</body>

</html>