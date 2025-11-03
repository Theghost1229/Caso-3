<?php
	ini_set('display_errors', E_ALL);
	
	include "mysqli_aux.php";
	
	$datos = seleccionar("SELECT * FROM productos", "localhost", "tienda_esfuerzo", "root", "root");
	
	//echo count($datos);
?>


<!DOCTYPE html>
<html lang="es">
  <head>
    <meta charset="utf-8">
	<style>
    	body {
    		font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, Helvetica, Arial, sans-serif;
    		background-color: #f4f7f6;
    		color: #333;
    		margin: 0;
    		padding: 20px;
		}

		.container {
    		max-width: 900px;
    		margin: 20px auto;
    		padding: 30px;
    		background-color: #ffffff;
    		border-radius: 8px;
    		box-shadow: 0 4px 10px rgba(0, 0, 0, 0.05);
		}

		h2, h3 {
    		color: #0056b3;
    		border-bottom: 2px solid #f0f0f0;
    		padding-bottom: 10px;
		}

		form {
    		margin-bottom: 20px;
		}

		input[type="text"],
		select {
    		width: 100%;
    		padding: 10px;
    		margin-bottom: 15px;
    		border: 1px solid #ccc;
    		border-radius: 4px;
    		box-sizing: border-box;
		}

		button {
    		background-color: #0056b3;
    		color: white;
    		padding: 12px 20px;
    		border: none;
    		border-radius: 4px;
    		cursor: pointer;
    		font-size: 16px;
    		transition: background-color 0.3s ease;
		}	

		button:hover {
    		background-color: #004494;
		}

		table {
    		width: 100%;
    		border-collapse: collapse;
    		margin-top: 20px;
    		box-shadow: 0 4px 10px rgba(0, 0, 0, 0.05);
		}

		th, td {
    		padding: 15px;
    		text-align: left;
    		border: 1px solid #ddd;
		}

		th {
    		background-color: #0056b3;
    		color: white;
    	font-weight: bold;
		}

		tr:nth-child(even) {
    		background-color: #f9f9f9;
		}

		tr:hover {
    		background-color: #f1f1f1;
		}

		a {
    		color: #0056b3;
    		text-decoration: none;
		}
		a:hover {
    		text-decoration: underline;
		}
		hr {
    		border: 0;
    		border-top: 1px solid #eee;
    		margin: 25px 0;
		}
    </style>
    <title>Tabla de dato</title>
  </head>
  <body>
    <table border>
		<tr>
			<th>Id</th>
			<th>Nombre</th>
			<th>Categoria</th>
			<th>Marca</th>
			<th>Precio</th>
		</tr>
		<?php foreach($datos as $dato):?>
		<tr>
			<td><?php echo $dato[0] ?></td>
			<td><?php echo $dato[1] ?></td>
			<td><?php echo $dato[2] ?></td>
			<td><?php echo $dato[3] ?></td>
			<td><?php echo $dato[4] ?></td>
		</tr>
		<?php endforeach?>
    </table>
  </body>
</html>




