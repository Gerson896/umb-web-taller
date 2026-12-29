<?php
// Consultas sobre la tabla tareas.

require_once __DIR__ . '/db.php';

const COLUMNAS = 'id, titulo, completada, created_at';

function crearTarea(string $titulo): array
{
    $stmt = getPDO()->prepare('INSERT INTO tareas (titulo) VALUES (:titulo) RETURNING ' . COLUMNAS);
    $stmt->execute([':titulo' => $titulo]);

    return $stmt->fetch();
}

function obtenerTareas(): array
{
    return getPDO()->query('SELECT ' . COLUMNAS . ' FROM tareas ORDER BY id DESC')->fetchAll();
}

function obtenerTarea(int $id): array|false
{
    $stmt = getPDO()->prepare('SELECT ' . COLUMNAS . ' FROM tareas WHERE id = :id');
    $stmt->execute([':id' => $id]);

    return $stmt->fetch();
}

/** Los campos en null no se modifican. */
function actualizarTarea(int $id, ?string $titulo, ?bool $completada): array|false
{
    $cambios = [];
    if ($titulo !== null) {
        $cambios[] = 'titulo = :titulo';
    }
    if ($completada !== null) {
        $cambios[] = 'completada = :completada';
    }
    if (!$cambios) {
        return obtenerTarea($id);
    }

    $stmt = getPDO()->prepare('UPDATE tareas SET ' . implode(', ', $cambios) . ' WHERE id = :id RETURNING ' . COLUMNAS);
    $stmt->bindValue(':id', $id, PDO::PARAM_INT);
    if ($titulo !== null) {
        $stmt->bindValue(':titulo', $titulo);
    }
    if ($completada !== null) {
        // Con execute([...]) false se envía como '' y PostgreSQL lo rechaza
        $stmt->bindValue(':completada', $completada, PDO::PARAM_BOOL);
    }
    $stmt->execute();

    return $stmt->fetch();
}

function eliminarTarea(int $id): bool
{
    $stmt = getPDO()->prepare('DELETE FROM tareas WHERE id = :id');
    $stmt->execute([':id' => $id]);

    return $stmt->rowCount() > 0;
}
