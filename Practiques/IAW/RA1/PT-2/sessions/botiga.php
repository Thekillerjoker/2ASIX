
<?php
session_start();

$missatge = "";

if (!isset($_SESSION["carret"])) {
    $_SESSION["carret"] = array();
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    if (isset($_POST["afegir"])) {

        $producte = trim($_POST["producte"]);
        $quantitat = $_POST["quantitat"];

        if ($producte != "" && filter_var($quantitat, FILTER_VALIDATE_INT) !== false && $quantitat > 0) {

            if (isset($_SESSION["carret"][$producte])) {
                $_SESSION["carret"][$producte] += $quantitat;
                $missatge = "S'ha actualitzat la quantitat del producte.";
            } else {
                $_SESSION["carret"][$producte] = $quantitat;
                $missatge = "Producte afegit correctament.";
            }

        } else {
            $missatge = "Introdueix un producte i una quantitat valida.";
        }
    }

    if (isset($_POST["buidar"])) {
        $_SESSION["carret"] = array();
        $missatge = "Carreto buidat correctament.";
    }
}
?>

<!DOCTYPE html>
<html lang="ca">
<head>
    <meta charset="UTF-8">
    <title>Botiga online</title>
</head>
<body>

<h2>Botiga online - Carreto de compra</h2>

<form method="POST">

    <label>Nom del producte:</label>
    <input type="text" name="producte" required>

    <br><br>

    <label>Quantitat:</label>
    <input type="number" name="quantitat" min="1" required>

    <br><br>

    <button type="submit" name="afegir">Afegir producte</button>
    <button type="submit" name="buidar">Buidar carreto</button>

</form>

<p><?php echo htmlspecialchars($missatge); ?></p>

<hr>

<h3>El meu carreto</h3>

<?php

if (count($_SESSION["carret"]) > 0) {

    echo "<table border='1' cellpadding='10'>";
    echo "<tr><th>Producte</th><th>Quantitat</th></tr>";

    foreach ($_SESSION["carret"] as $producte => $quantitat) {

        echo "<tr>";
        echo "<td>" . htmlspecialchars($producte) . "</td>";
        echo "<td>" . $quantitat . "</td>";
        echo "</tr>";
    }

    echo "</table>";

} else {

    echo "El carreto esta buit.";

}

?>

</body>
</html>
