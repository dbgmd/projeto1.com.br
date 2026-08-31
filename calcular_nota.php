<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <title>Notas</title>
</head>

<body>

    <h1>Notas do Aluno</h1>

    <form action="nota.php" method="POST">

        <h3>1ª Matéria</h3>

        <label>Matéria:</label>
        <input type="text" name="materia1">

        <br><br>

        <label>Nota:</label>
        <input type="number" name="nota1" min="0" max="10" step="0.1">

        <br><br>


        <h3>2ª Matéria</h3>

        <label>Matéria:</label>
        <input type="text" name="materia2">

        <br><br>

        <label>Nota:</label>
        <input type="number" name="nota2" min="0" max="10" step="0.1">

        <br><br>


        <h3>3ª Matéria</h3>

        <label>Matéria:</label>
        <input type="text" name="materia3">

        <br><br>

        <label>Nota:</label>
        <input type="number" name="nota3" min="0" max="10" step="0.1">

        <br><br>


        <!-- BOTÃO -->
        <input type="submit" value="CALCULAR MÉDIA">

    </form>


<?php

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $materia1 = $_POST["materia1"];
    $materia2 = $_POST["materia2"];
    $materia3 = $_POST["materia3"];

    $nota1 = floatval($_POST["nota1"]);
    $nota2 = floatval($_POST["nota2"]);
    $nota3 = floatval($_POST["nota3"]);

    // Soma das 3 notas
    $soma = $nota1 + $nota2 + $nota3;

    // Média das 3 notas
    $media = $soma / 3;

    // Situação
    if ($media >= 7) {
        $situacao = "APROVADO";
    } elseif ($media >= 5) {
        $situacao = "RECUPERAÇÃO";
    } else {
        $situacao = "REPROVADO";
    }

    echo "<hr>";

    echo "<h2>Resultado</h2>";

    echo "Matéria 1: $materia1 - Nota: $nota1 <br>";
    echo "Matéria 2: $materia2 - Nota: $nota2 <br>";
    echo "Matéria 3: $materia3 - Nota: $nota3 <br><br>";

    echo "<strong>Soma das notas:</strong> $soma <br>";

    echo "<strong>Média:</strong> " . number_format($media, 2, ',', '.') . "<br>";

    echo "<strong>Situação:</strong> $situacao";

}

?>

</body>

</html>
