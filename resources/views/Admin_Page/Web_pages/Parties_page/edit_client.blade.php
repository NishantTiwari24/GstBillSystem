@extends('Admin_page.Layout.master')
@section('Title', 'Admin - Edit Client')
@section('content')
    <!-- Content -->
    <div id="content">
        <div class="container-fluid">
            <div class="row">
                <div class="col-12">
                    <h1 class="mb-4">EDIT CLIENT</h1>

                    <form action="{{ route('admin.parties.update', $party->id) }}" method="POST">
                        @csrf
                        @method('PUT')

                        <!-- Basic Info Section -->
                        <div class="form-container mb-4">
                            <h2 class="section-title">BASIC INFO</h2>

                            <div class="row mb-3">
                                <div class="col-md-4">
                                    <label for="party_type" class="form-label">Type</label>
                                    <div class="input-group">
                                        <select name="party_type" id="party_type"
                                            class="form-select @error('party_type') is-invalid @enderror">
                                            <option value="" disabled>Select Type</option>
                                            <option value="client" {{ old('party_type', $party->party_type) == 'client' ? 'selected' : '' }}>Client</option>
                                            <option value="vendor" {{ old('party_type', $party->party_type) == 'vendor' ? 'selected' : '' }}>Vendor</option>
                                            <option value="supplier" {{ old('party_type', $party->party_type) == 'supplier' ? 'selected' : '' }}>Supplier</option>
                                        </select>
                                        @error('party_type')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>

                                <div class="col-md-4">
                                    <label for="full_name" class="form-label">Full Name</label>
                                    <div class="input-group">
                                        <input type="text" name="full_name" id="full_name"
                                            class="form-control @error('full_name') is-invalid @enderror"
                                            value="{{ old('full_name', $party->Full_name) }}"
                                            placeholder="Enter client's full name">
                                        @error('full_name')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>

                                <div class="col-md-4">
                                    <label for="phone_no" class="form-label">Phone/Mobile Number</label>
                                    <div class="input-group">
                                        <input type="text" name="phone_no" id="hone_no"
                                            class="form-control @error('phone_no') is-invalid @enderror"
                                            value="{{ old('phone_no', $party->Phone_no) }}"
                                            placeholder="Enter phone/mobile number">
                                        @error('phone_no')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                            </div>
                            <div class="row mb-3">
                                <div class="col-md-4">
                                    <label for="address" class="form-label">Address</label>
                                    <div class="input-group">
                                        <input name="address" id="address"
                                            class="form-control @error('address') is-invalid @enderror"
                                            value="{{ old('address', $party->Address) }}" placeholder="Enter Address">
                                        @error('address')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <label for="email" class="form-label">Email Address</label>
                                    <div class="input-group">
                                        <input type="email" name="email" id="email"
                                            class="form-control @error('email') is-invalid @enderror"
                                            value="{{ old('email', $party->email) }}" placeholder="Enter Email Address">
                                        @error('email')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Bank Details Section -->
                        <div class="form-container">
                            <h2 class="section-title">BANK DETAILS</h2>

                            <div class="row mb-3">
                                <div class="col-md-4">
                                    <label for="account_holder_name" class="form-label">Account Holder Name</label>
                                    <div class="input-group">
                                        <input type="text" name="account_holder_name" id="account_holder_name"
                                            class="form-control @error('account_holder_name') is-invalid @enderror"
                                            value="{{ old('account_holder_name', $party->account_holder_name) }}"
                                            placeholder="Enter Account Holder name">
                                        @error('account_holder_name')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>

                                <div class="col-md-4">
                                    <label for="account_number" class="form-label">Account Number</label>
                                    <div class="input-group">
                                        <input type="text" name="account_number" id="account_number"
                                            class="form-control @error('account_number') is-invalid @enderror"
                                            value="{{ old('account_number', $party->account_number) }}"
                                            placeholder="Enter Account Number">
                                        @error('account_number')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>

                                <div class="col-md-4">
                                    <label for="bank_name" class="form-label">Bank Name</label>
                                    <div class="input-group">
                                        <input type="text" name="bank_name" id="bank_name"
                                            class="form-control @error('bank_name') is-invalid @enderror"
                                            value="{{ old('bank_name', $party->bank_name) }}" placeholder="Enter Bank Name">
                                        @error('bank_name')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                            </div>

                            <div class="row mb-3">
                                <div class="col-md-4">
                                    <label for="ifsc_code" class="form-label">IFSC Code</label>
                                    <div class="input-group">
                                        <input type="text" name="ifsc_code" id="ifsc_code"
                                            class="form-control @error('ifsc_code') is-invalid @enderror"
                                            value="{{ old('ifsc_code', $party->ifsc_code) }}" placeholder="Enter IFSC Code">
                                        @error('ifsc_code')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>

                                <div class="col-md-4">
                                    <label for="branch_address" class="form-label">Branch Address</label>
                                    <div class="input-group">
                                        <input type="text" name="branch_address" id="branch_address"
                                            class="form-control @error('branch_address') is-invalid @enderror"
                                            value="{{ old('branch_address', $party->branch_address) }}"
                                            placeholder="Enter Full Branch Address">
                                        @error('branch_address')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                            </div>

                            <div class="row mt-4">
                                <div class="col-12 text-end">
                                    <a href="{{ route('admin.parties.index') }}" class="btn btn-secondary me-2">Cancel</a>
                                    <button type="submit" class="btn btn-primary">Update Client</button>
                                </div>
                            </div>
                        </div>
                    </form>

                </div>
            </div>
        </div>
    </div>
@endsection