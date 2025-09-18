<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>E-Commerce Platform - Home</title>
    
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    
    <style>
        :root {
            --primary-color: #D19C97;
            --primary-hover: #b77a7a;
            --secondary-color: #6c757d;
        }
        
        body {
            background-color: #f8f9fa;
            background-image:
                repeating-linear-gradient(0deg,
                    var(--primary-hover),
                    var(--primary-hover) 1px,
                    transparent 1px,
                    transparent 1.25rem),
                repeating-linear-gradient(90deg,
                    var(--primary-hover),
                    var(--primary-hover) 1px,
                    transparent 1px,
                    transparent 1.25rem),
                linear-gradient(rgba(183, 122, 122, 0.1),
                    rgba(183, 122, 122, 0.1));
            background-blend-mode: overlay;
            background-size: 1.25rem 1.25rem;
            min-height: 100vh;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        
        .menu-tray {
            position: fixed;
            top: 1rem;
            right: 1rem;
            background: rgba(255, 255, 255, 0.95);
            border: 1px solid #e6e6e6;
            border-radius: 0.5rem;
            padding: 0.75rem 1rem;
            box-shadow: 0 0.25rem 0.625rem rgba(0, 0, 0, 0.1);
            backdrop-filter: blur(10px);
            z-index: 1000;
        }
        
        .menu-tray .btn {
            margin-left: 0.5rem;
            border-radius: 0.375rem;
            padding: 0.375rem 0.75rem;
            font-size: 0.875rem;
            transition: all 0.3s ease;
        }
        
        .btn-outline-primary {
            border-color: var(--primary-color);
            color: var(--primary-color);
        }
        
        .btn-outline-primary:hover {
            background-color: var(--primary-color);
            border-color: var(--primary-color);
            color: white;
            transform: translateY(-2px);
            box-shadow: 0 0.125rem 0.25rem rgba(0, 0, 0, 0.15);
        }
        
        .btn-outline-secondary:hover {
            transform: translateY(-2px);
            box-shadow: 0 0.125rem 0.25rem rgba(0, 0, 0, 0.15);
        }
        
        .welcome-section {
            padding-top: 7.5rem;
            text-align: center;
        }
        
        .welcome-section h1 {
            color: var(--primary-color);
            font-weight: 700;
            margin-bottom: 1rem;
        }
        
        .welcome-section .lead {
            color: var(--secondary-color);
            font-size: 1.1rem;
            margin-bottom: 2rem;
        }
        
        .features-section {
            margin-top: 3rem;
        }
        
        .feature-card {
            background: rgba(255, 255, 255, 0.9);
            border: 1px solid #e9ecef;
            border-radius: 0.75rem;
            padding: 1.5rem;
            text-align: center;
            height: 100%;
            transition: all 0.3s ease;
            box-shadow: 0 0.125rem 0.25rem rgba(0, 0, 0, 0.075);
        }
        
        .feature-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 0.5rem 1rem rgba(0, 0, 0, 0.15);
        }
        
        .feature-card i {
            font-size: 2.5rem;
            color: var(--primary-color);
            margin-bottom: 1rem;
        }
        
        .feature-card h5 {
            color: var(--secondary-color);
            margin-bottom: 0.75rem;
        }
        
        .feature-card p {
            color: var(--secondary-color);
            font-size: 0.9rem;
        }
    </style>
</head>
<body>
    <!-- Navigation Menu -->
    <div class="menu-tray">
        <span class="me-3 fw-semibold text-muted">
            <i class="fas fa-bars me-2"></i>Menu:
        </span>
        <a href="login/register.php" class="btn btn-sm btn-outline-primary">
            <i class="fas fa-user-plus me-1"></i>Register
        </a>
        <a href="login/login.php" class="btn btn-sm btn-outline-secondary">
            <i class="fas fa-sign-in-alt me-1"></i>Login
        </a>
    </div>

    <div class="container">
        <!-- Welcome Section -->
        <div class="welcome-section">
            <div class="row justify-content-center">
                <div class="col-lg-8">
                    <h1><i class="fas fa-shopping-cart me-3"></i>Welcome to Our E-Commerce Platform</h1>
                    <p class="lead">
                        Your premier destination for online shopping. Create an account to explore our products and enjoy a seamless shopping experience.
                    </p>
                    
                    <div class="d-flex justify-content-center gap-3 mt-4">
                        <a href="login/register.php" class="btn btn-lg" style="background-color: var(--primary-color); color: white; border-radius: 0.5rem;">
                            <i class="fas fa-user-plus me-2"></i>Get Started - Register Now
                        </a>
                        <a href="login/login.php" class="btn btn-lg btn-outline-secondary" style="border-radius: 0.5rem;">
                            <i class="fas fa-sign-in-alt me-2"></i>Already a Member?
                        </a>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Features Section -->
        <div class="features-section">
            <div class="row">
                <div class="col-md-4 mb-4">
                    <div class="feature-card">
                        <i class="fas fa-shield-alt"></i>
                        <h5>Secure Registration</h5>
                        <p>Your personal information is protected with advanced encryption and security measures.</p>
                    </div>
                </div>
                <div class="col-md-4 mb-4">
                    <div class="feature-card">
                        <i class="fas fa-shopping-bag"></i>
                        <h5>Easy Shopping</h5>
                        <p>Browse and purchase products with our user-friendly interface and streamlined checkout process.</p>
                    </div>
                </div>
                <div class="col-md-4 mb-4">
                    <div class="feature-card">
                        <i class="fas fa-headset"></i>
                        <h5>24/7 Support</h5>
                        <p>Our customer support team is available around the clock to assist you with any questions.</p>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Status Section -->
        <div class="row mt-5">
            <div class="col-12">
                <div class="alert alert-info text-center" style="border-radius: 0.75rem;">
                    <i class="fas fa-info-circle me-2"></i>
                    <strong>Development Status:</strong> Customer Registration is now complete! 
                    Login functionality and product management will be implemented in subsequent phases.
                </div>
            </div>
        </div>
    </div>