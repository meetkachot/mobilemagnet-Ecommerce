<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Admin</title>
    <style>
        *{
            margin: 0;
            padding: 0;
            outline: none;
            border: none;
            text-decoration: none;
            box-sizing: border-box;
            font-family: "Popinsins", sans-serif;
        }
        body{
            background: rgb(226, 226, 226); 
           
        }
     
        nav{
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
        nav:hover{
            width: 350px;
            transition: 1s;
        }
        .logo{
            text-align: center;
            display: flex;
            flex-direction: row;
            margin: 10px 0 0 10px;
            padding-bottom: 3rem;
        }
        .logo img{
            width: 45px;
            height: 45px;
        }
        
        .logo span{
            font-weight: bold;
            padding-left: 20px;
            font-size: 18px;
            margin-top: 10px;
            text-transform: uppercase;
        }
        nav a{
            position: relative;
            width: 280px;
            font-size: 14px;
            color:#fff;
            font-weight: 500;
            display: table;
            padding: 10px;
        }
        nav img{
            position: relative;
            width: 55px;
            height: 55px;
            top: 5px;
            text-align: center;
        }
        .nav-item{
            position: relative;
            top: -20px;
            margin-left: 20px;
        }
        a:hover{
            background: rgb(2,0,36);
  background: linear-gradient(90deg, rgba(2,0,36,1) 5%, rgba(9,9,121,1) 47%, rgba(8,32,136,1) 66%, rgba(0,212,255,1) 100%);
        }
        a:hover i{
            color: #34af6d;
            transition: 0.5s;
        }
        .logout{
            position: absolute;
            bottom: 0;
        }
        .container{
            display: flex;
        }
        /* main section */

        .main{
            position: relative;
            padding: 20px;
            width: 100%;
        }
        .main-top{
            display: flex;
            width: 100%
        }
        .thead{
            display: flex;
            justify-content: center;
            flex-direction: column;
            align-items: center;
            gap: 1rem;
        }
        .th{
            display: flex;
            gap: 50px;
            justify-content: center;
            align-items: center;
            text-align: center;
            color: #fff;
            background: rgb(2,0,36);
            background: linear-gradient(90deg, rgba(2,0,36,1) 5%, rgba(9,9,121,1) 47%, rgba(8,32,136,1) 66%, rgba(0,212,255,1) 100%);
            height: 60px;
            border-radius: 10px;
        }
        .th div{
            width: 150px;
            height: auto;
           
            font-weight: 600;
            
        }
        .contain{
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
        .contain div{
            width: 150px;
            height: auto;
            font-size: 1.3rem;
        }
        .action-btn{ 
            border: #000 1px solid ;
            border-radius: 10px;
            padding: 5px;
            background-color: red;
            color: #ffffff;
        }
        a{
            text-decoration: none;
        }
        .email{
            width: 300px !important;
        }
      
    </style>
</head>
<body>
    <div class="container">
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
                <h1>Delivery Order</h1>
            </div>
            <div class="thead">
            <div class="th">
            <div>#orderId</div>
            <div>date</div>
            <div>Payment Mode</div>
            <div class="email">Emailid</div>
          
            <div>Action</div>
        </div>
        <?php
        include 'connect.php';
        $select= "SELECT * FROM `order` where ostatus='Accept'";
        $qry=mysqli_query($conn,$select);
        while($row=mysqli_fetch_array($qry))
        {
            
            ?>
            <div class="contain">
            <div><?php 
                                $oid=$row['orderid'];
                                echo $oid; ?></div>
                <div><?php echo  date("d-m-Y", strtotime($row['dateo']));?></div>
                <div><?php echo $row['pmode']; ?></div>
                <div class="email"><?php echo $row['emailid']; ?></div>
       
                
                <input type="text" hidden value="<?php echo $row['orderid']; ?>" name="orderid">
                
                <form action="del.php" method="get"><a  href="del.php?orderid=<?php echo $row['orderid']; ?>"><div class="action-btn">Delivered</div></a></form>
        </div>
            <?php
        }
        ?>
     
    </div>
        </section>
    </div>
    
</body>
</html>