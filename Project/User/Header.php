<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <title>MultiShop - Online Shop Website Template</title>
    <meta content="width=device-width, initial-scale=1.0" name="viewport">
    <meta content="Free HTML Templates" name="keywords">
    <meta content="Free HTML Templates" name="description">

    <!-- Favicon -->
    <link href="../Assets/Templates/Main/img/favicon.ico" rel="icon">

    <!-- Google Web Fonts -->
    <link rel="preconnect" href="https://fonts.gstatic.com">
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;500;700&display=swap" rel="stylesheet">

    <!-- Font Awesome -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.10.0/css/all.min.css" rel="stylesheet">

    <!-- Libraries Stylesheet -->
    <link href="../Assets/Templates/Main/lib/animate/animate.min.css" rel="stylesheet">
    <link href="../Assets/Templates/Main/lib/owlcarousel/assets/owl.carousel.min.css" rel="stylesheet">

    <!-- Customized Bootstrap Stylesheet -->
    <link href="../Assets/Templates/Main/css/style.css" rel="stylesheet">
</head>

<body>


    <!-- Navbar Start -->
    <div class="container-fluid bg-dark mb-30">
        <div class="row px-xl-5">
            <div class="col-lg-12">
                <nav class="navbar navbar-expand-lg bg-dark navbar-dark py-3 py-lg-0 px-0">

                    <!-- Website Logo -->
                    <a href="HomePage.php" class="text-decoration-none">
                        <span class="h1 text-uppercase text-dark bg-light px-2 rounded">Swap</span>
                        <span class="h1 text-uppercase text-light bg-primary px-2 ml-n1 rounded">It</span>
                    </a>

                    <!-- Mobile Menu Toggle -->
                    <button type="button" class="navbar-toggler" data-toggle="collapse" data-target="#navbarCollapse">
                        <span class="navbar-toggler-icon"></span>
                    </button>

                    <!-- Navbar Items -->
                    <div class="collapse navbar-collapse justify-content-end" id="navbarCollapse">
                        <div class="navbar-nav ml-auto py-0">
                            <a href="HomePage.php" class="nav-item nav-link active">Home</a>
                            <a href="Product.php" class="nav-item nav-link">My Products</a>
                            <a href="ViewProduct.php" class="nav-item nav-link">View Products</a>

                            <!-- Swap Dropdown -->
                            <div class="nav-item dropdown">
                                <a href="#" class="nav-link dropdown-toggle" data-toggle="dropdown">
                                    Swaps <i class="fa fa-angle-down mt-1"></i>
                                </a>
                                <div class="dropdown-menu bg-secondary rounded-0 border-0 m-0">
                                    <a href="ViewRequest.php" class="dropdown-item">View Requests</a>
                                    <a href="ViewMyRequest.php" class="dropdown-item">My Swap Requests</a>
                                    <a href="CompletedSwap.php" class="dropdown-item">Completed Swaps</a>
                                </div>
                            </div>

                            <a href="Complaint.php" class="nav-item nav-link">Complaint</a>
                            <a href="Feedback.php" class="nav-item nav-link">Feedback</a>
                            <a href="MyProfile.php" class="nav-item nav-link">My Profile</a>
                            <a href="../Guest/Logout.php" class="nav-item nav-link text-danger">
                                <i class="fa fa-sign-out-alt"></i> Logout
                            </a>
                        </div>
                    </div>
                </nav>
            </div>
        </div>
    </div>


    <!-- Navbar End -->

    <div style="display:flex;justify-content: center;align-items: center;">

    