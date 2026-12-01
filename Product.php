<?php
$product = "Labubu";
$cost = 10;
$totals = [];

for  ($i = 1; $i <= 15; $i++) {
    $totals[$i] = ($cost * $i) * (1 - ($i * 4 / 100));
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Labubu Store</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

<?php include 'include/header.php'; ?>

<h2>LABUBU DISCOUNTS</h2>

<table>
<tr><th>PACKS</th><th>PRICE</th></tr>

<?php foreach ($totals as $quantity => $price): ?>
<tr>
    <td><?= $quantity ?> Labubu</td>
    <td>$<?= number_format($price, 2) ?></td>
</tr>
<?php endforeach; ?>

</table>

<?php> include 'include/footer.php'; ?>

</body>
</html>


