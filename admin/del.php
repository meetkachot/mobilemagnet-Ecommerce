  
<?php 
$ordrid=$_GET['orderid'];
 // echo $user;        
  include 'connect.php';            



$sql = "UPDATE `order` SET `ostatus`='Delivered' WHERE orderid='$ordrid'";
$result = mysqli_query($conn,$sql);   
header("location:delivered.php");

?>

