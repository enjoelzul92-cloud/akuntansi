<?php
// halaman ini sudah otomatis lewat require_login() dari index.php

?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard</title>
</head>
<body>
    <h1>Dashboard</h1>
    <p>Halo, <?= e($_SESSION['user']['name']); ?> 👋</p>
</body>
</html>


