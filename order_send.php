
<?php
if(isset($_GET['cart']))
{


$id = $_GET['id'];
$qty=$_GET['qty'];
$user=$_GET['user'];



include "connect.php";
$sql = "select * from product_master where pid=$id";
$result = mysqli_query($conn, $sql);

while ($row = mysqli_fetch_array($result)) {
    $name = $row['p_name'];
    $price = $row['price'];
    $photo = $row['photo'];
    $type = $row['type'];
}

$stotal = $price * $qty;



if ($result) {
   
        
        $sql1="INSERT INTO `cart`(`p_name`, `username`, `photo`, `price`, `subtot`, `qty`) VALUES ('$name','$user','$photo','$price','$stotal','$qty')";

    $result1 = mysqli_query($conn, $sql1);
    if ($result1) {
        if($type=="mobile"){
        header("location:mobile.php");
    }
    if($type=="laptop"){
        header("location:laptop.php");
    }
    }
}
}

if(isset($_GET['buy']))
{
    $id = $_GET['id'];
    $qty=$_GET['qty'];
    $user=$_GET['user'];
    
    
    
    include "connect.php";
    $sql = "select * from product_master where pid=$id";
    $result = mysqli_query($conn, $sql);
    
    while ($row = mysqli_fetch_array($result)) {
        $name = $row['p_name'];
        $price = $row['price'];
        $photo = $row['photo'];
        $type = $row['type'];
    }
    
    $stotal = $price * $qty;
    
    
    
    if ($result) {
       
            
            $sql1="INSERT INTO `cart`(`p_name`, `username`, `photo`, `price`, `subtot`, `qty`) VALUES ('$name','$user','$photo','$price','$stotal','$qty')";
    
        $result1 = mysqli_query($conn, $sql1);
        if ($result1) {
       
            header("location:cart.php");
        
        }
    }
}
?>