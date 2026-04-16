<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>CRUD</title>
</head>
<body>
<h2>CRUD</h2>
<form method="POST" action="guardar.php">
    <input type="text" name="nombre">
    <button type="submit">Guardar</button>
</form>
<br>
<table>
    <tr>
        <th>Nombre</th>
        <th>Actualizar</th>
        <th>Eliminar</th>
    </tr>
<?php
include "Crud.php";
$crud = new Crud();
$datos = $crud->mostrar();
foreach($datos as $dato):
?>
<tr>
<form method="POST" action="actualizar.php">
<tr>
    <td>
        <input type="text" name="nombre" value="<?php echo $dato['nombre']; ?>">
    </td>
    <td>
        <input type="hidden" name="id" value="<?php echo $dato['id']; ?>">
        <button type="submit">Actualizar</button>
    </td>
    <td>
        <a href="eliminar.php?id=<?php echo $dato['id']; ?>">Eliminar</a>
    </td>
</tr>
</form>
</tr>
<?php endforeach; ?>
</table>
</body>
</html>