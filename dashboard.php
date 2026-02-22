<?php include('includes/if_login.php'); ?>

<!DOCTYPE html>
<html  xmlns="http://www.w3.org/1999/xhtml">

<head>
    <meta charset="utf-8">
    <meta content="width=device-width, initial-scale=1.0" name="viewport">

    <title>Multifactor Authentication System</title>
    <meta content="" name="description">
    <meta content="" name="keywords">

    <!-- Favicons -->
    <link href="assets/img/logo1.png" rel="icon">
    <link href="assets/img/logo1.png" rel="apple-touch-icon">

    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css?family=Open+Sans:300,300i,400,400i,600,600i,700,700i|Roboto:300,300i,400,400i,500,500i,600,600i,700,700i|Poppins:300,300i,400,400i,500,500i,600,600i,700,700i" rel="stylesheet">

    <!-- Vendor CSS Files -->
    <link href="assets/vendor/fontawesome-free/css/all.min.css" rel="stylesheet">
    <link href="assets/vendor/animate.css/animate.min.css" rel="stylesheet">
    <link href="assets/vendor/aos/aos.css" rel="stylesheet">
    <link href="assets/vendor/bootstrap/css/bootstrap.css" rel="stylesheet">
    <link href="assets/vendor/bootstrap-icons/bootstrap-icons.css" rel="stylesheet">
    <link href="assets/vendor/boxicons/css/boxicons.min.css" rel="stylesheet">
    <link href="assets/vendor/glightbox/css/glightbox.min.css" rel="stylesheet">
    <link href="assets/vendor/swiper/swiper-bundle.min.css" rel="stylesheet">

    <!-- Template Main CSS File -->
    <link href="assets/css/style.css" rel="stylesheet">
    <link href="assets/css/reset.css" rel="stylesheet">
<body>

<!-- ======= Top Bar ======= -->

<div id="topbar" class=" align-items-center fixed-top">

    <div class="text-center pt-2 text-uppercase">
        <i class=""></i> Multifactor Authentication System
    </div>

</div>

<!-- ======= Header ======= -->
<header id="header" class="fixed-top">
    <div class="container d-flex align-items-center">

        <a href="index.html" class="logo me-auto"><img src="assets/img/logo1.png" alt=""> MFA</a>

        <nav id="navbar" class="navbar order-last order-lg-0">
            <ul>
                <li><a class="nav-link " href="logout.php" style=" border-radius: 4px;  line-height: 1;  color: #fff;  background: #170a7d ;">Logout</a></li>
            </ul>
            <i class="bi bi-list mobile-nav-toggle"></i>
        </nav><!-- .navbar -->
    </div>
</header><!-- End Header -->


  <main id="main">

    <!-- ======= Breadcrumbs Section ======= -->
    <section class="breadcrumbs">
      <div class="container">

        <div class="d-flex justify-content-between align-items-center">
          <h2 class="text-uppercase"> Student Dashboard</h2>
          <ol>
            <li><a href="#">Home</a></li>
            <li>Student Dashboard</li>
          </ol>
        </div>

      </div>
      
    </section><!-- End Breadcrumbs Section -->

    <section class="inner-page">
      
      <div class="container">
        
          <fieldset class="scheduler-border">
            <legend class="scheduler-border">Student profile:</legend>
             
            <div class="card">
                <div class="card-header">
                    Welcome Back ...
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-lg-6 text-center bg-light p-5 ">
                            <div><img src="assets/img/logo.png" alt="user" class="rounded-circle" width="100"></div>
                            <h2 id="username"></h2>
                            <p>Full-Time - Professional Diploma in Cybersecurity - <span id="level"></span> Level</p>


                        </div>
                        <div class="col-lg-6 card">
                            <div class="card-header">Personal Info.</div>
                            <div class="card-body">
                                <ul class="list-unstyled">
                                    <li class="" ><b>Name: &nbsp;&nbsp; </b>     <span id="name"></span></li>
                                    <li class="" ><b>Gender:&nbsp;</b>   <span id="gender"></span> </li>
                                    <li class="" ><b>Contact:&nbsp;</b>  <span id="contact"></span></li>
                                    <li class="" ><b>Email:&nbsp;&nbsp;&nbsp; </b>    <span id="email"></span></li>
                                    <li class="" ><b>Course:&nbsp; </b>   <span>Professional Diploma in Cybersecurity</span></li>
                                    <li class="" ><b>Level:&nbsp;&nbsp;&nbsp; </b>    <span id="lvl"></span></li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="card-footer">

                </div>
            </div>
        </fieldset>

        
      </div>
    </section>

  </main><!-- End #main -->



<?php include("includes/footer.php"); ?>

<script>
    let getUser = (()=>{

        $.ajax({
            url: "process.php",
            type: "POST",
            data: 'page=get_users',
            success: function(result) {
                let res  = JSON.parse(result);
                $("#username,#name").html(res.name);
                $("#gender").html(res.gender);
                $("#contact").html(res.contact);
                $("#email").html(res.email);
                $("#level,#lvl").html(res.level);
            }
        });

    });getUser();
</script>