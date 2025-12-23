<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h1>Exemplo de PHP</h1>
    <?php
    date_default_timezone_set('America/Sao_Paulo');
    echo "Hoje é dia " . date("d/m/y")."<br>";
    echo "\nHoje é dia " . date("D/M/Y")."<br>";
    echo "A hora atual é ". date("g:i:s")."<br>";
    echo "A hora atual é ". date("G:i:s")."<br>";
    ?>
</body>
</html>