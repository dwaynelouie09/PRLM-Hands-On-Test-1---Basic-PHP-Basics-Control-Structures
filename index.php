<?php
$username = 'Dwayne';
$greeting = 'Hello' . $username;
$offer = ['Labubu', 5, 4, 3];

$reg_price = $offer[1] * $offer[2];
$offer_price = $offer[1] * $offer[3];
$saving =$reg_price - $offer_price;
?>

<!Doctype html>
<html>
<head>
    <title>Labubu Store</title>
    <link rel="stylesheet" href="css/styles.css">
</head>
<body>

<?php include 'include/header.php'; ?>

<main>
    <h1><?= $greeting ?></h1>
    <h2>Labubu Special Offer</h2>
    <p>Buy <?= $offer[1] ?> Labubu for $offer_price ?>.</p>
    <p>Regular Price: $<?= $reg_price ?></p>
</main>

<?php include 'include/footer.php'; ?>

</body>
</html>
