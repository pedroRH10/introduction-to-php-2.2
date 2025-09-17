<footer>
    <p>&copy; <?php echo date("Y"); ?> - Pedro Higueras</p>
    <p>
        <?php
       
        $fecha = [
            "dias" => ["Domingo", "Lunes", "Martes", "Miércoles", "Jueves", "Viernes", "Sábado"],
            "meses" => [1=>"enero", "febrero", "marzo", "abril", "mayo", "junio", "julio", "agosto", "septiembre", "octubre", "noviembre", "diciembre"]
                       
        ];

        $diaSemana = date("w");   
        $dia = date("j");        
        $mes = date("n");        
        $anio = date("Y");        

        $nombreDia = $fecha["dias"][$diaSemana];
        $nombreMes = $fecha["meses"][$mes];

        echo "$nombreDia, $dia de $nombreMes de $anio";
        ?>
    </p>
</footer>
