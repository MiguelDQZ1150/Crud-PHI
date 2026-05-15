<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar Estudiante</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <div class="container mt-5">
        <div class="card shadow" style="max-width: 600px; margin: 0 auto;">
            <div class="card-header bg-warning text-dark">
                <h4 class="mb-0">Modificar Datos del Estudiante</h4>
            </div>
            <div class="card-body">
                <form action="{{ route('estudiantes.update', $estudiante->id) }}" method="POST">
                    @csrf
                    @method('PUT')
                    
                    <div class="mb-3">
                        <label class="form-label">Nombres Completos</label>
                        <input type="text" name="nombres_completos" value="{{ $estudiante->nombres_completos }}" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Número de Identificación</label>
                        <input type="text" name="identificacion" value="{{ $estudiante->identificacion }}" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Curso / Programa</label>
                        <input type="text" name="curso" value="{{ $estudiante->curso }}" class="form-control">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Edad</label>
                        <input type="number" name="edad" value="{{ $estudiante->edad }}" class="form-control">
                    </div>
                    <div class="d-flex justify-content-end gap-2">
                        <a href="{{ route('estudiantes.index') }}" class="btn btn-secondary">Cancelar</a>
                        <button type="submit" class="btn btn-primary">Actualizar Cambios</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</body>
</html>