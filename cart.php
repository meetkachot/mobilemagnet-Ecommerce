<?php
session_start();
error_reporting(0);


$user=$_SESSION['user'];

?>
<?php
include "connect.php";
?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Mobile Page</title>
  <style>
    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
      font-family: "Open Sans", sans-serif;
    }

    body {
      display: flex;
      flex-direction: column;
      align-items: center;
      justify-content: center;
      min-height: 100vh;
      background: #f5f5f5;
      padding: 20px;
    }

    .container {
      display: flex;
      flex-wrap: wrap;
      justify-content: space-between;
      /* Added space between items */
      gap: 40px;
      /* Increased gap for more space between containers */
      margin-top: 100px;
      /* Added space below navbar */
      max-width: 1200px;
    }

    /* button */

    .btn_buy {
      cursor: pointer;
      position: relative;
      padding: 10px 24px;
      font-size: 18px;
      color: rgb(193, 163, 98);
      border: 2px solid rgb(193, 163, 98);
      border-radius: 34px;
      background-color: transparent;
      font-weight: 600;
      transition: all 0.3s cubic-bezier(0.23, 1, 0.320, 1);
      overflow: hidden;
    }

    .btn_buy::before {
      content: '';
      position: absolute;
      inset: 0;
      margin: auto;
      width: 50px;

      border-radius: inherit;
      scale: 0;
      z-index: -1;
      background-color: rgb(193, 163, 98);
      transition: all 0.6s cubic-bezier(0.23, 1, 0.320, 1);
    }

    .btn_buy:hover::before {
      scale: 3;
    }

    .btn_buy:hover {
      color: #212121;
      scale: 1.1;
      box-shadow: 0 0px 20px rgba(193, 163, 98, 0.4);
    }

    .btn_buy:active {
      scale: 1;
    }

    .h {
      height: 50px;
    }

    .mt {
      margin-top: 10px;
    }

    /* button */
    .carttot {
      display: flex;
      justify-content: space-evenly;
      width: 500px;
    }

    .carttot div {
      width: 200px;
    }

    .Btn {
      width: 240px;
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
      margin-top: 30px;
    }

    .Btn::before {
      position: absolute;
      content: "PROCEED TO PURCHASE";
      color: rgb(0, 0, 0);
      display: flex;
      align-items: center;
      justify-content: center;
      width: 97%;
      height: 90%;
      border-radius: 8px;
      transition-duration: 1s;
      background-color: rgba(243, 195, 38, 0.84);
      background-size: 200%;
      font-weight: 800;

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
</head>

<body>

  <?php include 'nav.php'; ?>
  <div class="container" style="display: flex;align-items:flex-start;justify-content:center;background-color:#dadada;width:100%;padding:20px">
    <div class="container" style="display:flex;flex-direction:column;">

      <?php

      $sql = "SELECT * FROM `cart` where username='$user' ";
      $result = mysqli_query($conn, $sql);
      if ($r = mysqli_num_rows($result) > 0) {


        if ($result) {
          while ($row = mysqli_fetch_array($result)) {

      ?>
            <div style="display: flex; gap: 20px;font-size:1.5rem;">
              <div style="background-color: rebeccapurple;">
                <img src="<?php echo "admin/".$row['photo']; ?>" style="height:200px;" alt="Phone">
              </div>
              <div style="display:flex;justify-content:center;flex-direction:column;">
                <div>
                  <p>Name:<?php echo $row['p_name']; ?></p>
                </div>
                <div>
                  <p>price:<?php echo "&#8377;"." ".$row['price']; ?></p>
                </div>
                <div>
                  <p>Quantity:<?php echo $row['qty']; ?></p>
                </div>
                <div>
                  <p>Sub Total:<?php echo "&#8377;"." ".$row['subtot']; ?></p>
                </div>
                <div>
                  <a href="cart_remove.php?id=<?php echo $row['uid']; ?>"><img src="image/delete.png" height="50px"></a></div>
              </div>
            </div>


        <?php
            $itemtot = $itemtot + $row['subtot'];
            $charge=120;
            $dc = $itemtot + $charge;
          }
        }
        ?>

    </div>
    <div class="cart" style="font-size:1.5rem;width:400px; margin-top: 100px;">
      <div class="carttot">
        <div>
          <p>Items Total:</p>
        </div>
        <div>
          <p> <?php echo "&#8377;"." ".$itemtot; ?> </p>
        </div>
      </div>
      <div class="carttot">
        <div>
          <p>Delivery Charge:</p>
        </div>
        <div>
          <p><?php echo "&#8377;"." ".$charge; ?></p>
        </div>
      </div>
      <div class="carttot">
        <div>
          <p>Total:</p>
        </div>
        <div>
          <p> <?php echo "&#8377;"." ".$dc; ?></p>
        </div>
      </div>
      <div class="carttot">
        <div>
          <p>Promotion Aplied:</p>
        </div>
        <div>
          <p><?php echo "&#8377;"." ".$charge; ?></p>
        </div>
      </div>

      <hr style="border-top:2px black solid;">

      <div class="carttot">
        <div>
          <p>order Total:</p>
        </div>
        <div>
          <p><?php echo "&#8377;"." ".$itemtot; ?>0</p>
        </div>
      </div>
      <div>
        <center>
          <form action="payment.php" method="post">
          <button class="Btn" name="checkout">
          </form>
          </button>
        </center>

      </div>
    <?php } else { ?>
      <div style="margin-bottom: 70px;">
        <p id="msg"><a href="mobile.php" style="text-decoration: none ; color:black; ">OOPS... 🤭 LOOKS LIKE YOU FORGOT TO ADD ITEM IN THE CART. TAP HERE TO SEE LATEST SMART PHONES. </a></p>
      </div>
    <?php } ?>
    </div>
  </div>
</body>

</html>