<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detalles de la Categoría</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            max-width: 600px;
            margin: 0 auto;
            padding: 20px;
            background-color: #f5f5f5;
        }
        h1 {
            color: #333;
        }
        .details-container {
            background-color: white;
            padding: 30px;
            border-radius: 8px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }
        .detail-row {
            margin-bottom: 15px;
            padding: 10px;
            border-bottom: 1px solid #eee;
        }
        .detail-label {
            font-weight: bold;
            color: #555;
            display: inline-block;
            width: 150px;
        }
        .detail-value {
            color: #333;
        }
        .btn {
            display: inline-block;
            padding: 10px 20px;
            text-decoration: none;
            border-radius: 4px;
            cursor: pointer;
            border: none;
            font-size: 16px;
            margin-top: 20px;
            margin-right: 10px;
        }
        .btn-primary {
            background-color: #007bff;
            color: white;
        }
        .btn-primary:hover {
            background-color: #0056b3;
        }
        .btn-warning {
            background-color: #ffc107;
            color: #212529;
        }
        .btn-warning:hover {
            background-color: #e0a800;
        }
    </style>
</head>
<body>
    <h1>Detalles de la Categoría</h1>

    <div class="details-container">
        <div class="detail-row">
            <span class="detail-label">ID:</span>
            <span class="detail-value">{{ $categoria->id }}</span>
        </div>
        
        <div class="detail-row">
            <span class="detail-label">Nombre:</span>
            <span class="detail-value">{{ $categoria->nombre }}</span>
        </div>
        
        <div class="detail-row">
            <span class="detail-label">Descripción:</span>
            <span class="detail-value">{{ $categoria->descripcion }}</span>
        </div>
        
        <div class="detail-row">
            <span class="detail-label">Imagen:</span>
            <span class="detail-value">{{ $categoria->imagen ?? 'Sin imagen' }}</span>
        </div>
        
        <div class="detail-row">
            <span class="detail-label">Activo:</span>
            <span class="detail-value">{{ $categoria->activo ? 'Sí' : 'No' }}</span>
        </div>
        
        <div class="detail-row">
            <span class="detail-label">Fecha de Creación:</span>
            <span class="detail-value">{{ $categoria->created_at->format('d/m/Y H:i:s') }}</span>
        </div>
        
        <div class="detail-row">
            <span class="detail-label">Última Actualización:</span>
            <span class="detail-value">{{ $categoria->updated_at->format('d/m/Y H:i:s') }}</span>
        </div>

        <div>
            <a href="{{ route('categorias.index') }}" class="btn btn-primary">Volver al Listado</a>
            <a href="{{ route('categorias.edit', $categoria->id) }}" class="btn btn-warning">Editar</a>
        </div>
    </div>
</body>
</html>
