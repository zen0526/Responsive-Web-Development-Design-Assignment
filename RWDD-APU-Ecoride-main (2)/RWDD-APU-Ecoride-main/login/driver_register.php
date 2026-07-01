<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>driver_register</title>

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
    align-items:center;
    height:100vh;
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
/* body{
  padding-top: 40px;
} */
</style>

<script>

function validateForm(){

let password = document.forms["form"]["password"].value;

if(password.length < 8){
alert("Password must be at least 8 characters");
return false;
}

return true;
}

setTimeout(function(){
    let msg = document.getElementById("msg");
    if(msg){
        msg.style.display = "none";
    }
}, 4000);

</script>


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
<p>Please register driver's account</p>


<?php

$conn = new mysqli("localhost", "root", "", "apu eco_ride");
$conn->set_charset("utf8");

$error_email = "";
$error_password = "";
$error_name = "";
$success = "";
$error = "";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $name = $_POST['username'];
    $email = $_POST['email'];
    $password = $_POST['password'];
    $phone = $_POST['phone'];
    $status = "Active";


    if (empty($name) || empty($email) || empty($password) || empty($phone)) {
    $error = "All fields are required!";
    }
    elseif (!preg_match("/^[0-9]{10,11}$/", $phone)) {
    $error = "Phone must be exactly 10-11 digits!";
    }




    if ($error == "") {
    // 检查 email
    $check = $conn->prepare("SELECT * FROM drivers WHERE drivers_email = ?");
    $check->bind_param("s", $email);
    $check->execute();
    $result = $check->get_result();

    if ($result->num_rows > 0) {
        $error_email = "Email already registered!";
    }

    // 检查 username
    $check2 = $conn->prepare("SELECT * FROM drivers WHERE drivers_name = ?");
    $check2->bind_param("s", $name);
    $check2->execute();
    $result2 = $check2->get_result();

    if ($result2->num_rows > 0) {
        $error_name = "Username already taken!";
    }

    if (strlen($password) < 8) {
      $error_password = "Password must be at least 8 characters!";
    }

// 🔴 确认密码
    elseif ($password !== $password) {
      $error_password = "Passwords do not match!";
    }


    }

    if ($error == "" && $error_email == "" && $error_name == "" && $error_password == "") {

        $stmt = $conn->prepare("INSERT INTO drivers 
        (drivers_name, drivers_email, drivers_password, drivers_phonenumber, drivers_status) 
        VALUES (?, ?, ?, ?, ?)");

        $stmt->bind_param("sssss", $name, $email, $password, $phone, $status);

        if ($stmt->execute()) {
            // $success = "Registration successful!";
            echo '<p id="msg" style="color:#2e7d32;">Registration successful!</p>';
                $_POST = array();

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
  value="<?php echo $_POST['username'] ?? ''; ?>" placeholder="Username">

  <?php if($error_name): ?>
  <p style="color:red;"><?php echo $error_name; ?></p>
  <?php endif; ?>


  <input type="email" name="email" required
  value="<?php echo $_POST['email'] ?? ''; ?>" placeholder="Email">

  <?php if($error_email): ?> 
  <p style="color:red;"><?php echo $error_email; ?></p>
  <?php endif; ?>


   <input type="password" name="password" required
   value="<?php echo $_POST['password'] ?? ''; ?>" placeholder="password">

   <input type="text" name="phone" required
   value="<?php echo $_POST['phone'] ?? ''; ?>" placeholder="Phone">

  <p class="small">Your password must have at least 8 characters</p>
  <button type="submit">Continue</button>

  <?php if(!empty($error)): ?>
  <p style="color:red;"><?php echo $error; ?></p>
  <?php endif; ?>

  <?php if($error_password): ?>
  <p style="color:red;"><?php echo $error_password; ?></p>
  <?php endif; ?>
</form>

<div class="link">
  Already have an account? 
  <a href="login.html">Sign In</a>
</div>





</body>
</html>