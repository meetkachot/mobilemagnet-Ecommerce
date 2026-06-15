
<?php

$pid=$_GET['id'];

include 'connect.php';
$select = "SELECT * FROM `product_master` where pid='$pid'";
$qry = mysqli_query($conn, $select);
while ($row = mysqli_fetch_array($qry)) {
    $oid = $row['pid'];
  
    $phot=  $row['photo']; 
    $pname= $row['p_name'];
    $type= $row['type'];
    $price= $row['price'];
    $spc= $row['spc'];
    $ctgr= $row['ctgr'];
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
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

        .container1 {
            display: flex;
        }

         /* main section */

         .main {
            position: relative;
            padding: 20px;
            width: 100%;
            background: rgb(2, 0, 36);
            background: linear-gradient(90deg, rgba(2, 0, 36, 1) 5%, rgba(9, 9, 121, 1) 47%, rgba(8, 32, 136, 1) 66%, rgba(0, 212, 255, 1) 100%);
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
            height: 60px;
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

        /* From Uiverse.io by HoseinParvaresh */
        ::selection {
            background-color: gray;
        }

        .container2 {
            margin: 0 auto;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .form {
            width: 400px;
            padding: 10px;

            height: auto;

            /* background: rgb(2, 0, 36); */
            /* background: linear-gradient(90deg, rgba(2, 0, 36, 1) 5%, rgba(9, 9, 121, 1) 47%, rgba(8, 32, 136, 1) 66%, rgba(0, 212, 255, 1) 100%); */
            display: flex;
            align-items: center;
            flex-direction: column;
            border-radius: 0.5rem;
        }

        .title {
            color: wheat;
            margin: 3rem 0;
            font-size: 2rem;
        }

        .input {
            margin: 0.5rem 0;
            padding: 1rem 0.5rem;
            width: 20rem;
            background-color: inherit;
            color: #fff;
            font-weight: 300;
            border: none;
            outline: none;
            border-bottom: 1px solid #fff;
            transition: all 400ms;
        }

        .input:hover {
            background-color: #424242;
            border: none;
            border-radius: 0.5rem;
        }

        .input {
            font-size: 1.2rem;
        }

        .btn {
            height: 3rem;
            width: 20rem;
            margin-top: 3rem;
            background-color: wheat;
            border-radius: 0.5rem;
            border: none;
            font-size: 1.2rem;
            transition: all 400ms;
            cursor: pointer;
            box-shadow:
                0 0 10px antiquewhite,
                0 0 10px antiquewhite;
        }

        .btn:hover {
            background-color: antiquewhite;
            box-shadow: none;
        }

        .con {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 20px;
        }


        .custum-file-upload {
            height: 70px;
            width: 300px;
            display: flex;
            flex-direction: column;
            align-items: space-between;
            gap: 20px;
            cursor: pointer;
            align-items: center;
            justify-content: center;
            border: 2px dashed #cacaca;
            background-color: rgba(0, 0, 0, 1);
            padding: 1.5rem;
            border-radius: 10px;
            box-shadow: 0px 48px 35px -48px rgba(0, 0, 0, 0.1);
        }

        .custum-file-upload .icon {
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .custum-file-upload .icon svg {
            height: 30px;
            fill: rgba(255, 255, 255, 1);
        }

        .custum-file-upload .text {
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .custum-file-upload .text span {
            font-weight: 400;
            color: rgba(255, 255, 255, 1);
        }

        .custum-file-upload input {
            display: none;
        }
    </style>
</head>
<body>
<section class="main">
            <div class="main-top" style="color: #fff;">
                <h1>Product Update</h1>
            </div>
            <div class="thead">
                <div class="">

                </div>

                <div class="con">

                    <div class="container2">
                        <form class="form" action="product_update.php" method="post" enctype="multipart/form-data">
                            <p class="title">Update Product <i class="fa-regular fa-hand-point-down"></i></p>
                            <input placeholder="Product name" class="username input" type="text" name="name" required value="<?php echo $pname;?>" />
                            <input placeholder="Price" class="username input" type="text" name="price" required value="<?php echo $price;?>" />

                          


                            <select name="type" class="username input">
                                    <option <?php if($type=="mobile"){echo "selected";}?> >mobile</option>
                                    <option  <?php if($type=="laptop"){echo "selected";}?>>laptop</option>
                                   
                                </select>
                            <input placeholder="specification" class="username input" type="text" name="des" required  value="<?php echo $spc;?>"/>
                                <select name="ctgr" class="username input">
                                    <option <?php if($ctgr=="comingsoon"){echo "selected";}?>>comingsoon</option>
                                    <option <?php if($ctgr=="latest"){echo "selected";}?>>latest</option>
                                    <option <?php if($ctgr=="offer"){echo "selected";}?>>offer</option>
                                    <option <?php if($ctgr=="Regular"){echo "selected";}?>>Regular</option>
                                </select>
                                <input type="text" value="<?php echo $pid;?>" name="pid" hidden >
                            <button class="btn" type="submit" name="add">update</button>
                        </form>
                    </div>
                    <div>

                    </div>
                </div>

              
            </div>

        </section>
    
</body>
</html>

