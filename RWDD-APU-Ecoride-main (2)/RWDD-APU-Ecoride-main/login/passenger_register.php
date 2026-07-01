<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>passenger_register</title>

<style>

nav{
position: fixed;
top: 0;
width: 92.4%;   
display:flex;
justify-content:space-between;
align-items:center;
padding:8px 60px;
background:white;
box-shadow:0 2px 5px rgba(0,0,0,0.1);
z-index:1000;
}

.nav-logo {
    margin-left: 0;      
    margin-left: -90px;  
}

.nav-links a{
margin-left:25px;
text-decoration:none;
color:#333;
font-weight:500;
}

.nav-links a:hover{
color:#2e7d32;
}


body{
    font-family: Arial;
    background-color:#b5b5b5;
    display:flex;
    justify-content:center;
    align-items: flex-start; 
    height: 100vh;
    padding-top: 80px;
}

.container{
    background:white;
    padding:40px;
    width:400px;
    border-radius:10px;
    text-align:center;
}

.logo{
    font-size:28px;
    margin-bottom:10px;
}

h2{
    color:#1c2b4a;
}

input{
    width:100%;
    padding:12px;
    margin:10px 0;
    border-radius:5px;
    border:1px solid #ccc;
}

button{
    width:100%;
    padding:12px;
    background:#777;
    color:white;
    border:none;
    border-radius:5px;
    font-size:16px;
}

button:hover{
    background:#555;
}

.small{
    font-size:12px;
    color:#777;
}

.link{
    margin-top:15px;
}

a{
    text-decoration:none;
}


@media (max-width:768px){

nav{
flex-direction:column;
padding:15px;
}

.nav-links{
margin-top:10px;
}

.nav-links a{
margin:0 10px;
}
}
</style>

</head>

<body>

<nav>

<div class="nav-logo">
     <img src="Logo - EcoRide.svg" alt="Logo" width="300" height="60">

</div>

<div class="nav-links">

<a href="index.html">Home</a>
<a href="login.html">Login</a>
<a href="register.html">Register</a>
<a href="admin.php">Admin</a>

</div>

</nav>




<div class="container">

<div class="logo">
        <picture>
        <img src="Logo - EcoRide.svg" alt="Logo" width="300" height="60">
     </div>
<h2>Welcome!</h2>
<p>Please register passenger's account</p>


<script>
window.onload = function(){
    let msg = document.getElementById("msg");
    if(msg){
        setTimeout(function(){
            msg.style.transition = "opacity 0.5s";
            msg.style.opacity = "0";
            setTimeout(()=> msg.style.display="none", 500);
        }, 5000);
    }
}
</script>


<?php

$conn = new mysqli("localhost", "root", "", "apu eco_ride");
$conn->set_charset("utf8");

$error= "";
$error_password = "";
$error_email = "";
$error_name = "";
$success = "";

$name = "";
$email = "";
$phone = "";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $name = $_POST['username'];
    $email = $_POST['email'];
    $password = $_POST['confirm_password'];
    $phone = $_POST['phone'];
    $status = "Active";




    // $check3 = $conn->prepare("SELECT * FROM passengers WHERE passengers_phonenumber = ?");
    // $check3->bind_param("s", $phone);
    // $check3->execute();
    // $result3 = $check3->get_result();
    if (empty($name) || empty($email) || empty($password) || empty($phone)) {
    $error = "All fields are required!";
    }
    elseif (!preg_match("/^[0-9]{10,11}$/", $phone)) {
    $error = "Phone must be exactly 10-11 digits!";
    }


    if ($error == "") {

    $check = $conn->prepare("SELECT * FROM passengers WHERE passengers_email = ?");
    $check->bind_param("s", $email);
    $check->execute();
    $result = $check->get_result();

    if ($result->num_rows > 0) {
        $error_email = "Email already registered!";
    }
    $check2 = $conn->prepare("SELECT * FROM passengers WHERE passengers_name = ?");
    $check2->bind_param("s", $name);
    $check2->execute();
    $result2 = $check2->get_result();

    if ($result2->num_rows > 0) {
        $error_name = "Username already taken!";
    }

    $confirm_password = $_POST['confirm_password'];

    if (strlen($password) < 8) {
      $error_password = "Password must be at least 8 characters!";
    }

    elseif ($password !== $confirm_password) {
      $error_password = "Passwords do not match!";
    }



}









    if ( $error == "" && $error_email == "" && $error_name == "" && $error_password == "") {

        $stmt = $conn->prepare("INSERT INTO passengers 
        (passengers_name, passengers_email, passengers_password, passengers_phonenumber, passengers_status) 
        VALUES (?, ?, ?, ?, ?)");

        $stmt->bind_param("sssss", $name, $email, $password, $phone, $status);

        if ($stmt->execute()) {
            $success = "Registration successful!";

            $name = "";
            $email = "";
            $phone = "";
            $password = "";
        } else {
            echo "Error: " . $stmt->error;
        }

        $stmt->close();
    }

    $conn->close();
}
?>





<form method="POST" action="">

<input type="text" name="username" required
value="<?php echo $name; ?>" placeholder="Username">

<?php if($error_name): ?>
<p style="color:red;"><?php echo $error_name; ?></p>
<?php endif; ?>


<input type="email" name="email" required
value="<?php echo $email; ?>" placeholder="Email">

<?php if($error_email): ?>
<p style="color:red;"><?php echo $error_email; ?></p>
<?php endif; ?>


<input type="password" name="confirm_password" required
placeholder="Confirm password">


<input type="text" name="phone" required 
value="<?php echo $phone; ?>" placeholder="Phone">

<!-- <p>Your password must have at least 8 characters</p> -->

<button type="submit">Register</button>

<?php if(!empty($error)): ?>
<p style="color:red;"><?php echo $error; ?></p>
<?php endif; ?>

<?php if($error_password): ?>
<p style="color:red;"><?php echo $error_password; ?></p>
<?php endif; ?>

</form>

<!-- 成功提示 -->
<?php if($success): ?>
<p id="msg" style="color:#2e7d32;"><?php echo $success; ?></p>
<?php endif; ?>



<div class="link">
Already have an account? 
<a href="login.html">Sign In</a>
</div>

</div>

</body>
</html>