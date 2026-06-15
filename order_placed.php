<?php

if (isset($_POST['check'])) {
  session_start();
  $user = $_SESSION['user'];
  include 'connect.php';
  $mode = $_POST['mode'];
  $buy = $_POST['buy'];
  $id = $_POST['id'];
  $sql_user = "select * from user_table where emailid='$user'";
  $user_result = mysqli_query($conn, $sql_user);
  while ($row = mysqli_fetch_array($user_result)) {
    $name = $row['username'];
    $ad = $row['address'];
    $mobile = $row['mobileno'];
  }

  $sql_cart = "select * from cart where username='$user'";
  $cart_result = mysqli_query($conn, $sql_cart);
  $dt = date("Y-m-d");
  $od = date("Y-m-d", strtotime("+5 days"));
  $status = "pending";
  $randomNumber = rand(100000, 999999);
  $orderid = $randomNumber + $dt;
  $sql_order = "INSERT INTO `order`(`orderid`, `emailid`, `ostatus`, `dateo`,`pmode`) VALUES ('$orderid','$user','$status','$dt','$mode')";
  $order_result = mysqli_query($conn, $sql_order);

  if ($order_result) {

 
    while ($row_cart = mysqli_fetch_array($cart_result)) {
      $pname = $row_cart['p_name'];
      $price = $row_cart['price'];
      $qty = $row_cart['qty'];
      $subtot = $row_cart['subtot'];
      $photo = $row_cart['photo'];
      $sql_invoice = "INSERT INTO `invoice_table`(  `address`, `mobileno`, `emailid`, `productname`, `price`, `quantity`, `paymentmode`, `netamount`, `odate`, `deliverydate`, `orderstatus`,`photo`,`onumber`) VALUES ('$ad','$mobile','$user','$pname','$price','$qty','$mode','$subtot','$dt','$od','$status','$photo','$orderid')";
      $result_invoice = mysqli_query($conn, $sql_invoice);
    }

    $sql_cart_del = "delete from cart where username='$user'";
    $result_cart_del = mysqli_query($conn, $sql_cart_del);
    if ($result_cart_del) {
      header("location:order.php");
    }
 }

  }

  // 
  //echo "data inserted";

