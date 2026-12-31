<title>Create Product Information</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css" rel="stylesheet">

<body class="bg-white">

    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-12 col-md-10 col-lg-8">
                <div class="card border-0 shadow-lg rounded-3">
                    <div class="card-body p-5">

                        <h2 class="text-center fw-bold text-success text-uppercase mb-4">Create Product Information</h2>

                        <form method="post" action="{{ route('product.store') }}">
                            @csrf

                            <div class="mb-3">
                                <label for="productname" class="form-label mb-1">ProductName: </label>

                                <div class="input-group">
                                    <span class="input-group-text bg-light"><i
                                            class="bi bi-cart4 text-primary"></i></span>
                                    <input type="text" class="form-control" id="productname" name="productname"
                                        placeholder="Enter your productname">
                                </div>
                            </div>

                            <div class="mb-3">
                                <label for="price" class="form-label mb-1">Price:</label>

                                <div class="input-group">
                                    <span class="input-group-text bg-light"><i
                                            class="bi bi-currency-dollar text-success"></i></span>
                                    <input type="number" step="0.01" class="form-control" id="price" name="price"
                                        placeholder="Enter your price">
                                </div>
                            </div>

                            <div class="mb-3">
                                <label for="quantity" class="form-label mb-1">Quantity:</label>

                                <div class="input-group">
                                    <span class="input-group-text bg-light"><i
                                            class="bi bi-basket text-danger"></i></span>
                                    <input type="number" class="form-control" id="quantity" name="quantity"
                                        placeholder="Enter your quantity">
                                </div>
                            </div>

                            <div class="mb-3">
                                <label for="description" class="form-label mb-1">Description:</label>

                                <textarea class="form-control" id="description" name="description" rows="2"
                                    placeholder="Enter your description"></textarea>
                            </div>

                            <div class="mb-3">
                                <label for="catid" class="form-label mb-1">CategoryName:</label>

                                <div class="input-group">
                                    <span class="input-group-text bg-light"><i
                                            class="bi bi-bag-check text-primary"></i></span>
                                    <select class="form-select" id="catid" name="catid">
                                        <option value="" selected>--- Select Categoryname ---</option>
                                        @foreach($categories as $category)
                                                                            <option value="{{ $category->categoryid }}">
                                                                                {{ old('categoryid') ==
                                            $category->categoryid ? 'selected' : '' }}
                                                                                {{ $category->categoryname }}
                                                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>

                            <div class="d-flex gap-2">
                                <button type="submit" class="btn btn-success flex-grow-1"
                                    style="flex-basis:0;flex-grow:2 !important;">
                                    <i class="bi bi-plus-circle me-1"></i> Submit
                                </button>
                                <button type="reset" class="btn btn-danger" style="flex-basis:0;flex-grow:2;">
                                    <i class="bi bi-x-circle me-1"></i> Clear
                                </button>
                                <a href="{{ route('product.list') }}" class="btn btn-info text-dark" style="flex-basis:0;flex-grow:1;">
                                    <i class="bi bi-arrow-right-circle me-1"></i> GO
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