<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>savor food</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <h1 class="text-center mt-5">Food Savor - Daily sales</h1>
    <div class="container mt-5">
        <table class="table table-dark">
            <thead>
                <tr>
                    <td>food Name</td>
                    <td>Quantity Sold</td>
                </tr>
            </thead>
            <tbody>
            <?php
           $dailysales = [
            "chicken pulao" => 450,
            "zinger burger" => 200,
            "fries" => 150
           ];

           foreach ($dailysales as $food => $quantity){
            echo "<tr>";
            echo "<td>$food</td>";
            echo "<td>$quantity</td>";
            echo "</tr>";
           }
            ?>
            </tbody>
        </table>
    </div>
</body>
</html>