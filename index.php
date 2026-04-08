<?php
require_once 'config/Conexion.php';

// Extraigo todos los empleados ordenados por ID
$stmt = $pdo->query("SELECT * FROM empleados ORDER BY id DESC");
$empleados = $stmt->fetchAll(PDO::FETCH_ASSOC);

function getBadgeColor($depto) {
    $colors = [
        'Recursos Humanos' => 'bg-danger text-white shadow-sm',
        'Desarrollo' => 'bg-primary text-white shadow-sm',
        'Marketing' => 'bg-warning text-dark shadow-sm',
        'Finanzas' => 'bg-success text-white shadow-sm',
        'Soporte' => 'bg-info text-dark shadow-sm',
        'Ventas' => 'bg-secondary text-white shadow-sm',
        'Dirección' => 'bg-dark text-white shadow-sm'
    ];
    return $colors[$depto] ?? 'bg-light text-dark border';
}
?>

<!DOCTYPE html>
<html lang="es">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Nómina | SGC</title>

        <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">

        <style>
            body {
                font-family: 'Inter', sans-serif;
                background-color: #E3E8EE;
                color: #1f2937;
            }
            .dashboard-container {
                max-width: 1200px;
                margin-top: 40px;
            }
            .card-custom {
                background-color: #ffffff;
                border: 1px solid #d1d5db;
                border-radius: 8px;
                box-shadow: 0 1px 3px 0 rgba(0, 0, 0, 0.1);
            }
            .table-custom {
                margin-bottom: 0;
            }
            .table-custom th {
                font-weight: 700;
                text-transform: uppercase;
                font-size: 0.75rem;
                letter-spacing: 0.05em;
                background-color: #0A2540;
                color: #ffffff;
                border-bottom: none;
                padding: 16px 24px;
            }
            .table-custom thead tr th:first-child {
                border-top-left-radius: 8px;
            }
            .table-custom thead tr th:last-child {
                border-top-right-radius: 8px;
            }
            .table-custom td {
                padding: 16px 24px;
                vertical-align: middle;
                border-bottom: 1px solid #e5e7eb;
                font-size: 0.875rem;
                color: #374151;
            }
            .table-custom tbody tr:hover {
                background-color: #f8fafc;
            }
            .badge-soft {
                padding: 6px 12px;
                border-radius: 4px;
                font-weight: 600;
                font-size: 0.75rem;
            }
            .btn-action {
                border-radius: 4px;
                font-weight: 600;
                font-size: 0.8125rem;
                padding: 6px 14px;
            }
            .btn-dark-custom {
                background-color: #0A2540;
                color: white;
                border: none;
            }
            .btn-dark-custom:hover {
                background-color: #113a64;
                color: white;
            }

            .toast-alert {
                position: fixed;
                top: 24px;
                right: 24px;
                z-index: 1050;
                min-width: 320px;
                box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1);
                border: 1px solid #e5e7eb;
                border-left: 4px solid #10b981;
            }
            .search-box {
                position: relative;
            }
            .search-box i {
                position: absolute;
                left: 12px;
                top: 50%;
                transform: translateY(-50%);
                color: #6b7280;
            }
            .search-box input {
                padding-left: 36px;
                border-radius: 6px;
                border: 1px solid #d1d5db;
                box-shadow: none;
            }
        </style>
    </head>
    <body>

        <?php if (isset($_GET['mensaje'])): ?>
            <div class="alert bg-white toast-alert alert-dismissible fade show d-flex align-items-center" role="alert" id="autoCloseAlert">
                <i class="bi bi-check-circle-fill text-success fs-5 me-3"></i>
                <div>
                    <strong class="d-block text-dark">Notificación del Sistema</strong>
                    <span class="text-muted" style="font-size: 0.85rem;"><?= htmlspecialchars($_GET['mensaje']) ?></span>
                </div>
                <button type="button" class="btn-close m-2" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        <?php endif; ?>

        <div class="container dashboard-container mb-5">

            <div class="row align-items-center mb-4 px-2">
                <div class="col-md-5">
                    <h3 class="fw-bold mb-0 text-dark">Nómina y Beneficios</h3>
                    <p class="text-muted small mb-0">Sistema de Gestión de Colaboradores (SGC)</p>
                </div>

                <div class="col-md-7 d-flex justify-content-end align-items-center gap-3">
                    <div class="search-box w-50">
                        <i class="bi bi-search"></i>
                        <input type="text" id="inputBuscador" class="form-control form-control-sm py-2" placeholder="Buscar por nombre o departamento...">
                    </div>

                    <button type="button" class="btn btn-dark-custom btn-action px-3 py-2" data-bs-toggle="modal" data-bs-target="#modalNuevoRegistro">
                        <i class="bi bi-person-plus-fill"></i> Registrar Alta
                    </button>
                </div>
            </div>

            <div class="card card-custom">
                <div class="table-responsive">
                    <table class="table table-borderless table-custom w-100" id="tablaEmpleados">
                        <thead>
                            <tr>
                                <th class="text-center" width="5%">ID</th>
                                <th width="25%">Colaborador</th>
                                <th width="20%">Departamento</th>
                                <th width="15%">Ingreso</th>
                                <th class="text-end" width="35%">Operaciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($empleados as $emp): ?>
                                <tr>
                                    <td class="text-center fw-medium text-muted">#<?= str_pad($emp['id'], 3, '0', STR_PAD_LEFT) ?></td>
                                    <td class="fw-semibold">
                                        <?= htmlspecialchars($emp['nombre'] . ' ' . $emp['apellido']) ?>
                                    </td>
                                    <td>
                                        <span class="badge badge-soft <?= getBadgeColor($emp['departamento']) ?>">
                                            <?= htmlspecialchars($emp['departamento']) ?>
                                        </span>
                                    </td>
                                    <td class="text-muted">
                                        <?= date('M d, Y', strtotime($emp['fecha_ingreso'])) ?>
                                    </td>
                                    <td class="text-end">
                                        <form action="logic/Procesar.php" method="POST" class="m-0 p-0">
                                            <input type="hidden" name="id_empleado" value="<?= $emp['id'] ?>">
                                            <input type="hidden" name="nombre_empleado" value="<?= htmlspecialchars($emp['nombre'] . ' ' . $emp['apellido']) ?>">

                                            <button type="submit" name="accion" value="aguinaldo" class="btn btn-outline-success btn-action me-2">
                                                <i class="bi bi-cash-stack"></i> Aguinaldo
                                            </button>
                                            <button type="submit" name="accion" value="vacaciones" class="btn btn-outline-primary btn-action">
                                                <i class="bi bi-calendar2-week"></i> Vacaciones
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div class="modal fade" id="modalNuevoRegistro" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content" style="border: none; border-radius: 8px; box-shadow: 0 10px 15px -3px rgba(0,0,0,0.1);">
                    <div class="modal-header" style="background-color: #0A2540; color: white; border-top-left-radius: 8px; border-top-right-radius: 8px;">
                        <h5 class="modal-title fs-6 fw-bold text-uppercase"><i class="bi bi-person-plus"></i> Alta de Colaborador</h5>
                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <form action="logic/Procesar.php" method="POST">
                        <div class="modal-body p-4">
                            <input type="hidden" name="accion" value="nuevo">
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label class="form-label small fw-semibold text-muted">Nombre</label>
                                    <input type="text" name="nombre" class="form-control" required placeholder="Ej. Juan">
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label small fw-semibold text-muted">Apellido</label>
                                    <input type="text" name="apellido" class="form-control" required placeholder="Ej. Pérez">
                                </div>
                                <div class="col-12">
                                    <label class="form-label small fw-semibold text-muted">Departamento</label>
                                    <select name="departamento" class="form-select" required>
                                        <option value="" disabled selected>Seleccione un área...</option>
                                        <option value="Recursos Humanos">Recursos Humanos</option>
                                        <option value="Desarrollo">Desarrollo</option>
                                        <option value="Marketing">Marketing</option>
                                        <option value="Finanzas">Finanzas</option>
                                        <option value="Soporte">Soporte</option>
                                        <option value="Ventas">Ventas</option>
                                        <option value="Dirección">Dirección</option>
                                    </select>
                                </div>
                                <div class="col-12">
                                    <label class="form-label small fw-semibold text-muted">Fecha de Ingreso</label>
                                    <input type="date" name="fecha_ingreso" class="form-control" required value="<?= date('Y-m-d') ?>">
                                </div>
                            </div>
                        </div>
                        <div class="modal-footer bg-light" style="border-bottom-left-radius: 8px; border-bottom-right-radius: 8px;">
                            <button type="button" class="btn btn-light border" data-bs-dismiss="modal">Cancelar</button>
                            <button type="submit" class="btn btn-dark-custom fw-semibold">Guardar Registro</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
        <script>
            // Lógica Senior 1: Autodestrucción de la alerta
            document.addEventListener('DOMContentLoaded', function () {
                const alertNode = document.getElementById('autoCloseAlert');
                if (alertNode) {
                    setTimeout(() => {
                        const alert = new bootstrap.Alert(alertNode);
                        alert.close();
                        window.history.replaceState({}, document.title, window.location.pathname);
                    }, 5000);
                }
            });

            // Lógica Senior 2: Buscador en tiempo real (Client-side filtering)
            document.getElementById('inputBuscador').addEventListener('keyup', function () {
                let filter = this.value.toLowerCase();
                let rows = document.querySelectorAll('#tablaEmpleados tbody tr');

                rows.forEach(row => {
                    // Convierte el texto de toda la fila a minúsculas
                    let text = row.innerText.toLowerCase();
                    // Si el texto de la fila incluye lo que escribiste, la muestra, si no, la oculta
                    row.style.display = text.includes(filter) ? '' : 'none';
                });
            });
        </script>
    </body>
</html>