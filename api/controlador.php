<?php
// Valida cada petición y llama al modelo. Devuelve [código HTTP, datos].

require_once __DIR__ . '/modelo.php';

const TITULO_MAXIMO = 200;

function atender(string $metodo, array $consulta, array $cuerpo): array
{
    $id = filter_var($cuerpo['id'] ?? $consulta['id'] ?? null, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);

    switch ($metodo) {
        case 'GET':
            if (!isset($consulta['id'])) {
                return [200, obtenerTareas()];
            }
            return $id ? encontrada(obtenerTarea($id)) : error(400, 'id no válido');

        case 'POST':
            $titulo = limpiarTitulo($cuerpo['titulo'] ?? null);
            return $titulo === null ? errorTitulo() : [201, crearTarea($titulo)];

        case 'PUT':
        case 'PATCH':
            if (!$id) {
                return error(400, 'id requerido');
            }
            $titulo = null;
            if (isset($cuerpo['titulo']) && ($titulo = limpiarTitulo($cuerpo['titulo'])) === null) {
                return errorTitulo();
            }
            $completada = $cuerpo['completada'] ?? null;
            if ($completada !== null && !is_bool($completada)) {
                return error(400, 'completada debe ser true o false');
            }
            return encontrada(actualizarTarea($id, $titulo, $completada));

        case 'DELETE':
            if (!$id) {
                return error(400, 'id requerido');
            }
            return eliminarTarea($id) ? [200, ['ok' => true]] : error(404, 'Tarea no encontrada');

        default:
            return error(405, 'Método no permitido');
    }
}

function limpiarTitulo(mixed $titulo): ?string
{
    $titulo = is_string($titulo) ? trim($titulo) : '';
    // iconv_strlen evita depender de mbstring, que la imagen de Docker no garantiza
    $largo = @iconv_strlen($titulo, 'UTF-8');

    return $largo && $largo <= TITULO_MAXIMO ? $titulo : null;
}

function error(int $estado, string $mensaje): array
{
    return [$estado, ['error' => $mensaje]];
}

function errorTitulo(): array
{
    return error(400, 'titulo es requerido y admite hasta ' . TITULO_MAXIMO . ' caracteres');
}

function encontrada(array|false $tarea): array
{
    return $tarea ? [200, $tarea] : error(404, 'Tarea no encontrada');
}
