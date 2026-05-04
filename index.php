<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>turno medico</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <h1>Registro de turno </h1>
    <form action="send.php" method="POST">


    <label>Nombre:</label><br>
    <input type="text" name="nombre">
    <br><br>


    <label>Email:</label><br>
    <input type="text" name="email">
    <br><br>

    <label>Fecha del turno:</label><br>
    <input type="date" name="fecha">
    <br><br>


    <label>Especialista:</label><br>
    <select name="especialidad">

 <option value="">Seleccione</option>
<option>Clínica</option>
 <option>Pediatría</option>
 <option>Cardiología</option>
 <option>Dermatología</option>

        </select>
  
    <br><br>


    <button type="submit">Confirmar turno</button>

</form>


</body>
</html>