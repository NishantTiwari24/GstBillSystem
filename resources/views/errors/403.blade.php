<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>403 Forbidden - Access Denied</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            color: #333;
        }
        
        .container {
            max-width: 800px;
            width: 90%;
            text-align: center;
            padding: 40px 20px;
        }
        
        .error-card {
            background: white;
            border-radius: 20px;
            box-shadow: 0 15px 30px rgba(0, 0, 0, 0.1);
            padding: 50px 40px;
            position: relative;
            overflow: hidden;
        }
        
        .error-icon {
            font-size: 80px;
            color: #ff4757;
            margin-bottom: 25px;
            animation: pulse 1.5s infinite;
        }
        
        h1 {
            font-size: 48px;
            color: #2d3436;
            margin-bottom: 15px;
        }
        
        h2 {
            font-size: 28px;
            color: #ff4757;
            margin-bottom: 20px;
            font-weight: 600;
        }
        
        p {
            font-size: 18px;
            line-height: 1.6;
            color: #636e72;
            margin-bottom: 30px;
            max-width: 500px;
            margin-left: auto;
            margin-right: auto;
        }
        
        .actions {
            display: flex;
            justify-content: center;
            gap: 15px;
            flex-wrap: wrap;
            margin-top: 30px;
        }
        
        .btn {
            padding: 14px 30px;
            border-radius: 50px;
            text-decoration: none;
            font-weight: 600;
            display: inline-block;
            transition: all 0.3s ease;
            border: none;
            cursor: pointer;
            font-size: 16px;
        }
        
        .btn-primary {
            background: #3867d6;
            color: white;
        }
        
        .btn-primary:hover {
            background: #2a55c5;
            transform: translateY(-3px);
            box-shadow: 0 7px 15px rgba(56, 103, 214, 0.3);
        }
        
        .btn-secondary {
            background: #dfe6e9;
            color: #2d3436;
        }
        
        .btn-secondary:hover {
            background: #d1d8dc;
            transform: translateY(-3px);
        }
        
        .error-code {
            position: absolute;
            top: 0;
            right: 0;
            font-size: 180px;
            font-weight: 800;
            color: rgba(45, 52, 54, 0.03);
            line-height: 1;
            padding: 20px;
        }
        
        @keyframes pulse {
            0% {
                transform: scale(1);
            }
            50% {
                transform: scale(1.1);
            }
            100% {
                transform: scale(1);
            }
        }
        
        @media (max-width: 576px) {
            h1 {
                font-size: 36px;
            }
            
            h2 {
                font-size: 22px;
            }
            
            .error-icon {
                font-size: 60px;
            }
            
            .error-code {
                font-size: 120px;
            }
            
            .btn {
                padding: 12px 25px;
                width: 100%;
            }
            
            .actions {
                flex-direction: column;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="error-card">
            <div class="error-code">403</div>
            <i class="error-icon fas fa-ban"></i>
            <h1>Access Denied</h1>
            <h2>Forbidden</h2>
            <p>You don't have permission to access this resource. Please check your credentials or contact the administrator if you believe this is an error.</p>
            
            <div class="actions">
                <a href="{{ route('login') }}" class="btn btn-secondary">
                    <i class="fas fa-arrow-left"></i> Go Back
                </a>
            </div>
        </div>
    </div>

    <script>
        // Add a slight delay to the animation for better effect
        document.addEventListener('DOMContentLoaded', function() {
            const icon = document.querySelector('.error-icon');
            icon.style.animation = 'none';
            setTimeout(function() {
                icon.style.animation = 'pulse 1.5s infinite';
            }, 10);
        });
    </script>
</body>
</html>