<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            outline: none;
            border: none;
            text-decoration: none;
            box-sizing: border-box;
            text-transform: capitalize;
            font-family: "Popinsins", sans-serif;
        }

        body {
            background: rgb(226, 226, 226);

        }

        nav {
            position: sticky;
            top: 0;
            bottom: 0;
            height: 100vh;
            left: 0;
            width: 90px;
            background-color: rgba(17, 24, 39, 1);
            color: #ffffff;
            font-weight: 500;
            overflow: hidden;
            transition: 1s;
        }

        nav:hover {
            width: 350px;
            transition: 1s;
        }

        .logo {
            text-align: center;
            display: flex;
            flex-direction: row;
            margin: 10px 0 0 10px;
            padding-bottom: 3rem;
        }

        .logo img {
            width: 45px;
            height: 45px;
        }

        .logo span {
            font-weight: bold;
            padding-left: 20px;
            font-size: 18px;
            margin-top: 10px;
            text-transform: uppercase;
        }

        nav a {
            position: relative;
            width: 280px;
            font-size: 14px;
            color: #fff;
            font-weight: 500;
            display: table;
            padding: 10px;
        }

        nav img {
            position: relative;
            width: 55px;
            height: 55px;
            top: 5px;
            text-align: center;
        }

        .nav-item {
            position: relative;
            top: -20px;
            margin-left: 20px;
        }

        a:hover {
            background: rgb(2, 0, 36);
            background: linear-gradient(90deg, rgba(2, 0, 36, 1) 5%, rgba(9, 9, 121, 1) 47%, rgba(8, 32, 136, 1) 66%, rgba(0, 212, 255, 1) 100%);
        }

        a:hover i {
            color: #34af6d;
            transition: 0.5s;
        }

        .logout {
            position: absolute;
            bottom: 0;
        }

        .container-1 {
            display: flex;
        }

        /* main section */

        .main {
            position: relative;
            padding: 20px;
            width: 100%;
        }

        .main-top {
            display: flex;
            width: 100%
        }

        .thead {
            display: flex;
            justify-content: center;
            flex-direction: column;
            align-items: center;
            gap: 1rem;
        }

        .th {
            display: flex;
            gap: 50px;
            justify-content: center;
            align-items: center;
            text-align: center;
            color: #fff;
            background: rgb(2, 0, 36);
            background: linear-gradient(90deg, rgba(2, 0, 36, 1) 5%, rgba(9, 9, 121, 1) 47%, rgba(8, 32, 136, 1) 66%, rgba(0, 212, 255, 1) 100%);
            height: 60px;
            border-radius: 10px;
        }

        .th div {
            width: 150px;
            height: auto;

            font-weight: 600;

        }

        .contain {
            display: flex;
            gap: 50px;
            justify-content: center;
            align-items: center;
            text-align: center;
            background-color: #191c24;
            color: #ffffff;
            border-radius: 10px;
            transition: ease .5s;
            /* height: 60px; */
        }

        .contain div {
            width: 150px;
            height: auto;
            font-size: 1.3rem;
        }

        .action-btn {
            border: #000 1px solid;
            border-radius: 10px;
            padding: 5px;
            background-color: red;
            color: #ffffff;
        }

        a {
            text-decoration: none;
        }

        /* From Uiverse.io by OnlyCodeChannel */
        .searchBox {
            display: flex;
            max-width: 230px;
            align-items: center;
            justify-content: space-between;
            gap: 8px;
            background: #2f3640;
            border-radius: 50px;
            position: relative;
        }

        .searchButton {
            color: white;
            position: absolute;
            right: 8px;
            width: 50px;
            height: 50px;
            border-radius: 50%;
            background: var(--gradient-2, linear-gradient(90deg, #2AF598 0%, #009EFD 100%));
            border: 0;
            display: inline-block;
            transition: all 300ms cubic-bezier(.23, 1, 0.32, 1);
        }

        /*hover effect*/
        button:hover {
            color: #fff;
            background-color: #1A1A1A;
            box-shadow: rgba(0, 0, 0, 0.5) 0 10px 20px;
            transform: translateY(-3px);
        }

        /*button pressing effect*/
        button:active {
            box-shadow: none;
            transform: translateY(0);
        }

        .searchInput {
            border: none;
            background: none;
            outline: none;
            color: white;
            font-size: 15px;
            padding: 24px 46px 24px 26px;
        }

        .ss {
            display: flex;
            align-items: center;
            gap: 20px;
        }

        .input1 {
            border-radius: 10px;
            outline: 2px solid #FEBF00;
            border: 0;
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Oxygen, Ubuntu, Cantarell, 'Open Sans', 'Helvetica Neue', sans-serif;
            background-color: #2f3640;
            outline-offset: 3px;
            padding: 10px 1rem;
            transition: 0.25s;
            font-size: 1.2rem;
            font-weight: 400;
            color: #fff;
        }

        .input1:focus {
            outline-offset: 5px;
            background-color: #000
        }
        #addd{
            width: 130px;
        }
    </style>
    
</head>

<body>
    <div class="container-1">
        <nav>
            <ul>
                <li><a href="aadmin.php" class="logo">
                        <img src="icon/user-gear.png">
                        <span class="nav-main">Admin</span></a>
                </li>

                <li><a href="aadmin.php">
                        <img src="icon/checklist.png">
                        <span class="nav-item"> Order Request</span>
                    </a>
                </li>

                <li><a href="delivered.php">
                        <img src="icon/order.png">
                        <span class="nav-item"> Order Delivered</span>
                    </a>
                </li>

                <li><a href="history.php">
                        <img src="icon/history.png">
                        <span class="nav-item">Order history </span>
                    </a>
                </li>

                <li><a href="medit.php">
                        <img src="icon/menu.png">
                        <span class="nav-item">Manage Product</span>
                    </a>
                </li>



                <li><a href="logout.php" class="logout">
                        <img src="icon/check-out.png">
                        <span class="nav-item">Logout</span>
                    </a>
                </li>
            </ul>
        </nav>
        <section class="main">


            <div class="main-top">
                <h1>Order history</h1>
            </div>

            <div class="thead">



                <!-- here history -->

                <div style="border-top:4px black solid ;margin-top:20px;" class="thead">
                    <div>

                        <h1>All Order</h1>
                    </div>
                    <div class="th">
                        <div>#invoiceno</div>
                        <div>date</div>
                        <div>Total</div>
                        <div>Name</div>
                        <div>Mobile</div>
                        <div>Address</div>

                    </div>
                    <?php
                    include 'connect.php';
                    $select = "SELECT * FROM `order` where  ostatus='Delivered'";
                    $qry = mysqli_query($conn, $select);
                    while ($row = mysqli_fetch_array($qry)) {

                    ?>
                        <div class="contain">
                            <div><?php
                                    $oid =  $row['orderid'];
                                    $user =  $row['emailid'];
                                    echo $oid; ?></div>
                            <div><?php echo $row['dateo']; ?></div>
                            <div><?php

                                    $sql_tot = "SELECT SUM(netamount) AS total FROM invoice_table WHERE onumber='$oid'";
                                    $result_tot = mysqli_query($conn, $sql_tot);

                                    if ($result_tot) {
                                        $row_tot = mysqli_fetch_assoc($result_tot); // Fetch result
                                        $total_amount = $row_tot['total']; // Store the sum in a variable
                                    } else {
                                        echo "Error: " . mysqli_error($conn); // Debugging SQL errors
                                    }
                                    echo "&#8377;"." ".$total_amount;
                                    ?></div>
                                        
                                    <?php
                                          $sql_user = "select * from user_table where emailid='$user'";
                                          $user_result = mysqli_query($conn, $sql_user);
                                          while ($row = mysqli_fetch_array($user_result)) {
                                            $name = $row['username'];
                                            $ad = $row['address'];
                                            $mobile = $row['mobileno'];
                                            ?>
                                         
                                   
                            <div><?php echo $name; ?></div>
                            <div><?php echo $mobile; ?></div>
                            <div id="addd" style="overflow:hidden; height:50px"><?php echo  $ad; ?></div>
                             <?php }?>                  
                        </div>
                    <?php
                    }
                    ?>
                </div>
        </section>
    </div>

</body>

</html>