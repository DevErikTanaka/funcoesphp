<?php include "funcoes.php"?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <?php
    $nome = $_POST["nome"];
    $idade = $_POST["idade"]
    ?>

    <p>Oi <?php echo $nome?> </p>
    <p>Você tem <?php echo $idade ?> anos </p>
    <?php verificaidade($idade);?>

</body>
</html>