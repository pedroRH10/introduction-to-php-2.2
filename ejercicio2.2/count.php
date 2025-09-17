<!doctype html>
<html>
<head>
    <meta charset="utf-8">
    <title>Contador y factorial</title>
</head>
<body>

<?php include 'cabecera.inc.php'; ?>

<main>
    <h2>Lista de números del 1 al 30</h2>
    <ul>
        <?php
        for ($i = 1; $i <= 30; $i++) {
            echo "<li>$i</li>";
        }
        ?>
    </ul>

    <h2>Factorial de 5</h2>
    <p>
        <?php
        $num = 5;
        $factorial = 1;
        $proceso = "";

        for ($i = $num; $i >= 1; $i--) {
            $factorial *= $i;
            $proceso .= $i;
            if ($i > 1) {
                $proceso .= " x ";
            }
        }

        echo "$num! = $proceso = $factorial";
        ?>
    </p>
</main>

<?php include 'footer.inc.php'; ?>

</body>
</html>
