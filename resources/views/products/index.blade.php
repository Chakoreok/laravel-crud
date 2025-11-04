<!DOCTYPE html>
<html>

<head>
    <title>Product Inventory System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background: #f8f9fa;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        .container {
            margin-top: 50px;
            text-align: center;
        }

        .card {
            margin: auto;
            width: 80%;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            border-radius: 10px;
        }

        table {
            margin: 0 auto;
            width: 90%;
            text-align: center;
        }

        th {
            background-color: #0d6efd;
            color: white;
        }

        .btn {
            border-radius: 5px;
        }

        h2 {
            color: #0d6efd;
            font-weight: bold;
        }
    </style>
</head>

<body>

    <div class="container">
        <div class="card p-4">
            <h2 class="mb-3">🛍️ Product Inventory System</h2>
            <p class="text-muted">Manage, update, and monitor your products easily.</p>

            <div class="mb-3 text-end" style="width:90%; margin:auto;">
                <a href="{{ route('products.create') }}" class="btn btn-success">➕ Add New Product</a>
            </div>

            @if ($message = Session::get('success'))
                <div class="alert alert-success w-75 mx-auto">{{ $message }}</div>
            @endif

            <table class="table table-bordered table-striped">
                <thead>
                    <tr>
                        <th width="5%">ID</th>
                        <th width="20%">Name</th>
                        <th width="30%">Description</th>
                        <th width="15%">Price (₱)</th>
                        <th width="10%">Quantity</th>
                        <th width="20%">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($products as $product)
                        <tr>
                            <td>{{ $product->id }}</td>
                            <td>{{ $product->name }}</td>
                            <td>{{ $product->description }}</td>
                            <td>{{ $product->price }}</td>
                            <td>{{ $product->quantity }}</td>
                            <td>
                                <a href="{{ route('products.edit', $product->id) }}" class="btn btn-primary btn-sm">✏️
                                    Edit</a>
                                <form action="{{ route('products.destroy', $product->id) }}" method="POST"
                                    style="display:inline;">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm"
                                        onclick="return confirm('Delete this product?')">🗑️ Delete</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-muted">No products found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

</body>

</html>