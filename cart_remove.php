<?php
$id = $_GET['id'];
include "connect.php";
//include "insert.php";

$sql = "DELETE FROM `cart` WHERE uid='$id'";
$result = mysqli_query($conn, $sql);
if ($result) {
    header("location:cart.php");
}
