<?php
if (isset($_POST['add'])) {
    include 'connect.php';
    $name = $_POST['name'];
    $price = $_POST['price'];
    $type1 = $_POST['type'];
    $des = $_POST['des'];
    $ctgr = $_POST['ctgr'];
    error_reporting(0);
    $targetDir = "upload/";

    $targetFile = $targetDir . basename($_FILES["fileToUpload"]["name"]);
    $uploadOk = 1;
    $fileType = strtolower(pathinfo($targetFile, PATHINFO_EXTENSION));


    if (isset($_POST["submit"])) {
        $check = getimagesize($_FILES["fileToUpload"]["tmp_name"]);
        if ($check !== false) {

            $uploadOk = 1;
        } else {
            echo "<script>alert('File is not an image.');</script>";
            $uploadOk = 0;
        }
    }



    // Check file size (limit: 5MB)
    if ($_FILES["fileToUpload"]["size"] > 10000000) {
        echo "<script>alert('Sorry, your file is too large.');</script>";
        $uploadOk = 0;
    }


    if ($fileType != "jpg" && $fileType != "png" && $fileType != "jpeg" && $fileType != "gif") {
        echo "<script>alert('Sorry, only JPG, JPEG, PNG & GIF files are allowed.');</script>";
        $uploadOk = 0;
    }


    if ($uploadOk == 0) {
        echo "<script>alert('Sorry, your file was not uploaded.');</script>";
    } else {
        if (move_uploaded_file($_FILES["fileToUpload"]["tmp_name"], $targetFile)) {
            $folder =$targetFile;
            $q = "INSERT INTO `product_master`( `p_name`, `type`, `photo`, `spc`, `price`, `ctgr`) VALUES ('$name','$type1','$folder','$des','$price','$ctgr')";
            $res = mysqli_query($conn, $q);
            if ($res) {
                // header("location:medit.php");
                header("location:medit.php");
            }
        } else {
            echo "<script>alert('Sorry, there was an error uploading your file.');</script>";
        }
    }


  
}

?>