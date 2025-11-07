@extends('Admin_page.Layout.master')
@section('Title', 'Invoice')
@section('content')
<!-- Content -->
<div id="content">
    <div class="container-fluid">
        <div class="row">
            <div class="col-12">
                <!-- Invoice Header (Static) -->
                <div class="text-center mb-4">
                    <h1 class="mb-1">ABC Company</h1>
                    <p class="mb-1">Pokhara Nepal</p>
                    <p class="mb-1">Email: abc@gmail.com | Web: www.abc.com | Mob: +919601230111</p>
                    <p class="mb-3">PAN NO: TEST02984 &nbsp;&nbsp;&nbsp; GSTIN NO: TEST92995CODE3</p>
                    <hr class="my-3">
                    <h2 class="mb-2">GST INVOICE</h2>
                </div>

                <!-- Client and Invoice Details -->
                <div class="row mb-4">
                    <div class="col-md-9">
                        <h5>Details of the Client</h5>
                        <p class="mb-1"><strong>Name :</strong> {{ $bill->party->Full_name }}</p>
                        <p class="mb-1"><strong>Address :</strong> {{ $bill->party->Address ?? '' }}</p>
                        <p class="mb-1"><strong>Phone :</strong> {{ $bill->party->Phone_no ?? '' }}</p>
                        <p class="mb-1"><strong>Email :</strong> {{ $bill->party->email ?? '' }}</p>
                    </div>
                    <div class="col-md-3">
                        <h5>Invoice Details</h5>
                        <p class="mb-1"><strong>Invoice No :</strong> {{ $bill->invoice_number }}</p>
                        <p class="mb-1"><strong>Invoice Date :</strong> {{ $bill->invoice_date }}</p>
                    </div>
                </div>

                <hr class="my-4">

                <!-- Item Details -->
                <div class="row mb-4">
                    <div class="col-8">
                        <h5>SR NO. DESCRIPTION</h5>
                        <div class="border p-3">
                            <p class="mb-0 ms-3">{{ $bill->item_description ?? 'Item Description' }}</p>
                        </div>
                    </div>
                    <div class="col-4">
                        <h5>AMOUNT</h5>
                        <div class="border p-3 text-end">
                            <p class="mb-0">${{ $bill->total_amount }}</p>
                        </div>
                    </div>
                </div>

                <!-- Tax Details -->
                <div class="row mb-4">
                    <div class="col-8">
                        <div class="border p-3">
                            <p class="mb-1"><strong>CGST ({{ $bill->cgst_rate }}%)</strong></p>
                            <p class="mb-1"><strong>SGST ({{ $bill->sgst_rate }}%)</strong></p>
                            <p class="mb-1"><strong>IGST ({{ $bill->igst_rate }}%)</strong></p>
                            <p class="mb-0"><strong>Total Tax</strong></p>
                        </div>
                    </div>
                    <div class="col-4">
                        <div class="border p-3 text-end">
                            <p class="mb-1">${{$bill->cgst_amount }}</p>
                            <p class="mb-1">${{ $bill->sgst_amount}}</p>
                            <p class="mb-1">${{ $bill->sgst_amount }}</p>
                            <p class="mb-0"><strong>${{ $bill->tax_amount}}</strong></p>
                        </div>
                    </div>
                </div>

                <!-- Total Amount -->
                <div class="row mb-4">
                    <div class="col-8">
                        <div class="border p-3 bg-light">
                            <h5 class="mb-0">TOTAL AMOUNT</h5>
                        </div>
                    </div>
                    <div class="col-4">
                        <div class="border p-3 bg-light text-end">
                            <h5 class="mb-0">${{ $bill->net_amount}}</h5>
                        </div>
                    </div>
                </div>

                <!-- Bank Details (Static) -->
                <div class="mb-4">
                    <h5>Bank Details</h5>
                    <div class="border p-3">
                        <p class="mb-1"><strong>Bank Name:</strong> ABC Bank</p>
                        <p class="mb-1"><strong>Account Number:</strong> 1234567890</p>
                        <p class="mb-1"><strong>IFSC Code:</strong> ABCB0000123</p>
                        <p class="mb-0"><strong>Branch:</strong> Bikaner Main Branch</p>
                    </div>
                </div>

                <!-- Terms and Conditions (Static) -->
                <div class="mb-4">
                    <h5>Terms and Conditions</h5>
                    <div class="border p-3">
                        <p class="mb-1">1. Payment due within 30 days of invoice date.</p>
                        <p class="mb-1">2. Late payment interest @ 1.5% per month.</p>
                        <p class="mb-0">3. Goods once sold will not be taken back.</p>
                    </div>
                </div>

                <!-- Signature (Static) -->
                <div class="text-end">
                    <p class="mb-1">For ABC Company</p>
                    <p class="mb-0">Authorized Signatory</p>
                </div>

                <!-- Print Button -->
                <div class="text-center mt-4">
                    <button class="btn btn-primary" onclick="window.print()">
                        <i class="bi bi-printer me-2"></i>Print Invoice
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection