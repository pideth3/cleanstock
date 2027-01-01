
@extends('layouts.app')

@section('title', 'Dashboard')
@section('page-title', 'Dashboard')

@push('styles')
<style>
    .dashboard-page {
        color: #17233c;
    }

    .dashboard-heading {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 26px;
    }

    .dashboard-heading h1 {
        font-size: 27px;
        font-weight: 700;
        margin-bottom: 7px;
    }

    .dashboard-heading p {
        color: #8993a4;
        font-size: 13px;
        margin: 0;
    }

    .dashboard-eyebrow {
        color: #7188b8;
        font-size: 10px;
        font-weight: 700;
        letter-spacing: 2px;
        margin-bottom: 8px;
    }

    .dashboard-date {
        background: white;
        border: 1px solid #e9edf4;
        border-radius: 8px;
        padding: 11px 15px;
        font-size: 12px;
        color: #64748b;
    }

    .dashboard-card {
        background: white;
        border: 1px solid #e9edf4;
        border-radius: 11px;
        padding: 21px;
        height: 100%;
        transition: .2s;
    }

    .dashboard-card:hover {
        transform: translateY(-3px);
        box-shadow: 0 7px 22px rgba(25,45,80,.06);
    }

    .dashboard-card-top {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 20px;
    }

    .dashboard-icon {
        width: 44px;
        height: 44px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 10px;
        font-size: 20px;
    }

    .dashboard-blue {
        background: #e9efff;
        color: #3868e9;
    }

    .dashboard-green {
        background: #e2f7ef;
        color: #159c75;
    }

    .dashboard-purple {
        background: #f2eaff;
        color: #9060d7;
    }

    .dashboard-orange {
        background: #fff0df;
        color: #e58b35;
    }

    .dashboard-card h2 {
        font-size: 28px;
        font-weight: 700;
        margin-bottom: 5px;
    }

    .dashboard-card p {
        color: #8993a4;
        font-size: 12px;
        margin: 0;
    }

    .dashboard-card small {
        color: #8792a3;
        font-size: 11px;
    }

    .dashboard-panel {
        background: white;
        border: 1px solid #e9edf4;
        border-radius: 11px;
        padding: 22px;
        height: 100%;
    }

    .dashboard-panel-title {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 23px;
    }

    .dashboard-panel-title h5 {
        font-size: 16px;
        font-weight: 700;
        margin: 0;
    }

    .dashboard-panel-title a {
        font-size: 12px;
        color: #3868e9;
        text-decoration: none;
    }

    .dashboard-overview-row {
        margin-bottom: 23px;
    }

    .dashboard-overview-info {
        display: flex;
        justify-content: space-between;
        font-size: 12px;
        margin-bottom: 9px;
    }

    .dashboard-overview-info span {
        color: #788397;
    }

    .dashboard-page .progress {
        height: 8px;
        background: #edf0f5;
        border-radius: 20px;
    }

    .dashboard-page .progress-bar {
        border-radius: 20px;
    }

    .dashboard-summary {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 14px;
        background: #f8faff;
        border: 1px solid #edf1fa;
        border-radius: 9px;
        margin-bottom: 12px;
    }

    .dashboard-summary span {
        font-size: 12px;
        color: #778397;
    }

    .dashboard-summary strong {
        display: block;
        font-size: 18px;
        margin-top: 3px;
    }

    .dashboard-table {
        font-size: 12px;
        vertical-align: middle;
        margin-bottom: 0;
    }

    .dashboard-table thead th {
        background: #f8fafc;
        color: #8290a4;
        font-size: 10px;
        text-transform: uppercase;
        letter-spacing: .5px;
        font-weight: 700;
        padding: 14px 12px;
        border-bottom: 1px solid #edf0f5;
        white-space: nowrap;
    }

    .dashboard-table tbody td {
        padding: 15px 12px;
        border-bottom: 1px solid #f0f2f6;
        color: #596579;
    }

    .dashboard-product-name {
        color: #26364e;
        font-weight: 600;
    }

    .dashboard-sku {
        color: #c04d86;
        font-size: 11px;
    }

    .dashboard-status {
        padding: 5px 9px;
        border-radius: 5px;
        font-size: 10px;
        font-weight: 600;
        white-space: nowrap;
    }

    .dashboard-status-in {
        background: #e0f4eb;
        color: #26946c;
    }

    .dashboard-status-out {
        background: #ffebeb;
        color: #d95b5b;
    }

    .dashboard-status-low {
        background: #fff0dc;
        color: #d68129;
    }

    .dashboard-empty {
        text-align: center;
        padding: 30px !important;
        color: #9aa4b4 !important;
    }

    .dashboard-note {
        background: #f3f6ff;
        border-radius: 8px;
        padding: 14px;
        color: #64748b;
        font-size: 12px;
    }

    @media(max-width: 576px) {
        .dashboard-heading h1 {
            font-size: 23px;
        }

        .dashboard-date {
            display: none;
        }
    }
