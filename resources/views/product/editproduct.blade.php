<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>EDIT PRODUCT INFORMATION</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css" rel="stylesheet">
</head>

<body class="bg-body-tertiary min-vh-100 d-flex align-items-center">
    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-12 col-md-10 col-lg-7 col-xl-6">
                <div class="card border-0 shadow-lg rounded-4 overflow-hidden">

                    <!-- HEADER -->
                    <div class="card-header bg-primary text-white border-0 px-4 py-3">
                        <h5 class="mb-0 fw-semibold text-uppercase">
                            <i class="bi bi-pencil-square me-2"></i>
                            Edit Product Information
                        </h5>
                    </div>

                    <div class="card-body p-4 p-md-5">

                        @if ($errors->any())
                            <div class="alert alert-danger border-0 rounded-3 shadow-sm">
                                <ul class="mb-0 small">
                                    @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif

                        <form method="POST" action="{{ route('product.update', $product->productid) }}">
                            @csrf
                            @method('PUT')

                            <div class="mb-3">
                                <label for="productname" class="form-label small fw-semibold text-uppercase text-secondary mb-1">
                                    Product Name
                                </label>
                                <div class="input-group">
                                    <span class="input-group-text bg-primary-subtle border-0">
                                        <i class="bi bi-cart4 text-primary"></i>
                                    </span>
                                    <input type="text"
                                           class="form-control bg-body-tertiary border-0 @error('productname') is-invalid @enderror"
                                           id="productname"
                                           name="productname"
                                           value="{{ old('productname', $product->productname) }}"
                                           required>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-sm-6 mb-3">
                                    <label for="price" class="form-label small fw-semibold text-uppercase text-secondary mb-1">
                                        Price
                                    </label>
                                    <div class="input-group">
                                        <span class="input-group-text bg-success-subtle border-0">
                                            <i class="bi bi-currency-dollar text-success"></i>
                                        </span>
                                        <input type="number"
                                               step="0.01"
                                               min="0"
                                               class="form-control bg-body-tertiary border-0 @error('price') is-invalid @enderror"
                                               id="price"
                                               name="price"
                                               value="{{ old('price', $product->price) }}"
                                               required>
                                    </div>
                                </div>

                                <div class="col-sm-6 mb-3">
                                    <label for="quantity" class="form-label small fw-semibold text-uppercase text-secondary mb-1">
                                        Quantity
                                    </label>
                                    <div class="input-group">
                                        <span class="input-group-text bg-danger-subtle border-0">
                                            <i class="bi bi-basket text-danger"></i>
                                        </span>
                                        <input type="number"
                                               min="0"
                                               class="form-control bg-body-tertiary border-0 @error('quantity') is-invalid @enderror"
                                               id="quantity"
                                               name="quantity"
                                               value="{{ old('quantity', $product->quantity) }}"
                                               required>
                                    </div>
                                </div>
                            </div>

                            <div class="mb-3">
                                <label for="description" class="form-label small fw-semibold text-uppercase text-secondary mb-1">
                                    Description
                                </label>
                                <textarea class="form-control bg-body-tertiary border-0 @error('description') is-invalid @enderror"
                                          id="description"
                                          name="description"
                                          rows="3">{{ old('description', $product->description) }}</textarea>
                            </div>

                            <div class="mb-4">
                                <label for="catid" class="form-label small fw-semibold text-uppercase text-secondary mb-1">
                                    Category Name
                                </label>
                                <div class="input-group">
                                    <span class="input-group-text bg-primary-subtle border-0">
                                        <i class="bi bi-bag-check text-primary"></i>
                                    </span>
                                    <select class="form-select bg-body-tertiary border-0 @error('catid') is-invalid @enderror"
                                            id="catid"
                                            name="catid"
                                            required>
                                        <option value="">--- Select Categoryname ---</option>
                                        @foreach ($category as $item)
                                            <option value="{{ $item->categoryid }}"
                                                @selected(old('catid', $product->catid) == $item->categoryid)>
                                                {{ $item->categoryname }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>

                            <hr class="text-secondary-emphasis opacity-25 mb-4">

                            <div class="d-flex gap-2">
                                <button type="submit" class="btn btn-primary rounded-3 shadow-sm flex-grow-1 py-2">
                                    <i class="bi bi-save me-1"></i> Update
                                </button>
                                <a href="{{ route('product.list') }}" class="btn btn-outline-secondary rounded-3 flex-grow-1 py-2">
                                    <i class="bi bi-arrow-left-circle me-1"></i> Cancel
                                </a>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>