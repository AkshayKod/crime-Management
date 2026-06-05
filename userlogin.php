<?php
if(isset($_POST['s']))
{
    session_start();
    $_SESSION['x']=1;
    $conn=mysqli_connect("localhost","root","","crime_portal");
    if(!$conn)
    {
        die("could not connect".mysqli_error());
    }
    mysqli_select_db($conn,"crime_portal");
    
    if($_SERVER["REQUEST_METHOD"]=="POST")
    {
        $name=$_POST['email'];
        $pass=$_POST['password'];
        $u_id=$_POST['email'];
        $_SESSION['u_id']=$u_id;
        $result=mysqli_query($conn,"SELECT u_id,u_pass FROM user where u_id='$name' and u_pass='$pass' ");
       
        if(!$result || mysqli_num_rows($result)==0)
        {
          $message = "Id or Password not Matched.";
          echo "<script type='text/javascript'>alert('$message');</script>";
        }
        else 
        {
          header("location:complainer_page.php");
        }
    }                
}
?> 
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>Complainant Login</title>
    <!-- Bootstrap 5 CSS -->
	<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
	<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <!-- Modern Styles -->
	<link rel="stylesheet" type="text/css" href="modern_styles.css">
    <script>
     function f1() {
        var sta2=document.getElementById("exampleInputEmail1").value;
        var sta3=document.getElementById("exampleInputPassword1").value;
        var x2=sta2.indexOf(' ');
        var x3=sta3.indexOf(' ');
        if(sta2!="" && x2>=0){
            document.getElementById("exampleInputEmail1").value="";
            document.getElementById("exampleInputEmail1").focus();
            alert("Space Not Allowed");
        }
        else if(sta3!="" && x3>=0){
            document.getElementById("exampleInputPassword1").value="";
            document.getElementById("exampleInputPassword1").focus();
            alert("Space Not Allowed");
        }
    }
    </script>
</head>
<body class="bg-register">

<nav class="navbar navbar-expand-lg navbar-dark navbar-glass fixed-top">
  <div class="container">
    <a class="navbar-brand" href="home.php"><i class="fa-solid fa-shield-halved me-2"></i>Crime Portal</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarNav">
      <ul class="navbar-nav me-auto">
        <li class="nav-item">
          <a class="nav-link active" aria-current="page" href="userlogin.php">Complainer Login</a>
        </li>
      </ul>
    </div>
  </div>
</nav>

<div class="content-center">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-5">
                <div class="glass-container">
                    <h2 class="text-center mb-4"><i class="fa-solid fa-user-lock me-2"></i>User Login</h2>
                    <form method="post">
                        <div class="mb-3">
                            <label for="exampleInputEmail1" class="form-label">User ID (Email)</label>
                            <input type="email" class="form-control" id="exampleInputEmail1" placeholder="Enter Email id" required name="email" onfocusout="f1()">
                        </div>
                        <div class="mb-4">
                            <label for="exampleInputPassword1" class="form-label">Password</label>
                            <input type="password" class="form-control" id="exampleInputPassword1" placeholder="Password" required name="password" onfocusout="f1()">
                        </div>
                        <div class="d-grid">
                            <button type="submit" class="btn btn-glass btn-lg" name="s" onclick="f1()">Login</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Bootstrap 5 JS Bundle -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>