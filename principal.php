<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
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
    <title>Panel de Control</title>
</head>
<body>

    <h2>Control de Productos</h2>
    <p>Elige la acción que deseas realizar:</p>

    <form action="principal.php" method="POST">
        <select name="metodo">
            <option value="">-- Elige una --</option>
            <option value="insertar">Insertar Producto</option>
            <option value="actualizar">Actualizar Producto</option>
            <option value="borrar">Borrar Producto</option>
        </select>
        <button type="submit">Cargar Formulario</button>
    </form>
    
    <p><a href="tabla.php">Ver Tabla de Productos</a></p>
    
    <hr> <?php
    if (isset($_POST['metodo'])) {
        $metodo = $_POST['metodo'];

        if ($metodo == "insertar") {
            echo '
            <h3>Insertar Nuevo Producto</h3>
            <form action="guardar.php" method="POST">
                Nombre: <input type="text" name="nombre" required><br>
                Categoría: <input type="text" name="categoria" required><br>
                Marca: <input type="text" name="marca" required><br>
                Precio: <input type="text" name="precio" required><br><br>
                <button type="submit">Guardar Nuevo Producto</button>
            </form>
            ';
        } 
        
        elseif ($metodo == "actualizar") {
            echo '
            <h3>Actualizar un Producto</h3>
            <p>Llena todos los campos con la nueva información del producto.</p>
            <form action="actualizar.php" method="POST">
                ID del producto a cambiar: <input type="text" name="id" required><br>
                <hr>
                Nuevo Nombre: <input type="text" name="nombre" required><br>
                Nueva Categoría: <input type="text" name="categoria" required><br>
                Nueva Marca: <input type="text" name="marca" required><br>
                Nuevo Precio: <input type="text" name="precio" required><br><br>
                <button type="submit">Actualizar Producto</button>
            </form>
            ';
        } 
        
        elseif ($metodo == "borrar") {
            echo '
            <h3>Borrar un Producto</h3>
            <form action="borrar.php" method="POST">
                ID del producto a borrar: <input type="text" name="id" required><br><br>
                <button type="submit">Borrar Producto</button>
            </form>
            ';
        }
    }
    ?>

</body>
</html>