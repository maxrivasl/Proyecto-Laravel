<!doctype html>
<html lang="es">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Gestión de Proyectos</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
      body {
        background: linear-gradient(135deg, #e3f2fd, #bbdefb);
        min-height: 100vh;
        display: flex;
        align-items: center;
        justify-content: center;
      }

      .card {
        border: none;
        border-radius: 20px;
        box-shadow: 0 8px 16px rgba(0,0,0,0.1);
        transition: transform 0.2s ease;
      }

      .card:hover {
        transform: translateY(-4px);
      }

      .card-header {
        border-top-left-radius: 20px;
        border-top-right-radius: 20px;
        font-weight: bold;
        font-size: 1.25rem;
      }

      .btn-custom {
        border-radius: 10px;
        font-weight: 500;
        width: 100%;
      }

      h1 {
        font-weight: 700;
        color: #0d47a1;
      }

      label {
        font-weight: 500;
      }
    </style>
  </head>

  <body>
    <div class="container">
      <div class="text-center mb-5">
        <h1>Proyecto</h1>
        <p class="text-muted">Actualiza, elimina o crea nuevos proyectos fácilmente.</p>
      </div>

      <div class="row g-4">
        {{-- Update Valores --}}
        <div class="col-md-4">
          <div class="card">
            <div class="card-header bg-primary text-white text-center">
              Actualizar Datos
            </div>
            <div class="card-body">
              <form id="formEditProject">
                <div class="mb-3">
                  <label for="id" class="form-label">ID del Proyecto</label>
                  <input type="number" class="form-control" id="id" name="id" placeholder="Ejemplo: 12" required>
                </div>
                <button type="submit" class="btn btn-primary btn-custom">Buscar para Actualizar</button>
              </form>
            </div>
          </div>
        </div>

        {{--Delete --}}
        <div class="col-md-4">
          <div class="card">
            <div class="card-header bg-danger text-white text-center">
              Eliminar Datos
            </div>
            <div class="card-body">
              <form id="formDeleteProject">
                <div class="mb-3">
                  <label for="id_delete" class="form-label">ID del Proyecto</label>
                  <input type="number" class="form-control" id="id_delete" name="id_delete" placeholder="Ejemplo: 7" required>
                </div>
                <button type="submit" class="btn btn-danger btn-custom">Buscar para Eliminar</button>
              </form>
            </div>
          </div>
        </div>

        {{--Ingresar Valores --}}
        <div class="col-md-4">
          <div class="card">
            <div class="card-header bg-success text-white text-center">
              Ingreso de Datos
            </div>
            <div class="card-body">
              <form action="{{ route('projects.store') }}" method="POST">
                @csrf
                <div class="mb-3">
                  <label for="nombre" class="form-label">Nombre del Proyecto</label>
                  <input type="text" class="form-control" id="nombre" name="nombre" placeholder="Ingrese el nombre del proyecto" required>
                </div>

                <div class="mb-3">
                  <label for="descripcion" class="form-label">Descripción</label>
                  <textarea class="form-control" id="descripcion" name="descripcion" rows="3" placeholder="Ingrese una breve descripción"></textarea>
                </div>

                <button type="submit" class="btn btn-success btn-custom">Guardar Proyecto</button>
              </form>
            </div>
          </div>
        </div>
      </div>
    </div>

    {{-- Scripts --}}
    <script>
      document.getElementById('formEditProject').addEventListener('submit', function (e) {
        e.preventDefault();
        const id = document.getElementById('id').value;
        if (id) {
          window.location.href = `/projects/${id}/edit`;
        } else {
          alert('Por favor, ingrese un ID válido.');
        }
      });

      document.getElementById('formDeleteProject').addEventListener('submit', function (e) {
        e.preventDefault();
        const id = document.getElementById('id_delete').value;
        if (id) {
          const form = document.createElement('form');
          form.method = 'POST';
          form.action = `/projects/${id}`;

          const csrf = document.createElement('input');
          csrf.type = 'hidden';
          csrf.name = '_token';
          csrf.value = '{{ csrf_token() }}';

          const method = document.createElement('input');
          method.type = 'hidden';
          method.name = '_method';
          method.value = 'DELETE';

          form.appendChild(csrf);
          form.appendChild(method);
          document.body.appendChild(form);
          form.submit();
        } else {
          alert('Por favor, ingrese un ID válido.');
        }
      });
    </script>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
  </body>
</html>