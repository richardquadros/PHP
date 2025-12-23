<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tipos primitivos em PHP</title>
</head>
<body>
    <h1>Teste de tipos primitivos</h1>
    <?php 
    $n = 120;
    echo "O valor da váriavel é $n <br>";
    var_dump($n);
    echo "<br>";
    $vet = [1, 5.6, "Carlos", false];
    var_dump($vet);
    echo "<br>";
    class Pessoa{
        private string $nome;
    }

    $p = new pessoa;
    var_dump($p);
    ?>
</body>
</html>