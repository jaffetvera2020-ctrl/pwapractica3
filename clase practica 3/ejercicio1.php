<?php
// Arreglo de productos
$productos = [
    [
        "id" => 1,
        "nombre" => "Laptop",
        "descripcion" => "Laptop potente para trabajo y estudio",
        "precio" => 800,
        "imagen" => "laptop.jpg"
    ],
    [
        "id" => 2,
        "nombre" => "Celular",
        "descripcion" => "Smartphone de última generación",
        "precio" => 500,
        "imagen" => "celular.jpg"
    ],
    [
        "id" => 3,
        "nombre" => "Audífonos",
        "descripcion" => "Audífonos inalámbricos",
        "precio" => 100,
        "imagen" => "audifono.jpg"
    ]
];
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Tienda Online</title>

    <style>
        body {
            font-family: Arial;
            background: #f4f4f4;
        }

        h1 {
            text-align: center;
        }

        .contenedor {
            display: flex;
            justify-content: center;
            flex-wrap: wrap;
        }

        .producto {
            background: white;
            margin: 15px;
            padding: 15px;
            width: 250px;
            border-radius: 10px;
            text-align: center;
            box-shadow: 0px 0px 10px #ccc;
        }

        img {
            width: 100%;
            height: 150px;
            object-fit: cover;
        }

        button {
            background: green;
            color: white;
            border: none;
            padding: 10px;
            cursor: pointer;
            border-radius: 5px;
        }

        button:hover {
            background: darkgreen;
        }

        #carrito {
            position: fixed;
            top: 10px;
            right: 10px;
            background: black;
            color: white;
            padding: 10px;
            border-radius: 5px;
        }
    </style>
</head>
<body>

<h1>🛒 Tienda Online</h1>

<div id="carrito">
    Carrito: <span id="contador">0</span>
</div>

<div class="contenedor">
    <?php foreach ($productos as $producto): ?>
        <div class="producto">
            <img src="<?php echo $producto['imagen']; ?>" alt="">
            <h3><?php echo $producto['nombre']; ?></h3>
            <p><?php echo $producto['descripcion']; ?></p>
            <p><strong>$<?php echo $producto['precio']; ?></strong></p>
            <button onclick="agregarCarrito()">Agregar al carrito</button>
        </div>
    <?php endforeach; ?>
</div>

<script>
    let contador = 0;

    function agregarCarrito() {
        contador++;
        document.getElementById("contador").innerText = contador;
    }
</script>

</body>
</html>