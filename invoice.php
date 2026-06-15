<?php
session_start();
error_reporting(0);


$emailid=$_SESSION['user'];
include 'connect.php';

$sql="select * from user_table where emailid='$emailid'";
$result=mysqli_query($conn,$sql);
while($row=mysqli_fetch_array($result))
{
    
    $customer_name = $row['username'];
    $customer_address =  $row['address'];
    $customer_email =$emailid;
    
}
$orderid=$_GET['ooderid'];
$sql_order="SELECT * FROM `order` where emailid='$emailid' and orderid='$orderid'";
$result_order=mysqli_query($conn,$sql_order);
while($row_order=mysqli_fetch_array($result_order))
{
    

    $order_id = "".$row_order['orderid'];
    $pmode =$row_order['pmode'];
    $order_date = date("d-m-Y", strtotime($row_order['dateo']));
}


// $products = [
//     ["name" => "Samsung Galaxy S24", "quantity" => 1, "price" => 999],
//     ["name" => "iPhone 15 Pro", "quantity" => 1, "price" => 1199],
//     ["name" => "OnePlus 12", "quantity" => 2, "price" => 799]
// ];

$total = 0;
foreach ($products as $product) {
    
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Invoice</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; font-family: Arial, sans-serif; }
        body { background: #f4f4f4; padding: 20px; }
        .invoice-container { width: 80%; margin: auto; background: white; padding: 20px; border-radius: 10px; box-shadow: 0px 0px 10px rgba(0, 0, 0, 0.1); }
        .header { display: flex; justify-content: space-between; border-bottom: 2px solid #ddd; padding-bottom: 10px; margin-bottom: 20px; }
        .header img { width: 250px; }
        .company-details { text-align: right; }
        .customer-details, .order-details { margin-bottom: 20px; }
        h2 { margin-bottom: 5px; }
        .invoice-table { width: 100%; border-collapse: collapse; margin-bottom: 20px; }
        .invoice-table th, .invoice-table td { border: 1px solid #ddd; padding: 10px; text-align: left; }
        .invoice-table th { background: #333; color: white; }
        .total { text-align: right; font-size: 18px; font-weight: bold; }
        .buttons { display: flex; gap: 10px; }
        .button { background: #333; color: white; padding: 10px; text-align: center; border-radius: 5px; font-size: 16px; cursor: pointer; width: 100%; border: none; }
        .button:hover { background: #555; }
        @media print {
            .buttons { display: none; } /* Hide buttons in print view */
        }
    </style>
</head>
<body>

    <div class="invoice-container" id="invoice">
        <div class="header">
            <img src="image/logo.jpg" alt="Company Logo">
            <div class="company-details">
                <h2>Mobile Magnet</h2>
                <p>123 Street, City, Country</p>
                <p>Email: meet@mobileshop.com</p>
                <p>Phone: +123 456 7890</p>
            </div>
        </div>

        <div class="customer-details">
            <h2>Invoice To:</h2>
            <p><strong>Name:</strong> <?= $customer_name ?></p>
            <p><strong>Address:</strong> <?= $customer_address ?></p>
            <p><strong>Email:</strong> <?= $customer_email ?></p>
        </div>

        <div class="order-details">
            <p><strong>Order ID:</strong> <?= $order_id ?></p>
            <p><strong>Order Date:</strong> <?= $order_date ?></p>
            <p><strong>Mode of Payment:</strong> <?= $pmode ?></p>
        </div>

        <table class="invoice-table">
            <thead>
                <tr>
                    <th>Product Name</th>
                    <th>Quantity</th>
                    <th>Unit Price</th>
                    <th>Total</th>
                </tr>
            </thead>
            <tbody>
                <?php
                   $sql = "SELECT * FROM `invoice_table` WHERE onumber='$orderid'";
                   $result = mysqli_query($conn, $sql);
           
           
           
                   if ($result) {
                       while ($product = mysqli_fetch_array($result)) {
                        $total += $product["quantity"] * $product["price"];
                 ?>
                <tr>
                    <td><?= $product["productname"] ?></td>
                    <td><?= $product["quantity"] ?></td>
                    <td><?php echo "&#8377;"." "; ?><?= $product["price"] ?></td>
                    <td><?php echo "&#8377;"." "; ?><?= $product["quantity"] * $product["price"] ?></td>
                </tr>
                <?php }} ?>
            </tbody>
        </table>

        <p class="total">Grand Total: <b><?php echo "&#8377;"." "; ?><?= $total ?></b></p>

        <div class="buttons">
            <button class="button" onclick="printInvoice()">Print / Save as PDF</button>
        </div>
    </div>

    <script>
        function printInvoice() {
            window.print(); // Opens print dialog where the user can save as PDF
        }
    </script>

</body>
</html>
