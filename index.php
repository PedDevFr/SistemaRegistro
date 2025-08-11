<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-LN+7fdVzj6u52u30Kp6M/trliBMCMKTyK833zpbD+pXdCLuTusPj697FH4R/5mcr" crossorigin="anonymous">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js" integrity="sha384-ndDqU0Gzau9qJ1lfW4pNLlhNTkCfHzAVBReH9diLvGRem5+R9g2FzA8ZGN954O5Q" crossorigin="anonymous"></script>
    <title>Formulario Ingreso</title>
</head>
<body>
    <div class="container py-5">
        <div class="row">
            <div class="col-md-4">
                <h1 class="text-center fs-3">Formulario Clientes</h1>
                <form id="form-persona" class="">
                    <div class="mb-3 row">
                        <div class="col-md-8">
                            <label for="nombre" class="form-label">Nombre</label>
                            <input type="text" name="name" id="nombre" class="form-control" required>
                        </div>
                    </div>
                    <div class="mb-3 row">
                        <div class="col-md-4">
                            <label for="dni" class="form-label">DNI (8 dígitos)</label>
                            <input type="text" name="dni" id="dni" class="form-control" maxlength="8" required>
                        </div>
                    </div>
                    <div class="mb-3 row">
                        <div class="col-auto">
                            <label for="nac" class="form-label">Fecha de Nacimiento</label>
                            <input type="date" name="fec_nac" id="nac" class="form-control" required>
                        </div>    
                    </div>
                    <div class="mb-3 row">
                        <div class="col-auto">
                            <label class="form-label">
                                <input type="checkbox" name="conformidad" class="form-check-input" required> Confirmo el ingreso de información
                        </label>
                        </div> 
                    </div>
                    <div class="mb-3">
                        <button class="btn btn-success">Crear Cliente</button>
                    </div>
                </form>
            </div>
            <div class="col-md-8">
                <h2 class="text-center fs-3">Tabla Clientes</h2>
                <table class="table table-bordered text-center" id="table-persona">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Nombre</th>
                            <th>DNI</th>
                            <th>Fecha de Nacimiento</th>
                            <th>Conformidad</th>
                            <th>Acción</th>
                        </tr>
                    </thead>
                    <tbody></tbody>
                </table>
            </div>
        </div>         
    </div>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="js/app.js"></script>
</body>
</html>




