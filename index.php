<?php
// three variables
$phonemodel = "oppo";
$baseprice = 40000;
$isImported = true;
// if ealse
if ($isImported) {
    $tax = $baseprice * 0.20;
} else {
    $tax = 0;
}
// final price
$finalprice = $baseprice + $tax;

//output
echo "<h1>the final price for the $phonemodel is RS .$finalprice</h1>";
?>
