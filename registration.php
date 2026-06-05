<?php
if(isset($_POST['s'])){
    $con=mysqli_connect('localhost','root','','crime_portal');
    if(!$con)
    {
        die('could not connect: '.mysqli_error());
    }
    if($_SERVER["REQUEST_METHOD"]=="POST"){
        $u_name=$_POST['name'];
        $u_id=$_POST['email'];
        $u_pass=$_POST['password'];
        $u_addr=$_POST['adress'];
        $a_no=$_POST['aadhar_number'];
        $gen=$_POST['gender'];
        $mob=$_POST['mobile_number'];
       // $password=md5($u_pass);
       $reg="insert into user values('$u_name','$u_id','$u_pass','$u_addr','$a_no','$gen','$mob')";
        mysqli_select_db($con,"crime_portal");
        $res=mysqli_query($con,$reg);
        if(!$res)
        {
        $message1 = "User Already Exist";
        echo "<script type='text/javascript'>alert('$message1');</script>";
    }
            else
    {
        $message = "User Registered Successfully";
        echo "<script type='text/javascript'>alert('$message');</script>";
    }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>User Registration</title>
    <!-- Bootstrap 5 CSS -->
	<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
	<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <!-- Modern Styles -->
	<link rel="stylesheet" type="text/css" href="modern_styles.css">
    
    <script>
     function f1() {
        var sta=document.getElementById("name1").value;
        var sta1=document.getElementById("email1").value;
        var sta2=document.getElementById("pass").value;
        var sta3=document.getElementById("addr").value;
        var sta4=document.getElementById("aadh").value;
        var sta5=document.getElementById("mobno").value;
        
        var x=sta.trim();
        var x1=sta1.indexOf(' ');
        var x2=sta2.indexOf(' ');
        var x3=sta3.trim();
        var x4=sta4.indexOf(' ');
        var x5=sta5.indexOf(' ');
        
        if(sta!="" && x==""){
            document.getElementById("name1").value="";
            document.getElementById("name1").focus();
            alert("Space Not Allowed");
        } else if(sta1!="" && x1>=0){
            document.getElementById("email1").value="";
            document.getElementById("email1").focus();
            alert("Space Not Allowed");
        } else if(sta2!="" && x2>=0){
            document.getElementById("pass").value="";
            document.getElementById("pass").focus();
            alert("Space Not Allowed");
        } else if(sta3!="" && x3==""){
            document.getElementById("addr").value="";
            document.getElementById("addr").focus();
            alert("Space Not Allowed");
        } else if(sta4!="" && x4>=0){
            document.getElementById("aadh").value="";
            document.getElementById("aadh").focus();
            alert("Space Not Allowed");
        } else if(sta5!="" && x5>=0){
            document.getElementById("mobno").value="";
            document.getElementById("mobno").focus();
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
          <a class="nav-link active" aria-current="page" href="registration.php">Registration</a>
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

<div class="content-center py-5">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-8 col-lg-6">
                <div class="glass-container">
                    <h2 class="text-center mb-4"><i class="fa-solid fa-user-plus me-2"></i>Create an Account</h2>
                    <form action="#" method="post">
                        <div class="row g-3">
                            <div class="col-md-12">
                                <label class="form-label">Full Name</label>
                                <input type="text" class="form-control" name="name" required id="name1" onfocusout="f1()">
                            </div>
                            <div class="col-md-12">
                                <label class="form-label">Email-Id</label>
                                <input type="email" class="form-control" name="email" required id="email1" onfocusout="f1()">
                            </div>
                            <div class="col-md-12">
                                <label class="form-label">Password</label>
                                <input type="password" class="form-control" name="password" placeholder="6 Character minimum" pattern=".{6,}" required id="pass" onfocusout="f1()">
                            </div>
                            <div class="col-md-12">
                                <label class="form-label">Home Address</label>
                                <input type="text" class="form-control" name="adress" required id="addr" onfocusout="f1()">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Aadhar Number</label>
                                <input type="text" class="form-control" name="aadhar_number" minlength="12" maxlength="12" required pattern="[123456789][0-9]{11}" id="aadh" onfocusout="f1()">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Gender</label>
                                <select class="form-select form-control" name="gender">
                                    <option>Male</option>
                                    <option>Female</option>
                                    <option>Others</option>
                                </select>
                            </div>
                            <div class="col-md-12">
                                <label class="form-label">Mobile</label>
                                <input type="text" class="form-control" name="mobile_number" required pattern="[6789][0-9]{9}" minlength="10" maxlength="10" id="mobno" onfocusout="f1()">
                            </div>
                            <div class="col-12 mt-4 d-grid">
                                <button type="submit" class="btn btn-glass btn-lg" name="s">Register</button>
                            </div>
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