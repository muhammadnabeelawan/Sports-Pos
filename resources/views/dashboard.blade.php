@extends('layouts.admin')

@section('title', 'Dashboard')

@section('content')
<div class="container-fluid">
    <div class="row">
        <!-- Stats Cards -->
        <div class="col-md-3 mb-4">
            <div class="stat-card">
                <div class="stat-icon bg-primary-soft">
                    <i class="fas fa-shopping-bag"></i>
                </div>
                <div class="text-muted small fw-bold">TOTAL SALES</div>
                <div class="fs-3 fw-bold mt-1">$24,560</div>
                <div class="text-success small mt-2">
                    <i class="fas fa-arrow-up"></i> 12% increase
                </div>
            </div>
        </div>
        <div class="col-md-3 mb-4">
            <div class="stat-card">
                <div class="stat-icon bg-success-soft">
                    <i class="fas fa-box"></i>
                </div>
                <div class="text-muted small fw-bold">TOTAL PRODUCTS</div>
                <div class="fs-3 fw-bold mt-1">1,240</div>
                <div class="text-muted small mt-2">
                    Across 15 categories
                </div>
            </div>
        </div>
        <div class="col-md-3 mb-4">
            <div class="stat-card">
                <div class="stat-icon bg-warning-soft">
                    <i class="fas fa-users"></i>
                </div>
                <div class="text-muted small fw-bold">CUSTOMERS</div>
                <div class="fs-3 fw-bold mt-1">850</div>
                <div class="text-success small mt-2">
                    <i class="fas fa-user-plus"></i> 48 new today
                </div>
            </div>
        </div>
        <div class="col-md-3 mb-4">
            <div class="stat-card">
                <div class="stat-icon bg-danger-soft">
                    <i class="fas fa-exclamation-triangle"></i>
                </div>
                <div class="text-muted small fw-bold">LOW STOCK</div>
                <div class="fs-3 fw-bold mt-1">12 Items</div>
                <div class="text-danger small mt-2">
                    Action required
                </div>
            </div>
        </div>
    </div>

    <!-- Recent Orders Table -->
    <div class="row mt-4">
        <div class="col-md-8">
            <div class="table-glass">
                <div class="d-flex justify-content-between align-items-center p-4 border-bottom">
                    <h5 class="mb-0 fw-bold">Recent Orders</h5>
                    <a href="#" class="btn btn-primary btn-sm">View All</a>
                </div>
                <div class="table-responsive">
                    <table class="table mb-0">
                        <thead>
                            <tr>
                                <th>Order ID</th>
                                <th>Customer</th>
                                <th>Amount</th>
                                <th>Status</th>
                                <th>Date</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td class="fw-bold text-accent">#ORD-9021</td>
                                <td>John Doe</td>
                                <td>$120.00</td>
                                <td><span class="badge bg-success-soft text-success px-3">Completed</span></td>
                                <td class="text-muted small">29 Jan, 2026</td>
                            </tr>
                            <tr>
                                <td class="fw-bold text-accent">#ORD-9022</td>
                                <td>Sarah Smith</td>
                                <td>$450.00</td>
                                <td><span class="badge bg-warning-soft text-warning px-3">Pending</span></td>
                                <td class="text-muted small">29 Jan, 2026</td>
                            </tr>
                            <tr>
                                <td class="fw-bold text-accent">#ORD-9023</td>
                                <td>Mike Wilson</td>
                                <td>$85.50</td>
                                <td><span class="badge bg-danger-soft text-danger px-3">Cancelled</span></td>
                                <td class="text-muted small">28 Jan, 2026</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="table-glass p-4 h-100">
                <h5 class="fw-bold mb-4">Shop Performance</h5>
                <div class="mb-4">
                    <div class="d-flex justify-content-between mb-1">
                        <span class="text-muted small">Sales Target</span>
                        <span class="fw-bold small">75%</span>
                    </div>
                    <div class="progress" style="height: 8px; border-radius: 10px;">
                        <div class="progress-bar bg-primary" style="width: 75%"></div>
                    </div>
                </div>
                <div class="mb-4">
                    <div class="d-flex justify-content-between mb-1">
                        <span class="text-muted small">Stock Usage</span>
                        <span class="fw-bold small">40%</span>
                    </div>
                    <div class="progress" style="height: 8px; border-radius: 10px;">
                        <div class="progress-bar bg-success" style="width: 40%"></div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
