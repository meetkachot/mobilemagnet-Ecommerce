<?php

session_start();
error_reporting(0);
?>

<style>
    * {
        padding: 0px;
        margin: 0px;
    }

    body {
        display: flex;
        justify-content: center;
        flex-direction: column;
    }

    nav {
        position: fixed;
        top: 0px;
        padding-right: 10px;
        z-index: 50;
        width: 100%;
        height: 80px;
        background-color: #000;
        display: flex;
        align-items: center;

        justify-content: space-between;
    }



    .item {
        display: flex;
        align-items: center;
        justify-content: flex-end;
        gap: 50px;
    }

    .logo img {
        height: 80px;
        border-radius: 40px;
        /* width: 200px; */

    }

    .item div a {
        text-decoration: none;
        color: white;
        font-size: 1.3rem;
        font-family: Arial, Helvetica, sans-serif;
        font-weight: 400;
        text-transform: capitalize;
    }

    .item div a:hover {
        border-bottom: 2px rgb(252, 70, 100) solid;
        color: rgb(252, 70, 100);
    }

    .sc {
        width: 300px;
        height: 30px;
    }

    .btn {
        display: inline-block;
        padding: 0.9rem 1.8rem;
        font-size: 16px;
        font-weight: 700;
        color: white !important;
        border: 3px solid rgb(252, 70, 100);
        cursor: pointer;
        position: relative;
        background-color: transparent;
        text-decoration: none;
        overflow: hidden;
        z-index: 1;
        font-family: inherit;
    }

    .btn::before {
        content: "";
        position: absolute;
        left: 0;
        top: 0;
        width: 100%;
        height: 100%;
        background-color: rgb(252, 70, 100);
        transform: translateX(-100%);
        transition: all .3s;
        z-index: -1;
    }

    .btn:hover::before {
        transform: translateX(0);
    }
    
</style>

<nav>
    <div class="logo">
        <div style="margin-left: 50px;">
            <a class="nav" href="index.php">
                <img src="image/logo.jpg" alt="logo">
            </a>
        </div>
    </div>
    <div class="item">
        <div>
            <a class="nav" href="index.php">
                Home
            </a>
        </div>
        <div>
            <a class="nav" href="mobile.php">
                Mobiles
            </a>
        </div>
        <div>
            <a class="nav" href="laptop.php">
                Laptops
            </a>
        </div>
        <div>
            <a class="nav" href="order.php">
                Orders
            </a>
        </div>
        <div id="sc">
            <input type="search" onclick="header=('mobile.php')" placeholder="search here" class="sc" style="color: #F0BB78;">
        </div>
        <div>
            <a class="nav" href="cart.php">
                <img src="image/cart.png" height="50px">
            </a>
        </div>
        <div>

            <?php if (!$_SESSION['user']) {
            ?>
                <a href="login.php" class="btn">
                    Login
                </a>
            <?php } else {
            ?>
                <a href="logout.php" class="btn">
                    Logout
                </a>
            <?php }
            ?>

        </div>
    </div>
</nav>