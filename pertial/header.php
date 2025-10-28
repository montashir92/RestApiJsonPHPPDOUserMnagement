<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PHP Fundamental</title>
    <link rel="stylesheet" href="css/bootstrap.min.css">
    <link rel="stylesheet" href="css/all.min.css">
    <link rel="stylesheet" href="css/style.css">
</head>

<body>
    <div class="container">
        <header class="head d-flex justify-content-center bg-success text-white p-4">
            <h4>PHP : PHP Fundamental</h4>
        </header>

        <main class="main">
            <div class="main_content">
                <div class="time-section d-flex justify-content-between p-1 mt-1">
                    <div class="">
                        <h5>PHP: Fundamental</h5>
                    </div>
                    <div class="time">
                        <?php
                        date_default_timezone_set('Asia/Dhaka');
                        echo "Time : " . date("h:i:s A");
                        ?>
                    </div>
                </div>

</body>

</html>