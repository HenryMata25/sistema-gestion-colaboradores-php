<?php

require_once '../config/Conexion.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $accion = $_POST['accion'];
    $mensaje = "";

    // 1. Lógica para Registrar un Nuevo Empleado
    if ($accion === 'nuevo') {
        $nombre = $_POST['nombre'];
        $apellido = $_POST['apellido'];
        $departamento = $_POST['departamento'];
        $fecha_ingreso = $_POST['fecha_ingreso'];

        $stmt = $pdo->prepare("INSERT INTO empleados (nombre, apellido, departamento, fecha_ingreso) VALUES (:nombre, :apellido, :departamento, :fecha_ingreso)");
        $stmt->execute([
            'nombre' => $nombre,
            'apellido' => $apellido,
            'departamento' => $departamento,
            'fecha_ingreso' => $fecha_ingreso
        ]);

        $mensaje = "Alta exitosa: $nombre $apellido fue registrado en el área de $departamento.";
    }

    // 2. Lógica para el Aguinaldo
    elseif ($accion === 'aguinaldo') {
        $id_empleado = $_POST['id_empleado'];
        $nombre_empleado = $_POST['nombre_empleado'];

        $stmt = $pdo->prepare("SELECT SUM(salario_reportado) as total_salarios FROM salarios WHERE id_empleado = :id_empleado");
        $stmt->execute(['id_empleado' => $id_empleado]);
        $resultado = $stmt->fetch(PDO::FETCH_ASSOC);

        $total_devengado = $resultado['total_salarios'] ?? 0;

        if ($total_devengado > 0) {
            $aguinaldo = $total_devengado / 12;
            $mensaje = "Aguinaldo calculado para $nombre_empleado: $" . number_format($aguinaldo, 2) . " USD.";
        } else {
            $mensaje = "El colaborador $nombre_empleado no tiene registros de salario activos.";
        }
    }

    // 3. Lógica para las Vacaciones
    elseif ($accion === 'vacaciones') {
        $id_empleado = $_POST['id_empleado'];
        $nombre_empleado = $_POST['nombre_empleado'];

        $stmt = $pdo->prepare("SELECT fecha_ingreso FROM empleados WHERE id = :id_empleado");
        $stmt->execute(['id_empleado' => $id_empleado]);
        $empleado = $stmt->fetch(PDO::FETCH_ASSOC);

        $fecha_ingreso = new DateTime($empleado['fecha_ingreso']);
        $fecha_actual = new DateTime();
        $diferencia = $fecha_actual->diff($fecha_ingreso);

        $meses_trabajados = ($diferencia->y * 12) + $diferencia->m;
        $dias_vacaciones = $meses_trabajados;

        $mensaje = "Solicitud aprobada: A $nombre_empleado le corresponden $dias_vacaciones días de vacaciones.";
    }

    // Redirigir siempre de vuelta al inicio con la notificación lista
    header("Location: ../index.php?mensaje=" . urlencode($mensaje));
    exit();
}
?>