</style>
@endpush

@section('content')

<div class="dashboard-page">

    <!-- Heading -->
    <div class="dashboard-heading">
        <div>
            <div class="dashboard-eyebrow">
                WAREHOUSE OVERVIEW
            </div>

            <h1>Dashboard</h1>

            <p>
                Welcome back! Here's an overview of your warehouse inventory.
            </p>
        </div>

        <div class="dashboard-date">
            <i class="bi bi-calendar3 me-2"></i>
            {{ now()->format('d M Y') }}
        </div>
    </div>

    <!-- Statistics -->
    <div class="row g-3 mb-4">

        <div class="col-xl-3 col-md-6">
            <div class="dashboard-card">
                <div class="dashboard-card-top">
                    <div class="dashboard-icon dashboard-blue">
                        <i class="bi bi-box-seam"></i>
                    </div>
                    <small>Inventory</small>
                </div>

                <h2>{{ number_format($productsCount) }}</h2>
                <p>Total Products</p>
            </div>
        </div>

        <div class="col-xl-3 col-md-6">
            <div class="dashboard-card">
                <div class="dashboard-card-top">
                    <div class="dashboard-icon dashboard-green">
                        <i class="bi bi-boxes"></i>
                    </div>
                    <small>Stock quantity</small>
                </div>

                <h2>{{ number_format($units) }}</h2>
                <p>Total Units in Stock</p>
            </div>
        </div>

        <div class="col-xl-3 col-md-6">
            <div class="dashboard-card">
                <div class="dashboard-card-top">
                    <div class="dashboard-icon dashboard-purple">
                        <i class="bi bi-truck"></i>
                    </div>
                    <small>Partners</small>
                </div>

                <h2>{{ number_format($suppliersCount) }}</h2>
                <p>Total Suppliers</p>
            </div>
        </div>

        <div class="col-xl-3 col-md-6">
            <div class="dashboard-card">
                <div class="dashboard-card-top">
                    <div class="dashboard-icon dashboard-orange">
                        <i class="bi bi-exclamation-triangle"></i>
                    </div>
                    <small>Attention</small>
                </div>

                <h2>{{ number_format($lowStockCount) }}</h2>
                <p>Low Stock Products</p>
            </div>
        </div>

    </div>

    <!-- Inventory Overview -->
    <div class="row g-3 mb-4">

        <div class="col-lg-7">
            <div class="dashboard-panel">

                <div class="dashboard-panel-title">
                    <h5>Inventory Overview</h5>

                    <a href="{{ route('products.index') }}">
                        View products
                        <i class="bi bi-arrow-right"></i>
                    </a>
                </div>

                <div class="dashboard-overview-row">
                    <div class="dashboard-overview-info">
                        <strong>Total Products</strong>
                        <span>{{ number_format($productsCount) }} products</span>
                    </div>

                    <div class="progress">
                        <div class="progress-bar bg-primary"
                             style="width:100%">
                        </div>
                    </div>
                </div>

                <div class="dashboard-overview-row">
                    <div class="dashboard-overview-info">
                        <strong>Available Stock</strong>
                        <span>{{ number_format($units) }} units</span>
                    </div>

                    <div class="progress">
                        <div class="progress-bar bg-success"
                             style="width:75%">
                        </div>
                    </div>
                </div>

                <div class="dashboard-overview-row">
                    <div class="dashboard-overview-info">
                        <strong>Low Stock Products</strong>
                        <span>{{ number_format($lowStockCount) }} products</span>
                    </div>

                    <div class="progress">
                        <div class="progress-bar bg-warning"
                             style="width:{{ $productsCount > 0 ? min(100, ($lowStockCount / $productsCount) * 100) : 0 }}%">
                        </div>
                    </div>
                </div>

                <div class="dashboard-note mt-4">
                    <i class="bi bi-info-circle-fill text-primary me-2"></i>
                    Monitor your inventory regularly to maintain sufficient stock levels.
                </div>

            </div>
        </div>

        <!-- Warehouse Summary -->
        <div class="col-lg-5">
            <div class="dashboard-panel">

                <div class="dashboard-panel-title">
                    <h5>Warehouse Summary</h5>
                </div>

                <div class="dashboard-summary">
                    <div>
                        <span>Total Products</span>
                        <strong>{{ number_format($productsCount) }}</strong>
                    </div>
                    <i class="bi bi-box-seam fs-4 text-primary"></i>
                </div>

                <div class="dashboard-summary">
                    <div>
                        <span>Total Suppliers</span>
                        <strong>{{ number_format($suppliersCount) }}</strong>
                    </div>
                    <i class="bi bi-truck fs-4 text-success"></i>
                </div>

                <div class="dashboard-summary">
                    <div>
                        <span>Low Stock Alerts</span>
                        <strong>{{ number_format($lowStockCount) }}</strong>
                    </div>
                    <i class="bi bi-exclamation-circle fs-4 text-warning"></i>
                </div>

                <a href="{{ route('reports.index') }}"
                   class="btn btn-primary w-100 mt-2">
                    <i class="bi bi-bar-chart-line me-2"></i>
                    View Reports
                </a>

            </div>
        </div>

    </div>

    <!-- Low Stock Products -->
    <div class="dashboard-panel mb-4">

        <div class="dashboard-panel-title">
            <h5>
                <i class="bi bi-exclamation-circle text-warning me-2"></i>
                Low Stock Products
            </h5>

            <a href="{{ route('products.index') }}">
                View all
                <i class="bi bi-arrow-right"></i>
            </a>
        </div>

        <div class="table-responsive">
            <table class="table dashboard-table">

                <thead>
                    <tr>
                        <th>PRODUCT</th>
                        <th>SKU</th>
                        <th>CURRENT STOCK</th>
                        <th>REORDER LEVEL</th>
                        <th>STATUS</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($lowStockProducts as $product)
                        <tr>
                            <td>
                                <span class="dashboard-product-name">
                                    {{ $product->name }}
                                </span>
                            </td>

                            <td>
                                <span class="dashboard-sku">
                                    {{ $product->sku ?? 'N/A' }}
                                </span>
                            </td>

                            <td>
                                <strong>{{ $product->quantity }}</strong>
                                {{ $product->unit ?? '' }}
                            </td>

                            <td>{{ $product->reorder_level }}</td>

                            <td>
                                <span class="dashboard-status dashboard-status-low">
                                    Low Stock
                                </span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="dashboard-empty">
                                <i class="bi bi-check-circle text-success fs-4"></i>
                                <div class="mt-2">
                                    All products have sufficient stock.
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>

            </table>
        </div>
    </div>

    <!-- Recent Stock Movements -->
    <div class="dashboard-panel">

        <div class="dashboard-panel-title">
            <h5>Recent Stock Movements</h5>

            <a href="{{ route('stock.index') }}">
                View all
                <i class="bi bi-arrow-right"></i>
            </a>
        </div>

        <div class="table-responsive">
            <table class="table dashboard-table">

                <thead>
                    <tr>
                        <th>PRODUCT</th>
                        <th>MOVEMENT TYPE</th>
                        <th>QUANTITY</th>
                        <th>DATE</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($recentMovements as $movement)
                        <tr>
                            <td>
                                <span class="dashboard-product-name">
                                    {{ $movement->product->name ?? 'Unknown Product' }}
                                </span>
                            </td>

                            <td>
                                @if($movement->type === 'in')
                                    <span class="dashboard-status dashboard-status-in">
                                        Stock In
                                    </span>
                                @elseif($movement->type === 'out')
                                    <span class="dashboard-status dashboard-status-out">
                                        Stock Out
                                    </span>
                                @else
                                    <span class="dashboard-status dashboard-status-low">
                                        {{ ucfirst($movement->type) }}
                                    </span>
                                @endif
                            </td>

                            <td>
                                <strong>{{ $movement->quantity }}</strong>
                            </td>

                            <td>
                                {{ $movement->created_at?->format('d M Y') }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="dashboard-empty">
                                No recent stock movements available.
                            </td>
                        </tr>
                    @endforelse
                </tbody>

            </table>
        </div>

    </div>

</div>

@endsection
