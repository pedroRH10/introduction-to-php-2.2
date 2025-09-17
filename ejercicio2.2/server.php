<!doctype html>
<html>
<head>
    <meta charset="utf-8">
    <title>Información del Servidor</title>
</head>
<body>

<?php include 'cabecera.inc.php'; ?>

<main>
    <h2>Contenido de la variable $_SERVER</h2>

    <table border="1">
        <tr>
            <th>Clave</th>
            <th>Valor</th>
        </tr>
        <?php
        foreach ($_SERVER as $clave => $valor) {
            echo "<tr>";
            echo "<td>$clave</td>";
            echo "<td>$valor</td>";
            echo "</tr>";
        }
        ?>
    </table>
</main>

<?php include 'footer.inc.php'; ?>

</body>
</html>
