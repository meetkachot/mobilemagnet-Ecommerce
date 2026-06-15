<?php include 'connect.php';
$orderid = $_GET['orderid'];
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>admin order</title>
    <style>
        .btn1 {
            display: flex;
            gap: 20px;
        }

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
            margin-top: 20px;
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
    <?php

    $sql_tot = "SELECT SUM(netamount) AS total FROM invoice_table WHERE onumber='$orderid'";
    $result_tot = mysqli_query($conn, $sql_tot);
    $sql_email = "SELECT * FROM invoice_table WHERE onumber='$orderid'";
    $result_email = mysqli_query($conn, $sql_email);
    while ($r = mysqli_fetch_array($result_email)) {
        $emailid = $r['emailid'];
    }
    if ($result_tot) {
        $row_tot = mysqli_fetch_assoc($result_tot); // Fetch result
        $total_amount = $row_tot['total']; // Store the sum in a variable
    } else {
        echo "Error: " . mysqli_error($conn); // Debugging SQL errors
    }
    ?>
    <div class="container" style="margin-top: 100px;">
        <h2>My Orders <?php echo $orderid; ?></h2>
        <h2>Total :-&#8377; <?php echo $total_amount; ?> </h2>
        <a href="order_accept.php?orderid=<?php echo $orderid; ?>" style="text-decoration: none; color: green; border: 2px solid black; background-color: yellow; padding: 10px; ">Accept</a>
        <a href="order_cancel.php?orderid=<?php echo $orderid; ?>" style="text-decoration: none; color:red;  border: 2px solid black; background-color: yellow; padding: 10px; ">cancel</a>
        <form action="ainvoice.php" method="get">
            <input type="text" hidden name="emailid" value="<?php echo $emailid; ?>">
            <input type="text" hidden name="orderid" value="<?php echo $orderid; ?>">
            <button href="ainvoice.php" style="margin-top: 20px;">Print</button>
        </form>

        <?php
        include 'connect.php';
        $sql = "SELECT * FROM `invoice_table` WHERE  onumber='$orderid'";
        $result = mysqli_query($conn, $sql);



        if ($result) {
            while ($row = mysqli_fetch_array($result)) {
        ?>
                <div class="order">
                    <img src="<?php echo $row['photo']; ?>" alt="Product Image">
                    <div class="order-info">
                        <strong><?php echo $row['productname']; ?></strong>
                        <span>Delivered on: <b><?php echo  date("d-m-Y", strtotime($row['deliverydate'])); ?></b></span>
                        <span>Price: <b><?php echo $row['price']; ?></b></span>
                        <span>Quantity: <b><?php echo $row['quantity']; ?></b></span>

                    </div>
                    <div class="order-date">
                        Order ID: <?php echo $_GET['orderid']; ?>
                    </div>

                </div>
        <?php
            }
        }
        ?>


    </div>
</body>

</html>