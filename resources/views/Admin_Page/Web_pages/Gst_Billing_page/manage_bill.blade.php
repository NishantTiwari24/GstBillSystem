@extends('Admin_page.Layout.master')
@section('Title', 'Admin - Manage Bill')
@section('content')
<!-- Content -->
<div id="content">
    <div class="container-fluid">
        <div class="row">
            <div class="col-12">
                <h1 class="mb-4">MANAGE GST Bills</h1>
                
                <!-- Manage Clients Section -->
                <div class="form-container">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h2 class="section-title mb-0">MANAGE GST Bill</h2>
                        <a href="{{ route('admin.billing.create') }}" class="btn btn-primary">
                            <i class="bi bi-plus-circle me-1"></i> New Bill
                        </a>
                    </div>
                    
                    <form method="GET" id="perPageForm">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <div class="d-flex align-items-center">
                                <span class="me-2">Show</span>
                                <input type="number" name="per_page" class="form-control form-control-sm" style="width: 80px;"
                                    value="{{ $perPage }}" min="1" onchange="document.getElementById('perPageForm').submit()">
                                <span class="ms-2">entries</span>
                            </div>
                        </div>
                    </form>
                    
                    <div class="table-responsive">
                        <table class="table table-striped table-bordered">
                            <thead>
                                <tr>
                                    <th>S.No.</th>
                                    <th>Invoice No.</th>
                                    <th>Client Info</th>
                                    <th>Billing Info</th>
                                    <th>Invoice Date</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($billings as $bill)
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td>#{{ $bill->invoice_number }}</td>
                                    <td>
                                        <div>Full name: {{ $bill->party ? $bill->party->Full_name : '-' }}</div>
                                        <div>Phone: {{ $bill->party ? $bill->party->Phone_no: '-' }}</div>
                                    </td>
                                    <td>
                                        <div>Total Amount: {{ $bill->final_total_amount }}</div>
                                        <div>Tax Amount: {{ $bill->tax_amount }}</div>
                                        <div>Net Amount: {{ $bill->net_amount }}</div>
                                    </td>
                                    <td>{{ $bill->created_at }}</td>
                                    <td>
                                        <div class="btn-group">
                                            {{-- Print --}}
                                            <a href="{{ route('admin.billing.invoice', $bill->id) }}" 
                                            class="btn btn-sm btn-outline-primary d-flex align-items-center justify-content-center"
                                            style="width: 32px; height: 32px;">
                                                <i class="bi bi-printer"></i>
                                            </a>

                                            {{-- Delete --}}
                                            <form action="{{ route('admin.billing.delete', $bill->id) }}" 
                                                method="POST" 
                                                class="d-inline"
                                                onsubmit="return confirm('Are you sure you want to delete this GST Bills?');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" 
                                                        class="btn btn-sm btn-outline-danger d-flex align-items-center justify-content-center"
                                                        style="width: 32px; height: 32px;">
                                                    <i class="bi bi-trash"></i>
                                                </button>
                                            </form>
                                        </div>

                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    
                    <div class="d-flex justify-content-between align-items-center mt-3">
                        <div>
                            Showing {{ $billings->firstItem() }} to {{ $billings->lastItem() }} of {{ $billings->total() }} entries
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection