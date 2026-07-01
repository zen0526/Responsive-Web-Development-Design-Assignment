<?php 
ob_start();
session_start();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>passenger_login</title>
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
    margin-left: 0;      /* 默认靠左 */
    /* 或者更靠左 */
    margin-left: -90px;  /* 负值往左移 */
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




        body {
            margin: 0;
            padding: 0;
            font-family: Arial, sans-serif;
            background-color: #b0b0b0; 
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
        }

        .login-container {
            background-color: #fff;
            padding: 40px;
            border-radius: 10px;
            width: 350px;
            box-shadow: 0 4px 10px rgba(0,0,0,0.1);
            text-align: center;
        }

        .login-container h1 {
            margin-bottom: 10px;
            font-size: 24px;
            color: #1b2a4d;
        }

        .login-container p {
            margin-bottom: 20px;
            color: #555;
        }

        .login-container input[type="text"],
        .login-container input[type="password"] {
            width: 100%;
            padding: 12px;
            margin: 10px 0;
            border: 1px solid #ccc;
            border-radius: 5px;
            box-sizing: border-box;
        }

        .login-container .options {
            display: flex;
            justify-content: space-between;
            align-items: center;
            font-size: 14px;
            margin-bottom: 20px;
        }

        .login-container .options label {
            display: flex;
            align-items: center;
            gap: 5px;
        }

        .login-container button {
            width: 100%;
            padding: 12px;
            background-color: #555;
            color: #fff;
            border: none;
            border-radius: 5px;
            font-size: 16px;
            cursor: pointer;
        }

        .login-container button:hover {
            background-color: #333;
        }

        .login-container .register {
            margin-top: 15px;
            font-size: 14px;
        }

        .login-container .register a {
            color: #555;
            text-decoration: none;
            font-weight: bold;
        }

        .login-container .register a:hover {
            text-decoration: underline;
        }

        .logo {
            font-size: 28px;
            font-weight: bold;
            margin-bottom: 20px;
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


.error{
    color:red;
    text-align:center;
    margin:10px 0;
}
    </style>
</head>
<body>
     
<body>



<?php
$conn = new mysqli("localhost", "root", "", "apu eco_ride");
if ($conn->connect_error) die("Connection failed: " . $conn->connect_error);
$conn->set_charset("utf8");
$error = "";
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = $_POST['username'];
    $password = $_POST['password'];
    $remember = isset($_POST['remember']);

    // 查询用户
    $stmt = $conn->prepare("SELECT passengers_id, passengers_password, passengers_status FROM passengers WHERE passengers_name=?");
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $stmt->store_result();

    if ($stmt->num_rows == 1) {
        $stmt->bind_result($db_id, $db_password, $status);
        $stmt->fetch();

        if (strtolower($status) !== "active") {
            echo '<p style="color:red;">Your account is not active.</p>';
        } elseif ($password === $db_password) {
            // 登录成功
            $_SESSION['passengers_name'] = $username;
            $_SESSION['passengers_id'] = $db_id;

            // 处理记住我
            if ($remember) {
                setcookie("passengers_name", $username, time() + (7*24*60*60), "/");
            }

            header("Location: ../passengers/homepage.php");
            exit;
            
        } else {
            $error = "Incorrect password.";
        }
    } else {
        $error = "Username not found.";
    }

    $stmt->close();
}
$conn->close();
?>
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






    <div class="login-container">
        <!-- <div class="logo">loge.jpeg</div> -->
        <div class="logo">
        <picture>
        <!-- <source srcset="loge.jpeg" type="image/jpeg">
        <img src="loge.jpeg" alt="Logo" width="auto" height="auto"> -->
        <img src="Logo - EcoRide.svg" alt="Logo" width="300" height="60">
        <!-- <picture src="loge.jpeg" width="auto" height="auto"></picture> -->
     </div>
        <h1>Welcome Back!</h1>
        <!-- dndbnie jfipsss -->
        <p>Please sign in your passenger's account </p>

        <form action="#" method="post" action="passenger_login.php">
            <input type="text" name="username" placeholder="Username" required>
             <?php if($error == "Username not found."): ?>
              <p class="error" style="color:red;"><?php echo $error; ?></p>
               <?php endif; ?>

            <input type="password" name="password" placeholder="Password" required minlength="8">
            <?php if($error == "Incorrect password."): ?>
      <p class="error" style="color:red;"><?php echo $error; ?></p>
      <?php endif; ?>


            <p class="error" id="errorMsg"></p>

            <!-- <div class="options">
                <label><input type="checkbox" name="remember"> Remember Me</label>
                <a href="#">Forgot Password?</a>
            </div> -->

            <button type="submit">Continue</button>
        </form>

        <div class="register">
            Don't have an account? <a href="register.html">Register</a>
        </div>
    </div>



    <script>
let errorCount = 0;

document.getElementById("loginForm").addEventListener("submit", function(e){
    let username = this.username.value.trim();
    let password = this.password.value.trim();
    let error = "";

    if(username === "") error = "username cannot be empty";
    else if(password.length < 8) error = "Password must be at least 8 characters";

    if(error !== "") {
        e.preventDefault();
        errorCount++;
        document.getElementById("errorMsg").textContent = `${error} (Attempt: ${errorCount})`;
    }
});
</script>



</body>
</html>
   