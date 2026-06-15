<?php

$id=$_GET['id'];

  include 'connect.php';            



$sql = "DELETE FROM `product_master` WHERE pid='$id'";
$result = mysqli_query($conn,$sql);   
header("location:medit.php");
?>