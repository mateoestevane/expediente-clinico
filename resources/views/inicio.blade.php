<!doctype html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Inicio | Expedientes Clínicos</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <style>
        body { background-color: #f5f7f9; }
        .navbar-brand { letter-spacing: .01em; }
        .section-card { border: 1px solid #e4e9ee; }
    </style>
</head>
<body>
    <header>
        <nav class="navbar navbar-expand-lg bg-white border-bottom">
            <div class="container">
                <a class="navbar-brand fw-semibold text-primary" href="{{ route('inicio') }}">Expedientes Clínicos</a>
                <div class="d-flex align-items-center gap-3">
                    <span class="small text-secondary d-none d-sm-inline">Sistema de la clínica</span>
                    <span class="badge text-bg-light border text-secondary">Inicio</span>
                </div>
            </div>
        </nav>
    </header>

    <main class="container py-4 py-md-5">
        <div class="mb-4">
            <h1 class="h3 fw-semibold mb-2">Bienvenido al sistema</h1>
            <p class="text-secondary mb-0">Un espacio para organizar pacientes, citas y expedientes clínicos.</p>
        </div>

        <div class="row g-3 mb-4" aria-label="Resumen del día">
            <div class="col-12 col-md-4">
                <div class="card section-card h-100 shadow-sm">
                    <div class="card-body">
                        <p class="text-secondary mb-2">Citas de hoy</p>
                        <p class="h4 mb-1">—</p>
                        <small class="text-secondary">Disponible al implementar la agenda</small>
                    </div>
                </div>
            </div>
            <div class="col-12 col-md-4">
                <div class="card section-card h-100 shadow-sm">
                    <div class="card-body">
                        <p class="text-secondary mb-2">Pacientes registrados</p>
                        <p class="h4 mb-1">—</p>
                        <small class="text-secondary">Disponible al implementar pacientes</small>
                    </div>
                </div>
            </div>
            <div class="col-12 col-md-4">
                <div class="card section-card h-100 shadow-sm">
                    <div class="card-body">
                        <p class="text-secondary mb-2">Consultas finalizadas hoy</p>
                        <p class="h4 mb-1">—</p>
                        <small class="text-secondary">Disponible al implementar consultas</small>
                    </div>
                </div>
            </div>
        </div>

        <section class="mb-4" aria-labelledby="accesos-heading">
            <h2 id="accesos-heading" class="h5 mb-3">Áreas principales</h2>
            <div class="row g-3">
                <div class="col-12 col-md-6 col-lg-3">
                    <div class="card section-card h-100">
                        <div class="card-body">
                            <h3 class="h6 fw-semibold">Pacientes</h3>
                            <p class="small text-secondary mb-3">Registrar pacientes y consultar sus datos generales.</p>
                            <span class="badge text-bg-light border text-secondary">Próximamente</span>
                        </div>
                    </div>
                </div>
                <div class="col-12 col-md-6 col-lg-3">
                    <div class="card section-card h-100">
                        <div class="card-body">
                            <h3 class="h6 fw-semibold">Citas</h3>
                            <p class="small text-secondary mb-3">Programar atenciones y revisar la agenda de la clínica.</p>
                            <span class="badge text-bg-light border text-secondary">Próximamente</span>
                        </div>
                    </div>
                </div>
                <div class="col-12 col-md-6 col-lg-3">
                    <div class="card section-card h-100">
                        <div class="card-body">
                            <h3 class="h6 fw-semibold">Expedientes</h3>
                            <p class="small text-secondary mb-3">Revisar antecedentes e historial de consultas.</p>
                            <span class="badge text-bg-light border text-secondary">Próximamente</span>
                        </div>
                    </div>
                </div>
                <div class="col-12 col-md-6 col-lg-3">
                    <div class="card section-card h-100">
                        <div class="card-body">
                            <h3 class="h6 fw-semibold">Usuarios</h3>
                            <p class="small text-secondary mb-3">Administrar al personal médico y de recepción.</p>
                            <span class="badge text-bg-light border text-secondary">Próximamente</span>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <section class="card section-card" aria-labelledby="agenda-heading">
            <div class="card-body p-4">
                <h2 id="agenda-heading" class="h5 mb-2">Agenda del día</h2>
                <p class="text-secondary mb-0">Cuando se registren citas, aquí aparecerán las atenciones programadas para hoy.</p>
            </div>
        </section>
    </main>

    <footer class="container pb-4 text-secondary small">
        Sistema de expedientes clínicos
    </footer>
</body>
</html>
