<?php
$resultado = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $disciplina = $_POST["disciplina"];
    $nota = $_POST["nota"];

    if ($nota >= 7) {
        $resultado = "Aprovado";
    } elseif ($nota >= 5) {
        $resultado = "Recuperação";
    } else {
        $resultado = "Reprovado";
    }
}
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Calcular Nota</title>
</head>
<body>

    <h1>Calcular Nota</h1>

    <form action="nota.php" method="POST">

        <label>Nome da disciplina:</label>
        <input type="text" name="disciplina" required>

        <br><br>

        <label>Nota:</label>
        <input type="number" name="nota" min="0" max="10" step="0.1" required>

        <br><br>

        <button type="submit">Calcular Nota</button>

    </form>

    <?php if ($resultado != ""): ?>

        <h2>Resultado</h2>

        <p>Disciplina: <?php echo $disciplina; ?></p>
        <p>Nota: <?php echo $nota; ?></p>
        <p>Situação: <?php echo $resultado; ?></p>

    <?php endif; ?>

</body>
</html>
