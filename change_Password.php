<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Change Password</title>
  <style>
    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
      font-family: "Open Sans", sans-serif;
      color: #ffd277;
    }

    body {
      display: flex;
      align-items: center;
      justify-content: center;
      min-height: 100vh;
      background: url("image/login-hero-bg.jpg"), #000;
      background-position: center;
      background-size: cover;
    }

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
      color: #ffd277;
    }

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

    .input-field .eye {
      position: absolute;
      right: 10px;
      top: 50%;
      transform: translateY(-50%);
      cursor: pointer;
    }

    .Btn {
      width: 140px;
      height: 40px;
      border: none;
      border-radius: 10px;
      background: linear-gradient(to right, #77530a, #ffd277, #77530a, #77530a, #ffd277, #77530a);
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
      content: "Change Password";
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
  <?php include 'nav.php'; ?>
  <div class="wrapper">
    <form action="change_password.php" method="post">
      <h2>Change Password</h2>
      <div class="input-field">
        <input type="email" required name="email">
        <label>Enter your Email</label>
      </div>
      <div class="input-field">
        <input type="password" name="old_password" id="old-password" required>
        <label>Enter Previous Password</label>
        <span class="eye" onclick="togglePassword('old-password')">👁️</span>
      </div>
      <div class="input-field">
        <input type="password" name="new_password" id="new-password" required>
        <label>Enter New Password</label>
        <span class="eye" onclick="togglePassword('new-password')">👁️</span>
      </div>
      <div class="input-field">
        <input type="password" name="confirm_password" id="confirm-password" required>
        <label>Re-enter New Password</label>
        <span class="eye" onclick="togglePassword('confirm-password')">👁️</span>
      </div>
      <center>
        <button class="Btn" type="submit" name="change_password"></button>
      </center>
    </form>
  </div>
</body>

</html>

<?php
if (isset($_POST['change_password'])) {

  include 'connect.php';
  $opass = $_POST['old_password'];

  $email = $_POST['email'];

  $pass = $_POST['new_password'];
  $cpass = $_POST['confirm_password'];

  if ($pass == $cpass) {

    $sql = "select * from user_table where emailid='$email' and password='$opass'";
    $result=mysqli_query($conn,$sql);
    if($result)
    {
  
      // echo "<script>alert('done');</script>";
    $sql1 =  "UPDATE `user_table` SET `password`='$pass' WHERE `emailid`='$email'";

    $result1 = mysqli_query($conn, $sql1);
    if ($result1) {

      echo '<script>window.location.href = "login.php";</script>';
    }

    }
  
  } else {
    echo "<script>alert('Password and Confirm password not match');</script>";
  }
}

?>