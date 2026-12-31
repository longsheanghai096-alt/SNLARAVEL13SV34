<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>LIST PRODUCTS INFORMATION</title>
    {{-- LINK STYLESHEETS DATATABLE --}}
    <link rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/twitter-bootstrap/5.3.8/css/bootstrap.min.css" />
    <link rel="stylesheet" href="https://cdn.datatables.net/3.1.6/css/dataTables.bootstrap5.min.css" />
    <link rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-icons/1.13.2/font/bootstrap-icons.css">
</head>

<body>
    <div class="container">
        <h2 class="text-primary mt-4">
            <i class="bi bi-cart3 text-success h1"></i>
            LIST PRODUCTS INFORMATION
        </h2>
        <a class="btn btn-primary" href="{{ route('product.store') }}">
            <i class="bi bi-plus-circle"></i> CREATE</a>

        <table id="example" class="table table-striped">
            <thead>
                <tr>
                    <th>PRODUCTID</th>
                    <th>PRODUCTNAME</th>
                    <th>PRICE($)</th>
                    <th>QUANTITY</th>
                    <th>AMOUNT($)</th>
                    <th>DESCRIPTION</th>
                    <th>CATEGORYNAME</th>
                    <th>ACTIONS</th>
                </tr>
            </thead>
            <tbody>
                @foreach ( $product as $listproduct )
                <tr>
                    <td>{{ $listproduct->productid }}</td>
                    <td>{{ $listproduct->productname }}</td>
                    <td>${{ number_format($listproduct->price, 2) }}</td>
                    <td>{{ $listproduct->quantity }} Unit</td>
                    <td>${{ number_format($listproduct->amount, 2) }}</td>
                    <td>{{ $listproduct->description ?? 'N/A' }}</td>
                    <td>{{ $listproduct->categoryname ?? 'N/A' }}</td>  
                    <td>
                        <a href="{{ route('product.edit', $listproduct->productid) }}" class="btn btn-primary">
                            <i class="bi bi-pencil"></i> Edit
                        </a>
                        <a href="{{ route('product.delete', $listproduct->productid) }}" class="btn btn-danger">
                            <i class="bi bi-trash"></i> Delete
                        </a>
                    </td>
                </tr>
                @endforeach
            </tbody>
            <tfoot>
                <tr>
                    <th>PRODUCTID</th>
                    <th>PRODUCTNAME</th>
                    <th>PRICE($)</th>
                    <th>QUANTITY</th>
                    <th>AMOUNT($)</th>
                    <th>DESCRIPTION</th>
                    <th>CATEGORYNAME</th>
                    <th>ACTIONS</th>
                </tr>
            </tfoot>
        </table>
    </div>
</body>

{{-- LINK JAVASCRIPT DATATABLE --}}
<script src="https://cdnjs.cloudflare.com/ajax/libs/twitter-bootstrap/5.3.8/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.datatables.net/3.1.6/js/dataTables.min.js"></script>
<script src="https://cdn.datatables.net/3.1.6/js/dataTables.bootstrap5.min.js"></script>
</tr>
</tfoot>
</table>
</div>
</body>

{{-- LINK JAVASCRIPT DATATABLE --}}
<script src="https://cdnjs.cloudflare.com/ajax/libs/twitter-bootstrap/5.3.8/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.datatables.net/3.1.6/js/dataTables.min.js"></script>
<script src="https://cdn.datatables.net/3.1.6/js/dataTables.bootstrap5.min.js"></script>
<script>
    new DataTable('#example');
</script>

</html>