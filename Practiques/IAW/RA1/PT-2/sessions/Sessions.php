
<?php
session_start();

$missatge = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    if (isset($_POST["guardar"])) {

        $nom = trim($_POST["nom"]);
        $valor = $_POST["valor"];

        if ($nom != "") {
            $_SESSION[$nom] = $valor;
            $missatge = "Variable guardada correctament.";
        } else {
            $missatge = "Has d'introduir un nom de variable.";
        }
    }

    if (isset($_POST["tancar"])) {
        session_unset();
        session_destroy();
        $missatge = "Sessió tancada correctament.";
    }
}
?>

<!DOCTYPE html>
<html lang="ca">
<head>
    <meta charset="UTF-8">
    <title>Exercici 1 - Sessions</title>
</head>
<body>

<h2>Sessions - Alta</h2>

<form method="POST">

    <label>Nom variable de sessió:</label>
    <input type="text" name="nom" required>

    <br><br>

    <label>Valor variable de sessió:</label>
    <input type="text" name="valor" required>

    <br><br>

    <button type="submit" name="guardar">Guardar</button>
    <button type="submit" name="tancar">Tancar Sessió</button>

</form>

<p><?php echo htmlspecialchars($missatge); ?></p>

</body>
</html>
