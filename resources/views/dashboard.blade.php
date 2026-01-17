@extends('layouts.app')

@section('content')
<div class="container-fluid mt-4">

    <!-- Welcome -->
    <div class="mb-4">
        <h3 class="fw-bold">Welcome 👋</h3>
        <p class="text-muted mb-0">{{ $user->email }}</p>
    </div>

    <div class="row g-4">

        <!-- TOTAL SELLERS -->
        <div class="col-xl-3 col-md-6">
            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-body d-flex align-items-center justify-content-between">
                    <div>
                        <p class="text-muted small mb-1">Total Sellers</p>
                        <h2 class="fw-bold mb-0">{{ $totalSellers }}</h2>
                    </div>
                    <div class="icon-box bg-primary-subtle text-primary">
                        <i class="bi bi-people-fill fs-3"></i>
                    </div>
                </div>
            </div>
        </div>

        <!-- TOTAL PRODUCTS -->
        <div class="col-xl-3 col-md-6">
            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-body d-flex align-items-center justify-content-between">
                    <div>
                        <p class="text-muted small mb-1">Total Products</p>
                        <h2 class="fw-bold mb-0">{{ $totalProducts }}</h2>
                    </div>
                    <div class="icon-box bg-success-subtle text-success">
                        <i class="bi bi-box-seam fs-3"></i>
                    </div>
                </div>
            </div>
        </div>

        <!-- TODAY SELLERS -->
        <div class="col-xl-3 col-md-6">
            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-body d-flex align-items-center justify-content-between">
                    <div>
                        <p class="text-muted small mb-1">Today Sellers</p>
                        <h2 class="fw-bold mb-0">{{ $todaySellers }}</h2>
                    </div>
                    <div class="icon-box bg-warning-subtle text-warning">
                        <i class="bi bi-person-plus-fill fs-3"></i>
                    </div>
                </div>
            </div>
        </div>

        <!-- TODAY PRODUCTS -->
        <div class="col-xl-3 col-md-6">
            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-body d-flex align-items-center justify-content-between">
                    <div>
                        <p class="text-muted small mb-1">Today Products</p>
                        <h2 class="fw-bold mb-0">{{ $todayProducts }}</h2>
                    </div>
                    <div class="icon-box bg-info-subtle text-info">
                        <i class="bi bi-plus-square-fill fs-3"></i>
                    </div>
                </div>
            </div>
        </div>

    </div>

</div>

<style>
.icon-box {
    width: 55px;
    height: 55px;
    border-radius: 14px;
    display: flex;
    align-items: center;
    justify-content: center;
}
</style>
@endsection
