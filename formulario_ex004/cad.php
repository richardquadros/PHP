<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style.css">
    <title>Resultado</title>
</head>
<body>
    <header>
        <h1 style="font-family: 'Gill Sans', 'Gill Sans MT', Calibri, 'Trebuchet MS', sans-serif;">Resultado do teste de processamento</h1>
    </header>
    <main>
        <?php
        //var_dump($_GET);
        $name = !empty($_GET["name"]) ? $_GET["name"] : "Ausência de nome";
        $lastName = !empty($_GET["lastName"]) ? $_GET["lastName"]  : "Ausência de Sobrenome";

        echo "<P>É um prazer te conhecer <strong>$name $lastName!</strong></P>"
        ?>
        <p><a href="javascript:history.go(-1)" style="color: green;">Voltar para a página anterior</a></p>
        
    </main>
</body>
</html>