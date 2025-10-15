<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Bootstrap demo</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
  </head>
  <body>
    <div class="container text-center">
        <div class="row">
            <div class="col">
          </div>
            <div class="col">
          </div>
        </div>
        <div class="row">
            <div class="col">
        </div>
            <div class="col">
                <form action="{{ route('projects.destroy', $proyecto->id) }}" method="post">
                @csrf
                @method('DELETE')
                <div class="mb-3">
                    <label for="nombre" class="form-label">Nombre del Proyecto</label>
                    <input class="form-control" name="nombre" id="nombre" type="text" value="{{ $proyecto->nombre }}" aria-label="Titulo del proyecto" readonly>
                </div>
                <div class="mb-3">
                    <label for="descripcion" class="form-label">Descripción del Proyecto</label>
                    <textarea class="form-control" id="descripcion" name="descripcion" rows="3" readonly>{{ $proyecto->descripcion }}</textarea>
                </div>
                <button type="submit" class="btn btn-danger">Confirmar Eliminación</button>
            </form>
            </div>
        <div class="col">
          </div>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
  </body>
</html>