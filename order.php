<?php
include 'nav.php';
session_start();
error_reporting(0);


$user=$_SESSION['user'];
?>
<style>
    .order {
        margin-top: 100px;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    body {
        background-color: #f4f4f4;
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
        color: red;
        cursor: pointer;
        padding: 5px;
        background-color: yellow;
        border-radius: 25px;
        padding-left: 10px;
        padding-right: 10px;
        border: 2px solid blue;
    }
    .ad{
        margin-top: 10px;
        text-decoration: none;
    }
</style>

<section class="order">


    <div class="container">
        <h2>My Orders: <?php echo $user; ?></h2>


        <?php
    include 'connect.php';
    $sql = "SELECT * FROM `order` where emailid='$user' ";
    $result = mysqli_query($conn, $sql);
    


      if ($result) {
        while ($row = mysqli_fetch_array($result)) {
        ?>
        <div class="order">
            <div class="order-info">
                <strong> Order ID:<?php echo $row['orderid'];?></strong>
                <span>Ordered on: <b><?php echo  date("d-m-Y", strtotime($row['dateo']));?></b></span>
               <a class="ad" href="vieworder.php?ooderid=<?php echo $row['orderid'];  ?>"> <span class="view-receipt" >View Order</span></a>
               <a class="ad" href="invoice.php?ooderid=<?php echo $row['orderid'];  ?>"> <span class="view-receipt">get invoice</span></a>
            </div>
            <div>
            <strong style="text-transform: capitalize;"> Order Status:<?php echo $row['ostatus'];?></strong>
            </div>
            <div class="order-date">
                Order ID: <?php echo $row['orderid'];?>
            </div>
          
        </div>
        <?php
   }
}
?>




    </div>
</section>