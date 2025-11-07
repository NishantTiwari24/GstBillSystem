@extends('Admin_page.Layout.master')
@section('Title', 'Admin - Create New Bill')
@section('content')
<div id="content">
    <div class="container-fluid">
        <div class="row">
            <div class="col-12">
                <h1 class="mb-4">CREATE GST BILL</h1>
                    <form method="POST" action="{{ route('admin.billing.store') }}">
                        @csrf
                        <!-- Invoice Basic Info Section -->
                        <div class="form-container mb-4">
                            <h2 class="section-title">INVOICE BASIC INFO</h2>
                            
                            <div class="row mb-3">
                                <div class="col-md-4">
                                    <label for="party_id" class="form-label">Existing Party List</label>
                                    <div class="input-group">
                                        <select name="party_id" id="party_id" class="form-select @error('party_id') is-invalid @enderror">
                                            <option value="" selected disabled>Select a client</option>
                                            @foreach($clients as $client)
                                                <option value="{{ $client->id }}" 
                                                    {{ old('party_id') == $client->id ? 'selected' : '' }}>
                                                    {{ $client->Full_name }}
                                                </option>
                                            @endforeach
                                        </select>
                                        <input type="hidden" name="party_name" id="party_name">
                                        @error('party_id')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>

                                <div class="col-md-4">
                                    <label for="invoice_date" class="form-label">Invoice Date</label>
                                    <div class="input-group">
                                        <input type="date" name="invoice_date" id="invoice_date" class="form-control @error('invoice_date') is-invalid @enderror" value="{{ old('invoice_date') }}">
                                        @error('invoice_date')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <label for="invoice_number" class="form-label">Invoice Number</label>
                                    <div class="input-group">
                                        <input type="text" name="invoice_number" id="invoice_number" class="form-control @error('invoice_number') is-invalid @enderror" value="{{ old('invoice_number') }}" placeholder="Enter Invoice Number">
                                        @error('invoice_number')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Item Details Section -->
                        <div class="form-container mb-4">
                            <h2 class="section-title">ITEM DETAILS</h2>
                            
                            <div class="table-responsive">
                                <table class="table table-bordered">
                                    <thead>
                                        <tr>
                                            <th width="70%">DESCRIPTIONS</th>
                                            <th width="30%">TOTAL AMOUNT</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr>
                                            <td>
                                                <div class="input-group">
                                                    <input name="item_description" class="form-control @error('item_description') is-invalid @enderror" rows="3" placeholder="Enter item description">{{ old('description') }}</input>
                                                    @error('item_description')
                                                    <div class="invalid-feedback">{{ $message }}</div>
                                                    @enderror
                                                </div>
                                            </td>
                                            <td>
                                                <div class="input-group">
                                                    <span class="input-group-text">₹</span>
                                                    <input type="number" id="total_amount" name="total_amount" class="form-control @error('total_amount') is-invalid @enderror" value="{{ old('total_amount') }}" placeholder="0.00">
                                                    @error('total_amount')
                                                    <div class="invalid-feedback">{{ $message }}</div>
                                                    @enderror
                                                </div>
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                        
                        <!-- GST Calculation and Declaration Section -->
                        <div class="form-container mb-4">
                                <div class="row">
                                    <!-- GST Calculation (70%) -->
                                    <div class="col-md-8">
                                        <div class="card">
                                            <div class="card-body">
                                                <h2 class="section-title">Tax Calculation</h2>
                                                
                                                <!-- Your CGST, SGST, IGST Inputs -->
                                                <div class="row mb-2">
                                                    <div class="col-md-6">
                                                        <label for="cgst_rate" class="form-label">CGST (%)</label>
                                                        <div class="input-group">
                                                            <input type="number" name="cgst_rate" id="cgst_rate"
                                                                class="form-control @error('cgst_rate') is-invalid @enderror"
                                                                value="{{ old('cgst_rate', 0) }}" step="0.01">
                                                        </div>
                                                    </div>
                                                    <div class="col-md-6">
                                                        <label for="cgst_amount" class="form-label">CGST Amount</label>
                                                        <div class="input-group">
                                                            <span class="input-group-text">₹</span>
                                                            <input type="text" name="cgst_amount" id="cgst_amount"
                                                                class="form-control" value="{{ old('cgst_amount', 0) }}" readonly>
                                                        </div>
                                                    </div>
                                                </div>

                                                <!-- SGST -->
                                                <div class="row mb-2">
                                                    <div class="col-md-6">
                                                        <label for="sgst_rate" class="form-label">SGST (%)</label>
                                                        <div class="input-group">
                                                            <input type="number" name="sgst_rate" id="sgst_rate"
                                                                class="form-control @error('sgst_rate') is-invalid @enderror"
                                                                value="{{ old('sgst_rate', 0) }}" step="0.01">
                                                        </div>
                                                    </div>
                                                    <div class="col-md-6">
                                                        <label for="sgst_amount" class="form-label">SGST Amount</label>
                                                        <div class="input-group">
                                                            <span class="input-group-text">₹</span>
                                                            <input type="text" name="sgst_amount" id="sgst_amount"
                                                                class="form-control" value="{{ old('sgst_amount', 0) }}" readonly>
                                                        </div>
                                                    </div>
                                                </div>

                                                <!-- IGST -->
                                                <div class="row mb-2">
                                                    <div class="col-md-6">
                                                        <label for="igst_rate" class="form-label">IGST (%)</label>
                                                        <div class="input-group">
                                                            <input type="number" name="igst_rate" id="igst_rate"
                                                                class="form-control @error('igst_rate') is-invalid @enderror"
                                                                value="{{ old('igst_rate', 0) }}" step="0.01">
                                                        </div>
                                                    </div>
                                                    <div class="col-md-6">
                                                        <label for="igst_amount" class="form-label">IGST Amount</label>
                                                        <div class="input-group">
                                                            <span class="input-group-text">₹</span>
                                                            <input type="text" name="igst_amount" id="igst_amount"
                                                                class="form-control" value="{{ old('igst_amount', 0) }}" readonly>
                                                        </div>
                                                    </div>
                                                </div>

                                                <hr>

                                                <!-- Totals -->
                                                <div class="row mb-2">
                                                    <div class="col-md-6">
                                                        <label class="form-label fw-bold">Total Amount</label>
                                                    </div>
                                                    <div class="col-md-6">
                                                        <div class="input-group">
                                                            <span class="input-group-text">₹</span>
                                                            <input type="text" name="final_total_amount" id="final_total_amount"
                                                                class="form-control fw-bold" value="0" readonly>
                                                        </div>
                                                    </div>
                                                </div>
                                                
                                                <div class="row mb-2">
                                                    <div class="col-md-6">
                                                        <label class="form-label fw-bold">Tax</label>
                                                    </div>
                                                    <div class="col-md-6">
                                                        <div class="input-group">
                                                            <span class="input-group-text">₹</span>
                                                            <input type="text" name="tax_amount" id="tax_amount"
                                                                class="form-control fw-bold" value="0" readonly>
                                                        </div>
                                                    </div>
                                                </div>

                                                <div class="row mb-2">
                                                    <div class="col-md-6">
                                                        <label class="form-label fw-bold">Net Amount</label>
                                                    </div>
                                                    <div class="col-md-6">
                                                        <div class="input-group">
                                                            <span class="input-group-text">₹</span>
                                                            <input type="text" name="net_amount" id="net_amount"
                                                                class="form-control fw-bold" value="0" readonly>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Declaration (30%) -->
                                    <div class="col-md-4">
                                        <div class="card h-100">
                                            <div class="card-body">
                                                <h2 class="section-title">Declaration</h2>
                                                <div class="input-group">
                                                    <textarea name="declaration"
                                                        class="form-control @error('declaration') is-invalid @enderror"
                                                        rows="16" placeholder="Enter declaration text">{{ old('declaration') }}</textarea>
                                                    @error('declaration')
                                                    <div class="invalid-feedback">{{ $message }}</div>
                                                    @enderror
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                        </div>

                        <!-- Submit Button -->
                        <div class="text-end">
                            <a href="{{ route('admin.billing.index') }}" class="btn btn-secondary me-2">Cancel</a>
                            <button type="submit" class="btn btn-primary">SUBMIT</button>
                        </div>
                    </form>
            </div>
        </div>
    </div>
</div>
<script src="{{ asset('web/assests/JS/Calculation.js') }}"></script>
@endsection