<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>Official Login</title>
    <!-- Bootstrap 5 CSS -->
	<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
	<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <!-- Modern Styles -->
	<link rel="stylesheet" type="text/css" href="modern_styles.css">
    <style>
        .portal-card {
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(10px);
            -webkit-backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.2);
            border-radius: 16px;
            padding: 30px;
            text-align: center;
            transition: transform 0.3s ease, box-shadow 0.3s ease;
            height: 100%;
        }
        .portal-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 12px 40px rgba(0, 0, 0, 0.4);
            border-color: rgba(255, 255, 255, 0.4);
        }
        .portal-icon {
            font-size: 3.5rem;
            margin-bottom: 20px;
            color: var(--primary-color);
        }
        .portal-card h3 {
            color: white;
            font-weight: 600;
            margin-bottom: 20px;
        }
    </style>
</head>
<body class="bg-official">

<nav class="navbar navbar-expand-lg navbar-dark navbar-glass fixed-top">
  <div class="container">
    <a class="navbar-brand" href="home.php"><i class="fa-solid fa-shield-halved me-2"></i>Crime Portal</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarNav">
      <ul class="navbar-nav me-auto">
        <li class="nav-item">
          <a class="nav-link active" aria-current="page" href="official_login.php">Official Login</a>
        </li>
      </ul>
    </div>
  </div>
</nav>

<div class="content-center">
    <div class="container">
        <div class="row g-4 justify-content-center">
            
            <div class="col-md-4 col-sm-12">
                <div class="portal-card">
                    <i class="fa-solid fa-user-shield portal-icon"></i>
                    <h3>Police Login</h3>
                    <p class="text-white-50 mb-4">Access the portal for assigned police officers.</p>
                    <a href="policelogin.php" class="btn btn-glass w-100">Login</a>
                </div>
            </div>

            <div class="col-md-4 col-sm-12">
                <div class="portal-card">
                    <i class="fa-solid fa-building-shield portal-icon"></i>
                    <h3>Incharge Login</h3>
                    <p class="text-white-50 mb-4">Access the portal for station in-charge officers.</p>
                    <a href="inchargelogin.php" class="btn btn-glass w-100">Login</a>
                </div>
            </div>

            <div class="col-md-4 col-sm-12">
                <div class="portal-card">
                    <i class="fa-solid fa-landmark portal-icon"></i>
                    <h3>HQ Login</h3>
                    <p class="text-white-50 mb-4">Access the main headquarters portal.</p>
                    <a href="headlogin.php" class="btn btn-glass w-100">Login</a>
                </div>
            </div>

        </div>
    </div>
</div>

<!-- Bootstrap 5 JS Bundle -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>