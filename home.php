<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>Crime Portal</title>
    <!-- Bootstrap 5 CSS -->
	<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
	<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <!-- Modern Styles -->
	<link rel="stylesheet" type="text/css" href="modern_styles.css">
    <style>
        .home-content {
            text-align: center;
            text-shadow: 0px 4px 10px rgba(0,0,0,0.5);
        }
        .home-content h1 {
            font-size: 4rem;
            font-weight: 700;
            margin-bottom: 20px;
        }
        .home-content h3 {
            font-size: 2rem;
            margin-bottom: 30px;
            font-weight: 300;
        }
        hr.divider {
            width: 150px;
            border: 2px solid white;
            opacity: 1;
            margin: 0 auto 30px auto;
            border-radius: 5px;
        }
    </style>
</head>
<body class="bg-home">

<!-- Navbar -->
<nav class="navbar navbar-expand-lg navbar-dark navbar-glass fixed-top">
  <div class="container">
    <a class="navbar-brand" href="home.php"><i class="fa-solid fa-shield-halved me-2"></i>Crime Portal</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>
    
    <div class="collapse navbar-collapse" id="navbarNav">
      <ul class="navbar-nav me-auto">
        <li class="nav-item">
          <a class="nav-link active" aria-current="page" href="home.php">Home</a>
        </li>
      </ul>
      <ul class="navbar-nav">
        <li class="nav-item">
          <a class="nav-link" href="userlogin.php"><i class="fa-solid fa-user me-1"></i> User Login</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="official_login.php"><i class="fa-solid fa-user-tie me-1"></i> Official Login</a>
        </li>
      </ul>
    </div>
  </div>
</nav>

<!-- Main Content -->
<div class="content-center">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="home-content">
                    <h1>Have a Complaint?</h1>
                    <h3>Register Below <i class="fa-regular fa-hand-point-down ms-2"></i></h3>
                    <hr class="divider">
                    <a href="registration.php" class="btn btn-glass btn-lg px-5 py-3 fs-5">Sign Up Now</a>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Bootstrap 5 JS Bundle -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>