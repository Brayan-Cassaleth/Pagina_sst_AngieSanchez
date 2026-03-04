<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contactenos</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">

</head>
<body>
    
    <?php include("includes/header.php") ?>

    <h2>Contactanos</h2>
    <p>Estamos aqui para ayudarte.</p>

    <form action="">
        <label for="">Nombre</label>
        <input type="text" class="campo">

        <label for="">Correo electronico</label>
        <input type="text" class="campo">

        <label for="">Telefono</label>
        <input type="text" class="campo">

        <label for="">Mensaje</label>
        <textarea name="" id="campo_mensaje"></textarea>

        <button type="submit" id="boton">Enviar mensaje</button>
    </form>

    <?php include("includes/footer.php") ?>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>

</body>
</html>