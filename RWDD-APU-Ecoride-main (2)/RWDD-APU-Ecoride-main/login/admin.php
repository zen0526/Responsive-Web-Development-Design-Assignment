<?php 
ob_start();
session_start();
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8" />
<meta name="viewport" content="width=device-width, initial-scale=1.0" />
<title>Admin Login</title>
<style>
  * { margin: 0; padding: 0; box-sizing: border-box; }

nav{
position: fixed;
top: 0;  
width: 100%;   
display:flex;
justify-content:space-between;
align-items:center;
padding:20px 60px;
background:white;
box-shadow:0 2px 5px rgba(0,0,0,0.1);
z-index:1000;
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
    font-family: sans-serif;
    height: 100vh;
    display: flex;
  }

  .left {
    width: 35%;
    background: #1a4d2e; /* 纯深绿色，不要渐变 */
    display: flex;
    flex-direction: column;
    justify-content: center; /* 改为居中，视觉更平衡 */
    padding: 3rem;
    color: white;
    position: relative;
  }

  /* 装饰性的小元素 */
  .left::before {
    content: "";
    position: absolute;
    top: 40px;
    left: 40px;
    width: 50px;
    height: 4px;
    background: #00BC7D; /* 使用 Logo 的亮绿色作为点缀 */
  }

  .left h2 { 
    font-size: 2.2rem; /* 加大标题 */
    margin-bottom: 1.2rem; 
    font-weight: 700;
    line-height: 1.2;
  }

  .left p { 
    font-size: 1rem; 
    line-height: 1.6; 
    opacity: 0.9;
    margin-bottom: 1rem;
  }

  .left .features {
    margin-top: 2rem;
    list-style: none;
  }

  .left .features li {
    margin-bottom: 10px;
    font-size: 0.9rem;
    display: flex;
    align-items: center;
    gap: 10px;
  }

  /* 小勾选图标 */
  .left .features li::before {
    content: "✓";
    color: #00BC7D;
    font-weight: bold;
  }

  .right {
    flex: 1;
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 2rem;
    background: #fff;
  }

  .form-box { width: 100%; max-width: 320px; }

  .form-box h1 { font-size: 1.6rem; margin-bottom: 0.3rem; }
  .form-box p  { font-size: 0.82rem; color: #888; margin-bottom: 1.5rem; }

  label { display: block; font-size: 0.82rem; margin-bottom: 0.4rem; color: #333; }

  .field { margin-bottom: 1.1rem; }

  .input-wrap { position: relative; }

  input[type="email"],
  input[type="password"],
  input[type="text"] {
    width: 100%;
    padding: 0.6rem 2.2rem 0.6rem 0.75rem;
    background: #f0f0f0;
    border: 1px solid #e0e0e0;
    border-radius: 5px;
    font-size: 0.88rem;
    outline: none;
  }

  input:focus { border-color: #999; }

  .eye-btn {
    position: absolute; right: 0.6rem; top: 50%;
    transform: translateY(-50%);
    background: none; border: none; cursor: pointer; color: #999;
  }

  .row {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 1.3rem;
    font-size: 0.78rem;
  }

  .row label { margin: 0; display: flex; align-items: center; gap: 0.35rem; cursor: pointer; }
  .row a { color: #888; text-decoration: none; }
  .row a:hover { text-decoration: underline; }

  .btn {
    width: 100%;
    padding: 0.65rem;
    background: #6b6b6b;
    color: white;
    border: none;
    border-radius: 5px;
    font-size: 0.88rem;
    cursor: pointer;
    transition: background 0.2s;
  }

  .btn:hover { background: #4a4a4a; }

  @media (max-width: 600px) {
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
    .left { display: none; }
    body { justify-content: center; align-items: center; }
  }
</style>
</head>
<body>
  <nav>

<div class="logo"><svg width="119"  viewBox="0 15 119 34" fill="none" xmlns="http://www.w3.org/2000/svg">
<path d="M0 26C0 20.4772 4.47715 16 10 16H22C27.5228 16 32 20.4772 32 26V38C32 43.5228 27.5228 48 22 48H10C4.47715 48 0 43.5228 0 38V26Z" fill="#00BC7D"/>
<path d="M21.8337 36.1668H23.5003C24.0003 36.1668 24.3337 35.8335 24.3337 35.3335V32.8335C24.3337 32.0835 23.7503 31.4168 23.0837 31.2502C21.5837 30.8335 19.3337 30.3335 19.3337 30.3335C19.3337 30.3335 18.2503 29.1668 17.5003 28.4168C17.0837 28.0835 16.5837 27.8335 16.0003 27.8335H10.167C9.66699 27.8335 9.25033 28.1668 9.00033 28.5835L7.83366 31.0002C7.72331 31.322 7.66699 31.6599 7.66699 32.0002V35.3335C7.66699 35.8335 8.00033 36.1668 8.50033 36.1668H10.167" fill="white"/>
<path d="M21.8337 36.1668H23.5003C24.0003 36.1668 24.3337 35.8335 24.3337 35.3335V32.8335C24.3337 32.0835 23.7503 31.4168 23.0837 31.2502C21.5837 30.8335 19.3337 30.3335 19.3337 30.3335C19.3337 30.3335 18.2503 29.1668 17.5003 28.4168C17.0837 28.0835 16.5837 27.8335 16.0003 27.8335H10.167C9.66699 27.8335 9.25033 28.1668 9.00033 28.5835L7.83366 31.0002C7.72331 31.322 7.66699 31.6599 7.66699 32.0002V35.3335C7.66699 35.8335 8.00033 36.1668 8.50033 36.1668H10.167" stroke="white" stroke-width="1.66667" stroke-linecap="round" stroke-linejoin="round"/>
<path d="M11.8337 37.8333C12.7541 37.8333 13.5003 37.0871 13.5003 36.1667C13.5003 35.2462 12.7541 34.5 11.8337 34.5C10.9132 34.5 10.167 35.2462 10.167 36.1667C10.167 37.0871 10.9132 37.8333 11.8337 37.8333Z" fill="white" stroke="white" stroke-width="1.66667" stroke-linecap="round" stroke-linejoin="round"/>
<path d="M13.5 36.1665H18.5H13.5Z" fill="white"/>
<path d="M13.5 36.1665H18.5" stroke="white" stroke-width="1.66667" stroke-linecap="round" stroke-linejoin="round"/>
<path d="M20.1667 37.8333C21.0871 37.8333 21.8333 37.0871 21.8333 36.1667C21.8333 35.2462 21.0871 34.5 20.1667 34.5C19.2462 34.5 18.5 35.2462 18.5 36.1667C18.5 37.0871 19.2462 37.8333 20.1667 37.8333Z" fill="white" stroke="white" stroke-width="1.66667" stroke-linecap="round" stroke-linejoin="round"/>
<path d="M41.2642 37.7998V23.2543H51.0653V25.7899H44.3395V29.2558H50.5611V31.7913H44.3395V35.2643H51.0938V37.7998H41.2642ZM57.8825 38.0129C56.765 38.0129 55.8039 37.7761 54.9989 37.3026C54.1987 36.8244 53.5832 36.1615 53.1523 35.314C52.7262 34.4665 52.5131 33.4911 52.5131 32.3879C52.5131 31.2704 52.7286 30.2903 53.1594 29.4475C53.5951 28.6 54.2129 27.9395 55.0131 27.466C55.8133 26.9878 56.765 26.7487 57.8683 26.7487C58.82 26.7487 59.6533 26.9215 60.3683 27.2671C61.0832 27.6128 61.649 28.0981 62.0657 28.7231C62.4824 29.3481 62.712 30.082 62.7546 30.9248H59.8995C59.819 30.3803 59.6059 29.9423 59.2603 29.6109C58.9194 29.2747 58.4719 29.1066 57.918 29.1066C57.4492 29.1066 57.0397 29.2345 56.6893 29.4901C56.3436 29.7411 56.0737 30.108 55.8796 30.591C55.6855 31.074 55.5884 31.6587 55.5884 32.3453C55.5884 33.0413 55.6831 33.6331 55.8725 34.1208C56.0666 34.6085 56.3389 34.9802 56.6893 35.2359C57.0397 35.4916 57.4492 35.6194 57.918 35.6194C58.2636 35.6194 58.5737 35.5484 58.8484 35.4063C59.1277 35.2643 59.3574 35.0583 59.5373 34.7884C59.7219 34.5138 59.8427 34.1847 59.8995 33.8012H62.7546C62.7073 34.6346 62.48 35.3685 62.0728 36.0029C61.6703 36.6327 61.114 37.1251 60.4038 37.4802C59.6935 37.8353 58.8531 38.0129 57.8825 38.0129ZM69.1207 38.0129C68.0175 38.0129 67.0634 37.7785 66.2585 37.3097C65.4583 36.8363 64.8404 36.1781 64.4048 35.3353C63.9692 34.4878 63.7514 33.5053 63.7514 32.3879C63.7514 31.261 63.9692 30.2761 64.4048 29.4333C64.8404 28.5858 65.4583 27.9276 66.2585 27.4589C67.0634 26.9854 68.0175 26.7487 69.1207 26.7487C70.224 26.7487 71.1757 26.9854 71.9759 27.4589C72.7808 27.9276 73.401 28.5858 73.8366 29.4333C74.2723 30.2761 74.4901 31.261 74.4901 32.3879C74.4901 33.5053 74.2723 34.4878 73.8366 35.3353C73.401 36.1781 72.7808 36.8363 71.9759 37.3097C71.1757 37.7785 70.224 38.0129 69.1207 38.0129ZM69.1349 35.6691C69.6368 35.6691 70.0559 35.5271 70.392 35.243C70.7282 34.9542 70.9815 34.5612 71.152 34.064C71.3272 33.5668 71.4148 33.001 71.4148 32.3666C71.4148 31.7321 71.3272 31.1663 71.152 30.6691C70.9815 30.172 70.7282 29.779 70.392 29.4901C70.0559 29.2013 69.6368 29.0569 69.1349 29.0569C68.6283 29.0569 68.2022 29.2013 67.8565 29.4901C67.5156 29.779 67.2576 30.172 67.0824 30.6691C66.9119 31.1663 66.8267 31.7321 66.8267 32.3666C66.8267 33.001 66.9119 33.5668 67.0824 34.064C67.2576 34.5612 67.5156 34.9542 67.8565 35.243C68.2022 35.5271 68.6283 35.6691 69.1349 35.6691ZM76.0142 37.7998V23.2543H81.7528C82.8513 23.2543 83.7888 23.4508 84.5653 23.8438C85.3466 24.2321 85.9408 24.7837 86.348 25.4987C86.7599 26.2089 86.9659 27.0446 86.9659 28.0058C86.9659 28.9717 86.7576 29.8026 86.3409 30.4987C85.9242 31.19 85.3205 31.7203 84.5298 32.0896C83.7438 32.4589 82.7921 32.6436 81.6747 32.6436H77.8324V30.172H81.1776C81.7647 30.172 82.2524 30.0915 82.6406 29.9305C83.0289 29.7695 83.3177 29.528 83.5071 29.2061C83.7012 28.8841 83.7983 28.484 83.7983 28.0058C83.7983 27.5228 83.7012 27.1156 83.5071 26.7842C83.3177 26.4527 83.0265 26.2018 82.6335 26.0313C82.2453 25.8561 81.7552 25.7686 81.1634 25.7686H79.0895V37.7998H76.0142ZM83.8693 31.1805L87.4844 37.7998H84.0895L80.5526 31.1805H83.8693ZM88.5824 37.7998V26.8907H91.608V37.7998H88.5824ZM90.1023 25.4845C89.6525 25.4845 89.2666 25.3353 88.9446 25.037C88.6274 24.734 88.4688 24.3718 88.4688 23.9504C88.4688 23.5337 88.6274 23.1762 88.9446 22.8779C89.2666 22.5749 89.6525 22.4234 90.1023 22.4234C90.5521 22.4234 90.9356 22.5749 91.2528 22.8779C91.5748 23.1762 91.7358 23.5337 91.7358 23.9504C91.7358 24.3718 91.5748 24.734 91.2528 25.037C90.9356 25.3353 90.5521 25.4845 90.1023 25.4845ZM97.5515 37.9774C96.7229 37.9774 95.9724 37.7643 95.3001 37.3382C94.6325 36.9073 94.1022 36.2752 93.7092 35.4419C93.3209 34.6038 93.1268 33.5763 93.1268 32.3595C93.1268 31.1095 93.328 30.0702 93.7305 29.2416C94.1329 28.4082 94.668 27.7856 95.3356 27.3737C96.0079 26.957 96.7442 26.7487 97.5444 26.7487C98.1552 26.7487 98.6642 26.8528 99.0714 27.0612C99.4833 27.2648 99.8147 27.5204 100.066 27.8282C100.321 28.1312 100.516 28.4295 100.648 28.7231H100.74V23.2543H103.759V37.7998H100.776V36.0526H100.648C100.506 36.3557 100.305 36.6563 100.044 36.9546C99.7887 37.2482 99.4549 37.492 99.043 37.6862C98.6358 37.8803 98.1386 37.9774 97.5515 37.9774ZM98.5103 35.5697C98.998 35.5697 99.4099 35.4371 99.7461 35.172C100.087 34.9021 100.347 34.5257 100.527 34.0427C100.712 33.5597 100.804 32.9939 100.804 32.3453C100.804 31.6966 100.714 31.1331 100.534 30.6549C100.355 30.1767 100.094 29.8074 99.7532 29.547C99.4123 29.2865 98.998 29.1563 98.5103 29.1563C98.0131 29.1563 97.5941 29.2913 97.2532 29.5612C96.9123 29.8311 96.6542 30.2051 96.479 30.6833C96.3039 31.1615 96.2163 31.7155 96.2163 32.3453C96.2163 32.9797 96.3039 33.5408 96.479 34.0285C96.659 34.5115 96.917 34.8902 97.2532 35.1649C97.5941 35.4347 98.0131 35.5697 98.5103 35.5697ZM110.718 38.0129C109.596 38.0129 108.63 37.7856 107.82 37.3311C107.015 36.8718 106.395 36.2231 105.96 35.385C105.524 34.5422 105.306 33.5455 105.306 32.395C105.306 31.2728 105.524 30.288 105.96 29.4404C106.395 28.5929 107.008 27.9324 107.799 27.4589C108.594 26.9854 109.527 26.7487 110.597 26.7487C111.317 26.7487 111.987 26.8647 112.607 27.0967C113.232 27.324 113.777 27.6672 114.241 28.1265C114.71 28.5858 115.074 29.1634 115.335 29.8595C115.595 30.5508 115.725 31.3604 115.725 32.2884V33.1194H106.513V31.2444H112.877C112.877 30.8088 112.782 30.4229 112.593 30.0867C112.404 29.7506 112.141 29.4878 111.805 29.2984C111.473 29.1043 111.087 29.0072 110.647 29.0072C110.188 29.0072 109.781 29.1137 109.425 29.3268C109.075 29.5351 108.8 29.8168 108.602 30.172C108.403 30.5223 108.301 30.913 108.296 31.3438V33.1265C108.296 33.6663 108.396 34.1327 108.594 34.5257C108.798 34.9186 109.085 35.2217 109.454 35.4347C109.823 35.6478 110.261 35.7544 110.768 35.7544C111.104 35.7544 111.412 35.707 111.691 35.6123C111.97 35.5176 112.21 35.3756 112.408 35.1862C112.607 34.9968 112.759 34.7648 112.863 34.4901L115.661 34.6748C115.519 35.3472 115.228 35.9343 114.788 36.4362C114.352 36.9333 113.789 37.3216 113.097 37.6009C112.411 37.8756 111.618 38.0129 110.718 38.0129Z" fill="#1D293D"/>
</svg></div>

<div class="nav-links">

<a href="index.html">Home</a>
<a href="login.html">Login</a>
<a href="register.html">Register</a>
<a href="admin.php">Admin</a>

</div>

</nav>


  <?php
// session_start();

$error = "";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email = $_POST['email'];
    $password = $_POST['password'];
    }
    // 固定 admin
    $admin_email = "admin@gmail.com";
    $admin_pass = "123456";

    if ($email === $admin_email && $password === $admin_pass) {

        $_SESSION['admin'] = $email;

        header("Location: ../Admin/Admin_Dashboard.php");
        exit();

    } else {
        $error = "Invalid admin login!";
    }
}
?>





  <div class="left">
    <h2>Admin Portal<br>Control Center</h2>
    <p>Welcome back to the admin panel. Please log in using your administrator credentials to ensure the security and efficient operation of the system.</p>
    
    <ul class="features">
      <li>Real-time data monitoring</li>
      <li>User permissions management</li>
      <li>System Security Audit</li>
      <li>24/7 technical support</li>
    </ul>
  </div>

  <div class="right">
    <div class="form-box">
      <h1>Login for Admin</h1>
      <p>Welcome back! please enter your detail</p>



      <form method="POST" action="">
      <div class="field">
        <label for="email">Email</label>
        <div class="input-wrap">
          <input type="email" name="email" autocomplete="email" />
        </div>
      </div>

      <div class="field">
        <label for="password">Password</label>
        <div class="input-wrap">
          <input type="password" name="password" autocomplete="current-password" />
          <button class="eye-btn" onclick="togglePw()" aria-label="Toggle password">
            <svg name="eye-icon" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
              <path d="M17.94 17.94A10.07 10.07 0 0112 20c-7 0-11-8-11-8a18.45 18.45 0 015.06-5.94"/>
              <path d="M9.9 4.24A9.12 9.12 0 0112 4c7 0 11 8 11 8a18.5 18.5 0 01-2.16 3.19"/>
              <line x1="1" y1="1" x2="23" y2="23"/>
            </svg>
          </button>
        </div>
      </div>

      <!-- <div class="row">
        <label><input type="checkbox" /> Remember Me</label>
        <a href="#">Forgot Password?</a>
      </div> -->

      <button class="btn">Sign In</button>
      </form>
    </div>
  </div>

<script>
  function togglePw() {
    const inp = document.getElementById('password');
    inp.type = inp.type === 'password' ? 'text' : 'password';
  }
</script>
</body>
</html>