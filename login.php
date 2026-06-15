

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title> Login Form</title>
  <style>
    /* Reset default margin and padding */
    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
      font-family: "Open Sans", sans-serif;
      color: #ffd277;
    }
    /* Centering the login form */
    body {
      display: flex;
      align-items: center;
      justify-content: center;
      min-height: 100vh;
      background: url("image/login-hero-bg.jpg"), #000;
      background-position: center;
      background-size: cover;
    }
    /*  effect wrapper */
    .wrapper {
      width: 400px;
      padding: 30px;
      text-align: center;
      border-radius: 8px;
      border: 1px solid rgba(255, 255, 255, 0.5);
      backdrop-filter: blur(8px);
      -webkit-backdrop-filter: blur(8px);
    }
    /* Form styling */
    form {
      display: flex;
      flex-direction: column;
    }
    h2 {
      font-size: 2rem;
      margin-bottom: 20px;
      color: #fff;
    }
    /* Input fields */
    .input-field {
      position: relative;
      border-bottom: 2px solid #ccc;
      margin: 15px 0;
    }
    .input-field label {
      position: absolute;
      top: 50%;
      left: 0;
      transform: translateY(-50%);
      color: #ffd277;
      font-size: 16px;
      pointer-events: none;
      transition: 0.15s ease;
    }
    .input-field input {
      width: 100%;
      height: 40px;
      background: transparent;
      border: none;
      outline: none;
      font-size: 16px;
      color: #ffd277;
    }
    .input-field input:focus ~ label,
    .input-field input:valid ~ label {
      font-size: 0.8rem;
      top: 10px;
      transform: translateY(-120%);
    }
    /* Remember me and forgot password section */
    .forget {
      display: flex;
      justify-content: space-between;
      margin: 25px 0 35px;
      color: #ffd277;
    }
    /* #remember {
      accent-color: #fff;
    } */
    .forget label {
      display: flex;
      align-items: center;
    }
    .forget label p {
      margin-left: 8px;
    }
    /* Links styling */
    .wrapper a {
        color: #ffd277;
      text-decoration: none;
    }
    .wrapper a:hover {
      text-decoration: underline;
    }
    /* Button styling */
    
.Btn {
  width: 140px;
  height: 40px;
  border: none;
  border-radius: 10px;
  background: linear-gradient(to right,#77530a,#ffd277,#77530a,#77530a,#ffd277,#77530a);
  background-size: 250%;
  background-position: left;
  color: #ffd277;
  position: relative;
  display: flex;
  align-items: center;
  justify-content: center;
  cursor: pointer;
  transition-duration: 1s;
  overflow: hidden;
}

.Btn::before {
  position: absolute;
  content: "LOGIN";
  color: #ffd277;
  display: flex;
  align-items: center;
  justify-content: center;
  width: 97%;
  height: 90%;
  border-radius: 8px;
  transition-duration: 1s;
  background-color: rgba(0, 0, 0, 0.842);
  background-size: 200%;
}

.Btn:hover {
  background-position: right;
  transition-duration: 1s;
}

.Btn:hover::before {
  background-position: right;
  transition-duration: 1s;
}

.Btn:active {
  transform: scale(0.95);
}
    /* Register section */
    .register {
      text-align: center;
      margin-top: 30px;
      /* color: #fff; */
    }
    h2{
        color: #ffd277;     
    }
    .input-field .eye {
      position: absolute;
      right: 10px;
      top: 50%;
      transform: translateY(-50%);
      cursor: pointer;
    }
  </style>
  <script>
    function togglePassword(id) {
      var input = document.getElementById(id);
      if (input.type === "password") {
        input.type = "text";
      } else {
        input.type = "password";
      }
    }
    function clearFields() {
      document.getElementById("login-form").reset();
    }
  </script>
</head>
<body>
<?php
include 'nav.php';
?>
  <div class="wrapper" style="margin-top:100px;margin-bottom:100px;">
    <form action="login.php" id="login-form" method="post">
      <h2>Login</h2>
      <!-- Email input field -->
      <div class="input-field">
        <input type="text" required name="username">
        <label>Enter your email</label>
      </div>
      <!-- Password input field -->
      <div class="input-field" >
        <input type="password" name="password" id="enter-password" required>
        <label>Enter your password</label>
        <span class="eye" onclick="togglePassword('enter-password')">👁️</span>
      </div>
      <!-- Remember me and forgot password section -->
      <div class="forget">
        <label for="remember">
          <!-- <input type="checkbox" id="remember"> -->
          <p>
            <!-- Remember me -->
        </p>
        </label>
        <a href="change_Password.php">Change password?</a>
        <a href="alogin.php">Admin Login</a>
      </div>
      <!-- Login button -->
      
       <center>
<button class="Btn" name="login">
</button>

      <!-- Register link -->
      <div class="register">
      <a href="signup.php"><p>Don't have an account? Register</p></a>
      </div>
      </center>
    </form>
  </div>
</body>
</html>

<?php

if(isset($_POST['login']))
{
    include 'connect.php';
    $sql1 = "SELECT * FROM `user_table` ";
    $result1 = mysqli_query($conn, $sql1);
  $user=$_POST["username"];
  $pass=$_POST["password"];

    while ($row = mysqli_fetch_array($result1)) {
    if($user==$row['emailid'] && $pass==$row['password'])
    {
      
       $_SESSION['user']=$row['emailid'];
       
       $_SESSION['login']=true;

        // header("location:menu.php");
           
         echo '<script>window.location.href = "index.php";</script>';
      
    }
  
    }
  
    
}

?>