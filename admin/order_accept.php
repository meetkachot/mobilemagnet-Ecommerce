<?php 
 $orderid=$_GET['orderid'];
  // echo $user;        
   include 'connect.php';            
 


$sql = "UPDATE `invoice_table` SET `orderstatus`='Accept' WHERE onumber='$orderid' and orderstatus='pending'";
$result = mysqli_query($conn,$sql);   

$sql1 = "UPDATE `order` SET `ostatus`='Accept' WHERE orderid='$orderid' and ostatus='pending'";
$result1 = mysqli_query($conn,$sql1);
header("location:aadmin.php");
?>