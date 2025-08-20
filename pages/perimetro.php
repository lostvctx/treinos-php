<?php

/*para rodar o php passo a passo
1)iniciar o apache
2)colocar a pasta dentro do xampp no htdocs
3) acessar o local host com o browmser acrescido da pasta do seu projeto 
*/


//echo $_POST;
//echo $_GET;

//mostra o conteudo da variavel
// var_dump($_POST);
// var_dump($_GET);

$lado1 = filter_input(type: INPUT_GET, var_name: "lado1", filter: FILTER_VALIDATE_FLOAT);

$lado2 = filter_input(type: INPUT_GET, var_name: "lado2", filter: FILTER_VALIDATE_FLOAT);

$lado3 = filter_input(type: INPUT_GET, var_name: "lado3", filter: FILTER_VALIDATE_FLOAT);

if ($lado1 == false || $lado2 == false || $lado3 == false) {
$mensagem = " <p> ERRO: numeros invalidos! </p>";
} 
  else { 
    $perimetro = $lado1 + $lado2 + $lado3;

    $mensagem = "<p> lado 1 => " . $_GET["lado1"] . "</p>" .
                "<p> lado 2 => " . $_GET["lado2"] . "</p>" .
                "<p> lado 3 => " . $_GET["lado3"] . "</p>" .
                " O o valor do perimetro é : " . $perimetro;
}

?>

<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="./../css/style.css">
    <title>perimetro</title>
</head>

<body>

    <div id="resultado">
        <h1>resultado do perimetro</h1>
       <?= $mensagem ?>
    </div>
</body>

</html>