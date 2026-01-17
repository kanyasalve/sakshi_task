<!DOCTYPE html>
<html>
<head>
    <title>Product Details - {{ $product->name }}</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 13px;
            color: #333;
        }

        .container {
            width: 100%;
            padding: 20px;
        }

        .header {
            text-align: center;
            border-bottom: 2px solid #444;
            padding-bottom: 10px;
            margin-bottom: 20px;
        }

        .header h2 {
            margin: 0;
            font-size: 22px;
        }

        .section {
            margin-bottom: 20px;
        }

        .label {
            font-weight: bold;
            width: 150px;
            display: inline-block;
        }

        .product-box {
            border: 1px solid #ddd;
            padding: 15px;
            border-radius: 5px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }

        table th, table td {
            border: 1px solid #ccc;
            padding: 8px;
            text-align: left;
            vertical-align: middle;
        }

        table th {
            background: #f5f5f5;
            font-weight: bold;
        }

        img {
            border: 1px solid #ccc;
            padding: 3px;
            border-radius: 4px;
        }

        .price {
            font-weight: bold;
            color: #1a7f37;
        }

        .footer {
            margin-top: 30px;
            font-size: 11px;
            text-align: center;
            color: #777;
        }

        @media print {
            button {
                display: none;
            }
        }
    </style>

    <script>
        window.onload = function () {
            window.print();
        };
    </script>
</head>
<body>

<div class="container">

    <!-- Header -->
    <div class="header">
        <h2>Product Details</h2>
        <small>Generated on {{ date('d M Y') }}</small>
    </div>

    <!-- Product Info -->
    <div class="section product-box">
        <div><span class="label">Product Name:</span> {{ $product->name }}</div>
        <div><span class="label">Description:</span> {{ $product->description }}</div>
    </div>

    <!-- Brands -->
    <div class="section">
        <h3>Brand Variants</h3>

        <table>
            <thead>
                <tr>
                    <th width="10%">Image</th>
                    <th width="20%">Brand Name</th>
                    <th width="45%">Details</th>
                    <th width="15%">Price (₹)</th>
                </tr>
            </thead>
            <tbody>
                @forelse($product->brands as $brand)
                    <tr>
                        <td>
                            <img src="{{ asset($brand['image']) }}" width="60">
                        </td>
                        <td>{{ $brand['brand_name'] }}</td>
                        <td>{{ $brand['detail'] }}</td>
                        <td class="price">₹{{ $brand['price'] }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" style="text-align:center;">No Brands Available</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <!-- Footer -->
    <div class="footer">
        This is a system generated document.
    </div>

</div>

</body>
</html>
