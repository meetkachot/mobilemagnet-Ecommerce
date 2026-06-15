<?php

$id = $_GET['id'];
?>
<?php
session_start();
error_reporting(0);

if(!$_SESSION['user'])
{
  header("location:login.php");
}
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

        .phone-card {
            background: #fff;
            padding: 15px;
            border-radius: 8px;
            text-align: center;
            width: 250px;
            /* Adjusted width for 4 items per row */
            height: 450px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        }

        .phone-card img {
            width: 100%;
            height: 70%;
            /* Adjusted height for image */
            border-radius: 8px;
        }

        .phone-card h3,
        .phone-card p {
            margin-top: 10px;
            color: #333;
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
        .content{
            display: flex;
            flex-direction: column;
            align-items:center;
            justify-content: space-around;
        }
        .spc{
            display: flex;
            gap: 25px;
            flex-direction: column;
        }
    </style>
</head>

<body>
    <?php include 'nav.php'; ?>
    <div class="container" style="display: flex;flex-direction:column;">

        <?php

        $sql = "SELECT * FROM `product_master` where pid='$id' ";
        $result = mysqli_query($conn, $sql);
        if ($result) {
            while ($row = mysqli_fetch_array($result)) {

        ?>
        <form action="order_send.php" method="get">
                <div style="display: flex; gap: 20px;">
                    <div class="photo">
                        <img src="<?php echo "admin/".$row['photo']; ?>" height="500px">
                    </div>
                    <div class="content" >
                        <div class="spc">
                            <h1>Name:<?php echo $row['p_name']; ?></h1>
                            <h3>Specificatin:<?php echo $row['spc']; ?></h3>
                            <h3>Price:<?php echo $row['price']; ?></h3>
                        </div>
                        <div style="margin-bottom:30px">
                        <input type="text" hidden name="user" value="<?php echo $user; ?>">
                        <input type="text" hidden name="id" value="<?php echo $row['pid']; ?>">
                            Quantity:<input class="btn_buy h mt" type="number" min="1" max="10" name="qty" value="1"><br>
                            <button name="cart" class="btn_buy h mt" ><img src="image/cart.png" style="height: 20px;"></button>
                            <button name="buy" type="submit" class="btn_buy h">Buy now</button>
                        </div>

                    </div>
                </div>
                </form>
        <?php }
        } ?>
    </div>
</body>

</html>