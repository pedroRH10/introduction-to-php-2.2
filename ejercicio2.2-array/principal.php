<!doctype html>
<html>
<head>
    <meta charset="utf-8">
    <title>Pedro Higueras</title>
</head>
<body>
    
   <?php include 'cabecera.inc.php'; ?>

    <main>
        <img src="imagenes/icono-imagen-perfil-predeterminado-alta-resolucion_852381-3658.jpg" 
             alt="mi foto" 
             width="150">

        <p>
            Soy Pedro, desarrollador web con experiencia en la creación de sitios y aplicaciones modernas, rápidas y responsivas. Trabajo con tecnologías como HTML, CSS, JavaScript. Me apasiona transformar ideas en soluciones digitales funcionales y atractivas. Siempre estoy buscando aprender nuevas herramientas y mejorar cada línea de código que escribo.
        </p>


         <section>
            <h2>Formulario de contacto</h2>
            <form action="mailto:Pedro@gmail.com" method="post" enctype="text/plain">
                <label for="nombre">Nombre:</label><br>
                <input type="text" id="nombre" name="nombre" required><br><br>

                <label for="correo">Correo electrónico:</label><br>
                <input type="email" id="correo" name="correo" required><br><br>

                <label for="mensaje">Mensaje:</label><br>
                <textarea id="mensaje" name="mensaje" rows="5" required></textarea><br><br>

                <input type="submit" value="Enviar">
                <input type="reset" value="Limpiar">
            </form>
        </section>

    </main>

  <?php include 'footer.inc.php'; ?>
</body>
</html>
