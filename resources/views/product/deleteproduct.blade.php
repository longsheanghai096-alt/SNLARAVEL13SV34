<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Delete Product</title>
    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-icons/1.13.1/font/bootstrap-icons.css">
</head>

<body class="bg-body-tertiary min-vh-100">

    <!-- DELETE PRODUCT MODAL -->
    <div class="modal fade" id="deleteModal" tabindex="-1" aria-labelledby="deleteModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0 rounded-4 shadow-lg overflow-hidden">

                <!-- HEADER -->
                <div class="modal-header bg-danger text-white border-0 px-4 py-3">
                    <h5 class="modal-title fw-semibold" id="deleteModalLabel">
                        <i class="bi bi-trash3-fill me-2"></i>
                        Delete Product
                    </h5>
                    <a href="{{ route('product.list') }}" class="btn-close btn-close-white" aria-label="Close"></a>
                </div>

                <!-- BODY -->
                <div class="modal-body text-center p-4">

                    <!-- WARNING ICON -->
                    <div class="d-inline-flex p-4 mb-3 rounded-circle bg-danger-subtle text-danger border border-4 border-danger-subtle shadow-sm fs-1">
                        <i class="bi bi-trash3-fill"></i>
                    </div>

                    <!-- TITLE -->
                    <h3 class="fw-bold mb-2">Are you sure?</h3>

                    <!-- DESCRIPTION -->
                    <p class="text-secondary mb-4">
                        You are about to permanently delete this product.
                        Please confirm that you want to continue.
                    </p>

                    <!-- PRODUCT CARD -->
                    <div class="bg-warning-subtle border border-warning-subtle rounded-4 p-3 text-start mb-4">
                        <div class="d-flex align-items-center">
                            <!-- PRODUCT ICON -->
                            <div class="d-flex p-3 me-3 rounded-circle bg-warning text-white">
                                <i class="bi bi-box-seam fs-4"></i>
                            </div>
                            <!-- PRODUCT INFO -->
                            <div>
                                <div class="small fw-semibold text-uppercase text-warning-emphasis">
                                    Product Name
                                </div>
                                <div class="fs-5 fw-bold text-body-emphasis">
                                    {{ $product->productname }}
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- WARNING -->
                    <span class="badge rounded-pill text-bg-danger-subtle text-danger-emphasis bg-danger-subtle fw-semibold px-3 py-2">
                        <i class="bi bi-exclamation-triangle-fill me-1"></i>
                        This action cannot be undone.
                    </span>
                </div>

                <!-- FOOTER -->
                <div class="modal-footer justify-content-center gap-2 px-4 pb-4">
                    <!-- CANCEL -->
                    <a href="{{ route('product.list') }}" class="btn btn-outline-secondary rounded-3 px-4">
                        <i class="bi bi-x-circle me-1"></i>
                        Cancel
                    </a>

                    <!-- DELETE FORM -->
                    <form action="{{ route('product.destroy', $product->productid) }}" method="POST" class="d-inline">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger rounded-3 px-4 shadow-sm">
                            <i class="bi bi-trash3-fill me-1"></i>
                            Yes, Delete
                        </button>
                    </form>
                </div>

            </div>
        </div>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    <!-- Automatically Open Modal -->
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            new bootstrap.Modal(document.getElementById('deleteModal')).show();
        });
    </script>
</body>

</html>