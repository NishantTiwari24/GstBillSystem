@extends('Admin_page.Layout.master')
@section('Title', 'Admin - User Management')
@section('content')
<!-- Content -->
<div id="content">
    <div class="container-fluid">
        <div class="row">
            <div class="col-12">
                <h1 class="mb-4">MANAGE CLIENTS</h1>
                
                <!-- Manage Clients Section -->
                <div class="form-container">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h2 class="section-title mb-0">MANAGE CLIENTS</h2>
                        <a href="{{ route('admin.parties.create') }}" class="btn btn-primary">
                            <i class="bi bi-plus-circle me-1"></i> New Parties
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
                                    <th>Client Type</th>
                                    <th>Client Info</th>
                                    <th>Bank Details</th>
                                    <th>Created At</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($parties as $party)
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td>{{ $party->party_type }}</td>
                                    <td>
                                        <div>Full name: {{ $party->Full_name }}</div>
                                        <div>Address: {{ $party->Address }}</div>
                                        <div>Phone: {{ $party->Phone_no }}</div>
                                        <div>Email: {{ $party->email }}</div>
                                    </td>
                                    <td>
                                        <div>Account Holder: {{ $party->account_holder_name }}</div>
                                        <div>Bank Name: {{ $party->bank_name }}</div>
                                        <div>Acc no: {{ $party->account_number }}</div>
                                        <div>IFSC Code: {{ $party->ifsc_code }}</div>
                                        <div>Branch Address: {{ $party->branch_address }}</div>
                                    </td>
                                    <td>{{ $party->created_at }}</td>
                                    <td>
                                        <div class="btn-group">
                                            <!-- Edit Button -->
                                            <a href="{{ route('admin.parties.edit', $party->id) }}" 
                                            class="btn btn-sm btn-outline-primary d-flex align-items-center justify-content-center"
                                            style="width: 32px; height: 32px;">
                                                <i class="bi bi-pencil"></i>
                                            </a>

                                            <!-- Delete Button -->
                                            <form action="{{ route('admin.parties.delete', $party->id) }}" 
                                                method="POST" 
                                                class="d-inline"
                                                onsubmit="return confirm('Are you sure you want to delete this party?');">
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
                            Showing {{ $parties->firstItem() }} to {{ $parties->lastItem() }} of {{ $parties->total() }} entries
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>
</div>
@endsection