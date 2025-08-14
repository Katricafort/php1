<?php
$Item = "Ballpen";
$Quantity = "10";
$Price_per_item = "20";
$Fixed_Discount = "0.10";
$Customer_Paid = "300";

$Total_before_discount = $Quantity * $Price_per_item;
$Discount = $Total_before_discount * $Fixed_Discount;
$Total_after_discount = $Total_before_discount - $Discount;
$Change = $Customer_Paid - $Total_after_discount;

echo "Purchase Summary: <br>";
echo "Item: $Item <br>";
echo "Quantity: $Quantity <br>";
echo "Price Per Item: $Price_per_item <br>";
echo "Total Before Discount: $Total_before_discount <br>";
echo "Discount (10%): $Discount <br>";
echo "Total After Discount: $Total_after_discount <br>";
echo "Amount Paid: $Customer_Paid <br>";
echo "Change: $Change";
?>

