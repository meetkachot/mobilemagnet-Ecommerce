<?php

session_start();
error_reporting(0);


$user=$_SESSION['user'];
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Orders</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }

        body {
            background-color: #f4f4f4;
        }

        nav {
            display: flex;
            justify-content: space-between;
            align-items: center;
            background: #333;
            padding: 15px;
            color: white;
        }

        nav .logo {
            font-size: 20px;
            font-weight: bold;
        }

        nav ul {
            list-style: none;
            display: flex;
            gap: 15px;
        }

        nav ul li {
            display: inline;
        }

        nav ul li a {
            color: white;
            text-decoration: none;
        }

        .search-box {
            display: flex;
            gap: 5px;
        }

        .search-box input {
            padding: 5px;
        }

        .container {
            width: 80%;
            margin: 20px auto;
            background: white;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0px 0px 10px rgba(0, 0, 0, 0.1);
        }

        h2 {
            margin-bottom: 15px;
        }

        .order {
            display: flex;
            align-items: center;
            background: #fff;
            padding: 15px;
            margin-bottom: 10px;
            border-radius: 8px;
            box-shadow: 0px 0px 5px rgba(0, 0, 0, 0.1);
            position: relative;
        }

        .order img {
            width: 200px;
            height: 200px;
            object-fit: cover;
            border-radius: 5px;
            margin-right: 15px;
        }

        .order-info {
            flex-grow: 1;
            font-size: 1.5rem;
            display: flex;
            flex-direction: column;
            gap: 10px;
            /* Adds spacing between each detail */
        }

        .order-date {
            position: absolute;
            top: 15px;
            right: 15px;
            font-size: 14px;
            color: gray;
        }

        .view-receipt {
            color: blue;
            text-decoration: underline;
            cursor: pointer;
        }
    </style>
</head>

<body>
    <?php include 'nav.php';
    $orderid=$_GET['ooderid'];
    ?>


    <div class="container" style="margin-top: 100px;">
        <h2>My Orders <?php echo $orderid; ?></h2>
        <?php
        include 'connect.php';
        $sql = "SELECT * FROM `invoice_table` WHERE emailid='$user' and onumber='$orderid'";
        $result = mysqli_query($conn, $sql);



        if ($result) {
            while ($row = mysqli_fetch_array($result)) {
        ?>
                <div class="order">
                    <img src="<?php echo "admin/".$row['photo']; ?>" alt="Product Image">
                    <div class="order-info">
                        <strong><?php echo $row['productname']; ?></strong>
                        <span>Delivered on: <b><?php echo  date("d-m-Y", strtotime($row['deliverydate']));?></b></span>
                        <span>Price: <b><?php echo "&#8377;"." ".$row['price']; ?></b></span>
                        <span>Quantity: <b><?php echo $row['quantity']; ?></b></span>
                        
                    </div>
                    <div class="order-date">
                        Order ID: <?php echo $_GET['ooderid']; ?>
                    </div>
                    
                </div>
        <?php
            }
        }
        ?>


    </div>

</body>

</html>