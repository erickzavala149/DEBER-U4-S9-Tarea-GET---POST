<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Proyecto PHP - GET y POST</title>
</head>
<body>

    <h1>Institución Educativa</h1>

    <h2>Navegación (Método GET)</h2>

    <a href="index.php?seccion=Inicio">Inicio</a> |
    <a href="index.php?seccion=Unidades">Unidades</a> |
    <a href="index.php?seccion=Contacto">Contacto</a>

    <br><br>

    <?php
    if(isset($_GET['seccion'])){
        echo "<h3>Sección seleccionada: " . $_GET['seccion'] . "</h3>";
    }
    ?>

    <hr>

    <h2>Formulario de Contacto (Método POST)</h2>

    <form method="POST" action="">
        <label>Nombre:</label><br>
        <input type="text" name="nombre" required>
        <br><br>

        <label>Correo Electrónico:</label><br>
        <input type="email" name="correo" required>
        <br><br>

        <input type="submit" value="Enviar">
    </form>

    <br>

    <?php
    if($_SERVER["REQUEST_METHOD"] == "POST"){
        echo "<h3>Datos recibidos:</h3>";
        echo "Nombre: " . $_POST['nombre'] . "<br>";
        echo "Correo: " . $_POST['correo'];
    }
    ?>

</body>
</html>