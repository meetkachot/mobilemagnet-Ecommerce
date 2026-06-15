<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Sign-Up Form</title>
  <style>
    /* Reset default margin and padding */
    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
      font-family: "Open Sans", sans-serif;
      color: #ffd277;
    }

    /* Centering the sign-up form */
    body {
      display: flex;
      align-items: center;
      justify-content: center;
      min-height: auto;
      background: url("image/login-hero-bg.jpg"), #000;
      background-position: center;
      background-size: cover;
    }

    /* Styling for the form container */
    .wrapper {
      width: 400px;
      padding: 30px;
      text-align: center;
      border-radius: 8px;
      border: 1px solid rgba(255, 255, 255, 0.5);
      backdrop-filter: blur(8px);
      -webkit-backdrop-filter: blur(8px);
    }

    form {
      display: flex;
      flex-direction: column;
    }

    h2 {
      font-size: 2rem;
      margin-bottom: 20px;
      color: #fff;
    }

    /* Input fields styling */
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
    }

    .input-field input:focus~label,
    .input-field input:valid~label {
      font-size: 0.8rem;
      top: 10px;
      transform: translateY(-120%);
    }

    /* Password visibility toggle */
    .input-field .eye {
      position: absolute;
      right: 10px;
      top: 50%;
      transform: translateY(-50%);
      cursor: pointer;
    }

    /* Button styling */
    .Btn {
      width: 140px;
      height: 40px;
      border: none;
      border-radius: 10px;
      background: linear-gradient(to right, #77530a, #ffd277, #77530a, #77530a, #ffd277, #77530a);
      background-size: 250%;
      background-position: left;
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
      content: "SIGN UP";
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

    /* Back to Login link */
    .back-to-login {
      margin-top: 20px;
    }

    .back-to-login a {
      text-decoration: none;
    }

    .back-to-login a:hover {
      text-decoration: underline;
    }

    h2 {
      color: #ffd277;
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

    
  </script>
</head>

<body>
  <?php
  include 'nav.php';
  ?>
  <div class="wrapper" style="margin-top:100px;margin-bottom:100px;">
    <h2>Sign Up</h2>
    <form id="signup-form" action="signup.php" method="post">
      <div class="input-field">
        <input type="text" required name="username">
        <label>Username</label>
      </div>
      <div class="input-field">
        <input type="tel" required name="mo">
        <label>Mobile Number</label>
      </div>
      <div class="input-field" >
        <input type="email" required name="email">
        <label>Email ID</label>
      </div>
      <div class="input-field">
        <input type="text" required name="add">
        <label>Full address with Pincode</label>
      </div>
      <div class="input-field">
        <input type="password" id="set-password" required name="pass">
        <label>Set Password</label>
        <span class="eye" onclick="togglePassword('set-password')">👁️</span>
      </div>
      <div class="input-field">
        <input type="password" id="confirm-password" required name="con_pass">
        <label>Confirm Password</label>
        <span class="eye" onclick="togglePassword('confirm-password')">👁️</span>
      </div>
      <center>
       
        <button type="submit" class="Btn" name="signup">CLEAR</button>
      </center>
    </form>
    <!-- Back to Login link -->
    <div class="back-to-login">
      <p><a href="login.php">Back to Login</a></p>
    </div>
  </div>
</body>

</html>
<?php
if (isset($_POST['signup'])) {
  // echo "<script>alert('done');</script>";
  include 'connect.php';
  $username = $_POST['username'];
  $mobile = $_POST['mo'];
  $add = $_POST['add'];
  $email = $_POST['email'];

  $pass = $_POST['pass'];
  $cpass = $_POST['con_pass'];

  if($pass == $cpass) {
    $sql1 =  "INSERT INTO `user_table`(`username`, `mobileno`, `emailid`, `password`, `address`) VALUES ('$username','$mobile','$email','$pass','$add')";
  
  $result1 = mysqli_query($conn, $sql1);


  if ($result1) {

    echo '<script>window.location.href = "login.php";</script>';
  }
  } else {
    echo "<script>alert('Password and Confirm password not match');</script>";
  }
 
}

?>