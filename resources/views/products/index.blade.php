@extends('layouts.app')

@section('content')

<div class="container mt-4">

    <!-- Page Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3 class="fw-bold text-dark">All Products</h3>

        @if(session('role') === 'seller')
            <button class="btn btn-success shadow-sm px-4"
                    data-bs-toggle="modal"
                    data-bs-target="#addProductModal">
                <i class="bi bi-plus-lg me-1"></i> Add Product
            </button>
        @endif
    </div>

    {{-- Display Success/Error Messages --}}
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="bi bi-check-circle me-2"></i>
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <i class="bi bi-exclamation-triangle me-2"></i>
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <!-- Table Card -->
    <div class="card shadow-sm border-0 rounded-4">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr class="text-uppercase small text-muted">
                            <th>#</th>
                            <th>Product Name</th>
                            <th>Description</th>
                            <th>Brands</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($products as $product)
                            <tr>
                                {{-- Correct serial number calculation --}}
                                <td>{{ $loop->iteration + ($products->currentPage()-1) * $products->perPage() }}</td>
                                <td>{{ $product->name }}</td>
                                <td>{{ Str::limit($product->description, 80) }}</td>
                                
                                <td>
                                    @foreach($product->brands as $brand)
                                        <div class="border rounded-3 p-2 mb-2 shadow-sm small d-flex align-items-center gap-2">
                                            <img src="{{ asset($brand['image']) }}"
                                                 width="50" height="50"
                                                 class="rounded"
                                                 alt="{{ $brand['brand_name'] }}">
                                            
                                            <div>
                                                <div class="fw-semibold">{{ $brand['brand_name'] }}</div>
                                                <div class="text-muted">{{ $brand['detail'] }}</div>
                                                <div class="fw-bold text-success">₹{{ number_format($brand['price'], 2) }}</div>
                                            </div>
                                        </div>
                                    @endforeach
                                </td>
                                
                                <td>
                                    <a href="{{ route('products.pdf', $product->id) }}"
                                       target="_blank"
                                       class="btn btn-outline-danger btn-sm">
                                        <i class="bi bi-file-earmark-pdf"></i>
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center py-4 text-muted">
                                    No Products Found
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            
            {{-- Pagination Section --}}
            @if($products->hasPages())
                <div class="row mt-3 align-items-center px-3">
                   <div class="col-md-6 text-muted">
            @if($products->total() > 0)
                Showing {{ $products->firstItem() }} to {{ $products->lastItem() }}
                of {{ $products->total() }} results
            @endif
        </div>
                    
                    <div class="col-md-6 d-flex justify-content-end">
                        {{ $products->links('pagination::bootstrap-5') }}
                    </div>
                </div>
            @endif
        </div>
    </div>
</div>

{{-- ADD PRODUCT MODAL --}}
<div class="modal fade" id="addProductModal" tabindex="-1">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <form method="POST"
              action="{{ route('products.store') }}"
              enctype="multipart/form-data">
            @csrf

            <div class="modal-content rounded-4 shadow-lg">
                <div class="modal-header bg-success text-white rounded-top-4">
                    <h5 class="modal-title fw-bold">
                        <i class="bi bi-box-seam me-2"></i> Add Product
                    </h5>
                    <button type="button"
                            class="btn-close btn-close-white"
                            data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body py-4">

                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Product Name</label>
                            <input type="text"
                                   name="name"
                                   class="form-control rounded-3"
                                   required>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Description</label>
                            <textarea name="description"
                                      class="form-control rounded-3"
                                      rows="2"
                                      required></textarea>
                        </div>
                    </div>

                    <hr class="my-4">

                    <h6 class="fw-bold mb-3">Brand Details</h6>

                    <div class="row g-3">
                        <div class="col-md-3">
                            <input type="text"
                                   name="brands[0][brand_name]"
                                   class="form-control rounded-3"
                                   placeholder="Brand Name"
                                   required>
                        </div>

                        <div class="col-md-3">
                            <input type="text"
                                   name="brands[0][detail]"
                                   class="form-control rounded-3"
                                   placeholder="Detail"
                                   required>
                        </div>

                        <div class="col-md-2">
                            <input type="number"
                                   name="brands[0][price]"
                                   class="form-control rounded-3"
                                   placeholder="Price"
                                   required>
                        </div>

                        <div class="col-md-4">
                            <input type="file"
                                   name="brands[0][image]"
                                   class="form-control rounded-3"
                                   required>
                        </div>
                    </div>

                </div>

                <div class="modal-footer border-0 pt-0">
                    <button class="btn btn-success shadow-sm rounded-3">
                        <i class="bi bi-check-circle me-1"></i> Save
                    </button>
                    <button type="button"
                            class="btn btn-secondary shadow-sm rounded-3"
                            data-bs-dismiss="modal">
                        Cancel
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>
@endsection
