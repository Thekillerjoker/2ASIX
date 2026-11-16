<?php
session_start();

$missatge = "";

if (isset($_POST["guardar"])) {

    $_SESSION[$_POST["nom"]] = $_POST["valor"];
    $missatge = "Variable guardada correctament.";
}

if (isset($_POST["consultar"])) {

    if (isset($_SESSION[$_POST["nom"]])) {
        $missatge = "Valor: " . $_SESSION[$_POST["nom"]];
    } else {
        $missatge = "La variable no existeix.";
    }
}

if (isset($_POST["modificar"])) {

    if (isset($_SESSION[$_POST["nom"]])) {

        $_SESSION[$_POST["nom"]] = $_POST["valor"];

        $missatge = "Variable modificada correctament.";
    } else {

        $missatge = "La variable no existeix.";
    }
}

if (isset($_POST["esborrar"])) {

    if (isset($_SESSION[$_POST["nom"]])) {

        unset($_SESSION[$_POST["nom"]]);

        $missatge = "Variable eliminada correctament.";
    } else {

        $missatge = "La variable no existeix.";
    }
}

if (isset($_POST["tancarSessio"])) {

    session_unset();
    session_destroy();

    $missatge = "Sessió tancada correctament.";
}
?>

<!DOCTYPE html>
<html>

<head>
    <meta charset="UTF-8">
    <title>Gestió de Sessions</title>
</head>

<body>

    <h2>Gestió de Variables de Sessió</h2>

    <form method="post">

        <label>Nom de la variable:</label><br>
        <input type="text" name="nom"><br><br>

        <label>Valor:</label><br>
        <input type="text" name="valor"><br><br>

        <input type="submit" name="guardar" value="Guardar">
        <input type="submit" name="consultar" value="Consultar">
        <input type="submit" name="modificar" value="Modificar">
        <input type="submit" name="esborrar" value="Esborrar">
        <input type="submit" name="tancarSessio" value="Tancar Sessió">

    </form>

    <br>

    <?php echo $missatge; ?>

</body>

</html>