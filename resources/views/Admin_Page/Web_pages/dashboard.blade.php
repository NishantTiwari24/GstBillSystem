@extends('Admin_page.Layout.master')
@section('Title', 'Dashboard - Admin Panel')

@section('content')
  <!-- Content -->
    <div id="content">
        <div class="container-fluid">
            <div class="row">
                <div class="col-12">
                    <div class="card welcome-card">
                        <div class="card-body p-4">
                            <h2 class="card-title">Welcome to Your Dashboard</h2>
                            <hr>
                            <p class="card-text lead">This is a simple admin dashboard with sidebar navigation and header.</p>
                            <p class="card-text">Select an option from the sidebar to manage different sections of your application.</p>
                            <div class="mt-4">
                                <h4>Quick Stats</h4>
                                <div class="row mt-3">
                                    <div class="col-md-3">
                                        <div class="card bg-primary text-white text-center p-3">
                                            <h5>Users</h5>
                                            <h3>256</h3>
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="card bg-success text-white text-center p-3">
                                            <h5>Products</h5>
                                            <h3>1,024</h3>
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="card bg-info text-white text-center p-3">
                                            <h5>Orders</h5>
                                            <h3>589</h3>
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="card bg-warning text-white text-center p-3">
                                            <h5>Customers</h5>
                                            <h3>742</h3>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection