<footer>
    <p>&copy; <?php echo date("Y"); ?> - Pedro Higueras</p>
    <p>
        <?php
        $diaSemana = date("w");
        $dia = date("j"); 
        $mes = date("n"); 
        $anio = date("Y"); 

        switch ($diaSemana) {
            case 0: $nombreDia = "Domingo"; break;
            case 1: $nombreDia = "Lunes"; break;
            case 2: $nombreDia = "Martes"; break;
            case 3: $nombreDia = "Miércoles"; break;
            case 4: $nombreDia = "Jueves"; break;
            case 5: $nombreDia = "Viernes"; break;
            case 6: $nombreDia = "Sábado"; break;
        }

        switch ($mes) {
            case 1: $nombreMes = "enero"; break;
            case 2: $nombreMes = "febrero"; break;
            case 3: $nombreMes = "marzo"; break;
            case 4: $nombreMes = "abril"; break;
            case 5: $nombreMes = "mayo"; break;
            case 6: $nombreMes = "junio"; break;
            case 7: $nombreMes = "julio"; break;
            case 8: $nombreMes = "agosto"; break;
            case 9: $nombreMes = "septiembre"; break;
            case 10: $nombreMes = "octubre"; break;
            case 11: $nombreMes = "noviembre"; break;
            case 12: $nombreMes = "diciembre"; break;
        }

        echo "$nombreDia, $dia de $nombreMes de $anio";
        ?>
    </p>
</footer>
