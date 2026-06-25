<?php
session_start();
include("connection.php");
if($_SERVER['REQUEST_METHOD'] == "POST")
{
  $email = $_POST['email'];
  $password = $_POST['password'];

  if(!empty($email) && !empty($password) && !is_numeric($email))
{
  $query = "select * from sign_up where email = '$email' limit 1";
  $result = mysqli_query($con, $query);

  if($result)
  {
    if($result && mysqli_num_rows($result) > 0)
    {
      $user_data = mysqli_fetch_assoc($result);
      if($user_data['password'] == $password)
      {
        header("location: index.php");
        die;
      }
    }
  }
  echo "<script type='text/javascript'> alert('Wrong Name or Password')</script>";
}
else{
  echo "<script type='text/javascript'> alert('Wrong Name or Password')</script>";
}
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
  <title>
    Sign in
  </title>

  <!-- Font Awesome Icons -->
  <script src="https://kit.fontawesome.com/42d5adcbca.js" crossorigin="anonymous"></script>
  <!-- Material Icons -->
  <link href="https://fonts.googleapis.com/icon?family=Material+Icons+Round" rel="stylesheet">
  <!-- CSS Files -->
  <link id="pagestyle" href="CSS/Dashboard.css" rel="stylesheet" />
  <link rel="stylesheet" href="CSS/Signin.css">
 
</head>

<body class="">
  <div class="container position-sticky z-index-sticky top-0">
    <div class="row">
      <div class="col-12">
        <!-- Navbar -->
        <nav class="navbar navbar-expand-lg top-0 z-index-3 position-absolute my-3 py-2 start-0 end-0 mx-4">
          <div class="container-fluid ps-2 pe-0">
            <a class="navbar-brand  ms-lg-0 ms-3 " href="Dashboard.html">
              Laywers
            </a>
            <button class="navbar-toggler shadow-none ms-2" type="button" data-bs-toggle="collapse" data-bs-target="#navigation" aria-controls="navigation" aria-expanded="false" aria-label="Toggle navigation">
              <span class="navbar-toggler-icon mt-2">
                <span class="navbar-toggler-bar bar1"></span>
                <span class="navbar-toggler-bar bar2"></span>
                <span class="navbar-toggler-bar bar3"></span>
              </span>
            </button>
            <div class="collapse navbar-collapse" id="navigation">
              <ul class="navbar-nav mx-auto">
                <li class="nav-item">
                  <a class="nav-link d-flex align-items-center me-2 active" aria-current="page" href="Dashboard.html">
                    <i class="fa fa-chart-pie  me-1"></i>
                    Dashboard
                  </a>
                </li>
                <li class="nav-item">
                  <a class="nav-link me-2" href="index.php">
                    <i class="fa fa-user  me-1"></i>
                    Profile
                  </a>
                </li>
                <li class="nav-item">
                  <a class="nav-link me-2" href="sign-up.php">
                    <i class="fas fa-user-circle  me-1"></i>
                    Sign Up
                  </a>
                </li>
                <li class="nav-item">
                  <a class="nav-link me-2" href="sign-in.php">
                    <i class="fas fa-key  me-1"></i>
                    Sign In
                  </a>
                </li>
              </ul>

            </div>
          </div>
        </nav>
        <!-- End Navbar -->
      </div>
    </div>
  </div>
  <main class="main-content  mt-0">
    <div class="page-header align-items-start min-vh-100" style="background-image: url('images/signin01.jpg');">
      <span class="mask bg-gradient-dark opacity-6"></span>
      <div class="container my-auto">
        <div class="row">
          <div class="col-lg-4 col-md-8 col-12 mx-auto">
            <div class="card z-index-0 fadeIn3 fadeInBottom">
              <div class="card-header p-0 position-relative mt-n4 mx-3 z-index-2">
                <div class=" border-radius-lg py-3 pe-1">
                  <h4 class="text-white font-weight-bolder text-center mt-2 mb-0">Sign in</h4>
                  <div class="row mt-3">
                    <div class="col-2 text-center ms-auto">
                      <a class="btn btn-link px-3" href="https://www.facebook.com/">
                        <i class="fa fa-facebook text-white text-lg"></i>
                      </a>
                    </div>
                    <div class="col-2 text-center px-1">
                      <a class="btn btn-link px-3" href="https://www.youtube.com/">
                        <i class="fa fa-youtube text-white text-lg"></i>
                      </a>
                    </div>
                    <div class="col-2 text-center me-auto">
                      <a class="btn btn-link px-3" href="https://www.google.com/">
                        <i class="fa fa-google text-white text-lg"></i>
                      </a>
                    </div>
                  </div>
                </div>
              </div>
              <div class="card-body">
                <form  method="POST" class="text-start">
                  <div class="input-group input-group-outline my-3">
                    
                    <input type="email" placeholder="Email" name="email" class="form-control">
                  </div>
                  <div class="input-group input-group-outline mb-3">
                    
                    <input type="password" placeholder="Password" name="password" class="form-control">
                  </div>
                  
                  <div class="text-center">
                    <input type="submit" value="Sign in" name="submitbtn" class="btn w-100 my-4 mb-2">
                  </div>
                  <p class="mt-4  text-center">
                    Don't have an account?
                    <a href="sign-up.php" class="signup font-weight-bold">Sign up</a>
                  </p>
                </form>
              </div>
            </div>
          </div>
        </div>
      </div>
      <footer class="footer position-absolute bottom-2 py-2 w-100">
        <div class="container">
          <div class="row align-items-center justify-content-lg-between">
            <div class="col-12 col-md-6 my-auto">
              <div class="copyright text-center text-sm text-white text-lg-start">
                 <script>
                  document.write(new Date().getFullYear())
                </script> ©
                made by <i class="fa fa-heart"></i> FAIZAN VAYANI
              </div>
            </div>
            <div class="col-12 col-md-6">
              <ul class="nav nav-footer justify-content-center justify-content-lg-end">
                <li class="nav-item">
                  <a href="Contact us.html" class="nav-link " target="_blank">Contact us</a>
                </li>
                <li class="nav-item">
                  <a href="About.html" class="nav-link " target="_blank">About Us</a>
                </li>
                <li class="nav-item">
                  <a href="#" class="nav-link " target="_blank">Blog</a>
                </li>
                <li class="nav-item">
                  <a href="#" class="nav-link pe-0 " target="_blank">License</a>
                </li>
              </ul>
            </div>
          </div>
        </div>
      </footer>
    </div>
  </main>

  <script>
    var win = navigator.platform.indexOf('Win') > -1;
    if (win && document.querySelector('#sidenav-scrollbar')) {
      var options = {
        damping: '0.5'
      }
      Scrollbar.init(document.querySelector('#sidenav-scrollbar'), options);
    }
  </script>
  
  
</body>

</html>