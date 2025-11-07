<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('Title')</title>
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
    <style>
        :root {
            --sidebar-width: 250px;
            --header-height: 60px;
            --sidebar-bg: #343a40;
            --sidebar-color: #fff;
            --sidebar-active-bg: #0d6efd;
            --header-bg: #f8f9fa;
        }
        
        body {
            margin: 0;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            overflow-x: hidden;
            background-color: #f8f9fa;
        }
        
        /* Sidebar Styles */
        #sidebar {
            position: fixed;
            width: var(--sidebar-width);
            height: 100vh;
            background-color: var(--sidebar-bg);
            color: var(--sidebar-color);
            z-index: 1000;
            left: 0;
            top: 0;
            display: flex;
            flex-direction: column;
        }
        
        #sidebar .sidebar-header {
            padding: 20px;
            background-color: #2c3136;
            height: var(--header-height);
            display: flex;
            align-items: center;
        }
        
        #sidebar ul.components {
            padding: 20px 0;
            margin: 0;
            list-style: none;
            flex-grow: 1;
        }
        
        #sidebar ul li a {
            padding: 12px 20px;
            display: block;
            color: var(--sidebar-color);
            text-decoration: none;
            transition: background-color 0.3s;
        }
        
        #sidebar ul li a:hover {
            background-color: #495057;
        }
        
        #sidebar ul li.active > a {
            background-color: var(--sidebar-active-bg);
        }
        
        #sidebar ul li a i {
            margin-right: 10px;
            width: 20px;
            text-align: center;
        }
        
        /* Sub-menu styles */
        #sidebar ul ul {
            list-style: none;
            padding: 0;
            margin: 0;
        }
        
        #sidebar ul ul a {
            padding: 10px 20px 10px 50px;
            font-size: 0.9em;
            background-color: #2c3136;
        }
        
        #sidebar ul ul a:hover {
            background-color: #3d4349;
        }
        
        /* Logout button styles */
        .sidebar-footer {
            padding: 15px 20px;
            border-top: 1px solid #495057;
        }
        
        .logout-btn {
            display: block;
            width: 100%;
            text-align: left;
            padding: 10px 15px;
            color: var(--sidebar-color);
            text-decoration: none;
            border-radius: 5px;
            transition: background-color 0.3s;
        }
        
        .logout-btn:hover {
            background-color: #495057;
            color: #fff;
        }
        
        /* Header Styles */
        #header {
            height: var(--header-height);
            background-color: var(--header-bg);
            border-bottom: 1px solid #dee2e6;
            padding: 0 20px;
            position: fixed;
            top: 0;
            left: var(--sidebar-width);
            right: 0;
            z-index: 999;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }
        
        /* Content area */
        #content {
            margin-left: var(--sidebar-width);
            padding: 30px;
            padding-top: calc(var(--header-height) + 30px); 
            min-height: 100vh;
        }
        
        .welcome-card {
            border-radius: 10px;
            border: none;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
        }
        
        /* Stats Cards */
        .stat-card {
            border-radius: 8px;
            border: none;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            transition: transform 0.2s;
        }
        
        .stat-card:hover {
            transform: translateY(-5px);
        }

        /* For Flash Messages */
        .fl-wrapper[data-position="top-right"] {
            position: fixed;
            top: 70px; /* Adjust based on your header height */
            right: 20px;
            z-index: 1100;
            max-width: 350px;
        }
        
        /* Form Styles */
        .form-container {
            background-color: #fff;
            border-radius: 10px;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
            padding: 25px;
            margin-bottom: 30px;
        }
        
        .section-title {
            font-size: 1.5rem;
            font-weight: 600;
            margin-bottom: 20px;
            color: #343a40;
            border-bottom: 2px solid #0d6efd;
            padding-bottom: 10px;
        }
        
        .form-label {
            font-weight: 500;
            color: #495057;
        }
        
        .form-control:focus {
            border-color: #0d6efd;
            box-shadow: 0 0 0 0.25rem rgba(13, 110, 253, 0.25);
        }

        /* Table Styles */
        .table th {
            background-color: #f8f9fa;
            font-weight: 600;
            color: #495057;
        }

        .table-striped tbody tr:nth-of-type(odd) {
            background-color: rgba(0, 0, 0, 0.02);
        }

        .table-bordered {
            border: 1px solid #dee2e6;
        }

        .table-bordered th,
        .table-bordered td {
            border: 1px solid #dee2e6;
        }

        /* Pagination Styles */
        .pagination .page-item.active .page-link {
            background-color: #0d6efd;
            border-color: #0d6efd;
        }

        .pagination .page-link {
            color: #0d6efd;
        }

        .pagination .page-link:hover {
            color: #0a58ca;
        }

        /* Button Group Styles */
        .btn-group .btn {
            padding: 0.25rem 0.5rem;
            font-size: 0.75rem;
        }

        /* GST Bill specific styles */
        .card-title {
            font-weight: 600;
            color: #495057;
            margin-bottom: 1rem;
        }

        .input-group-text {
            background-color: #f8f9fa;
        }

        .form-control:read-only {
            background-color: #f8f9fa;
        }

        .fw-bold {
            font-weight: 600 !important;
        }

        /* Invoice specific styles */
        .border {
            border: 1px solid #dee2e6 !important;
        }

        .bg-light {
            background-color: #f8f9fa !important;
        }

        .text-end {
            text-align: right !important;
        }

        .ms-3 {
            margin-left: 1rem !important;
        }
        
        /* Responsive adjustments */
        @media (max-width: 768px) {
            #sidebar {
                transform: translateX(-100%);
                transition: transform 0.3s ease;
            }
            
            #sidebar.active {
                transform: translateX(0);
            }
            
            #header {
                left: 0;
            }
            
            #content {
                margin-left: 0;
                padding-top: calc(var(--header-height) + 20px);
            }
        }
    </style>
        <!-- Bootstrap JS with Popper -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
    <script src="{{ asset('web/assests/JS/ChangingPage.js') }}" defer></script>
</head>