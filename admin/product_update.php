<?php
if (isset($_POST['add'])) {

    include 'connect.php';
    $name = $_POST['name'];
    $price = $_POST['price'];
    $type1 = $_POST['type'];
    $des = $_POST['des'];
    $ctgr = $_POST['ctgr'];
    $pid = $_POST['pid'];
    // error_reporting(0);


    
    $q = "UPDATE `product_master` SET `p_name`='$name',`type`='$type1',`spc`='$des',`price`='$price',`ctgr`='$ctgr' WHERE pid='$pid'";
    $res = mysqli_query($conn, $q);
    if ($res) {
        // header("location:medit.php");
       header("location:medit.php");
      
    }
  
}

?>
