<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Control de Caducidades OXXO</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f4f4f4;
            margin: 30px;
        }

        h1 {
            color: #d71920;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            background: white;
        }

        th, td {
            border: 1px solid #ddd;
            padding: 12px;
            text-align: left;
        }

        th {
            background: #d71920;
            color: white;
        }

        tr:nth-child(even) {
            background: #f2f2f2;
        }
    </style>
</head>

<body>

    <h1>Sistema de Control de Caducidades OXXO</h1>
    <h2>Listado de productos</h2>

    <table>
        <thead>
            <tr>
                <th>Producto</th>
                <th>Código de barras</th>
                <th>Categoría</th>
                <th>Precio</th>
                <th>Fecha de caducidad</th>
                <th>Cantidad</th>
            </tr>
        </thead>

        <tbody>
            @forelse ($productos as $producto)
                @forelse ($producto->caducidades as $caducidad)
                    <tr>
                        <td>{{ $producto->nombre }}</td>
                        <td>{{ $producto->codigo_barras }}</td>
                        <td>{{ $producto->categoria->nombre ?? 'Sin categoría' }}</td>
                        <td>${{ number_format($producto->precio, 2) }}</td>
                        <td>{{ $caducidad->fecha_caducidad->format('d/m/Y') }}</td>
                        <td>{{ $caducidad->cantidad }}</td>
                    </tr>
                @empty
                    <tr>
                        <td>{{ $producto->nombre }}</td>
                        <td>{{ $producto->codigo_barras }}</td>
                        <td>{{ $producto->categoria->nombre ?? 'Sin categoría' }}</td>
                        <td>${{ number_format($producto->precio, 2) }}</td>
                        <td colspan="2">Sin registro de caducidad</td>
                    </tr>
                @endforelse
            @empty
                <tr>
                    <td colspan="6">No hay productos registrados.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

</body>
</html>