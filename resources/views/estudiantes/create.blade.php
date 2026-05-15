<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registrar Estudiante</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <div class="container mt-5">
        <div class="card shadow" style="max-width: 600px; margin: 0 auto;">
            <div class="card-header bg-success text-white">
                <h4 class="mb-0">Registrar Nuevo Estudiante</h4>
            </div>
            <div class="card-body">
                <form action="{{ route('estudiantes.store') }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label font-weight-bold">Nombres Completos</label>
                        <input type="text" name="nombres_completos" class="form-control" placeholder="Ej: Miguel Jiménez" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Número de Identificación</label>
                        <input type="number" name="identificacion" class="form-control" placeholder="Ej: 1042XXXX" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Curso / Programa</label>
                        <input type="text" name="curso" class="form-control" placeholder="Ej: Desarrollo de Software">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Edad</label>
                        <input type="number" name="edad" class="form-control" placeholder="Ej: 22">
                    </div>
                    <div class="d-flex justify-content-end gap-2">
                        <a href="{{ route('estudiantes.index') }}" class="btn btn-secondary">Cancelar</a>
                        <button type="submit" class="btn btn-success">Guardar Estudiante</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</body>
</html>
