<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Nadra-e-Portal</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-5">
        <h2>Nadra-e-Portal</h2>
        <form action="verify.php" method="POST" class="mb-5">
            <div class="mt-3">
                <label class="form-label"  for="full-name">full name</label>
                <input type="text" class="form-control" name="full-name" placeholder="Enter your name">
            </div>
            <div class="mt-3">
                <label for="birth-year" class="form-label">Your Birthday</label>
                <input type="numer" class="form-control" id="birth-year" placeholder="Enter your birthday" name="birth-year">
            </div>
            <button class="btn btn-primary mt-3">submit</button>

        </form>

    </div>
    
</body>
</html>

<?php 

function checkvotingage() {
    $birthYear = $_POST['birth_year'];
    $fullName = $_POST['full_name'];

    $currentYear = 2026;
    $age = $currentYear - $birthYear;
    
    if($age >= 18){
    // for green 
    echo"<h1 style='color: green;'> verification successful, $fullName! you are $age years old.</h1>";
    }

    else{
    // for red
    echo"<h1 style='color: red;'>Access Denied: under 18, $fullName. you are only $age yeras old.</h1>";
    }
}
if ($_SERVER['REQUEST_METHOD'] === 'POST'){
    checkvotingage();
}



?>