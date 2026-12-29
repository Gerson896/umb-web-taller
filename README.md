<p align="center"><picture><source media="(max-width: 767px) and (prefers-color-scheme: light)" srcset="docs/banner-light-mobile.svg"><source media="(max-width: 767px)" srcset="docs/banner-dark-mobile.svg"><source media="(prefers-color-scheme: light)" srcset="docs/banner-light.svg"><img src="docs/banner-dark.svg" width="100%" alt="Tareas Umb / Api: API REST para gestionar tareas, lista para desplegar con Docker."></picture></p>

Backend de un taller de desarrollo web: una API en PHP, sin frameworks, que crea, consulta, actualiza y elimina tareas en PostgreSQL. La interfaz está en **[umb-frontend-react](https://github.com/Gerson896/umb-frontend-react)**.

## Arquitectura

```mermaid
flowchart LR
    F[Frontend React] -->|JSON por HTTP| I[index.php<br/>entrada y CORS]
    subgraph D[Contenedor Docker: PHP 8.2 + Apache]
        I --> K[controlador.php<br/>validación]
        K --> M[modelo.php<br/>consultas]
        M --> C[db.php<br/>conexión PDO]
    end
    C -->|SQL| P[(PostgreSQL)]
```

## Endpoints

Todas las operaciones usan la raíz `/` y responden en JSON:

| Método | Entrada | Resultado |
|---|---|---|
| `GET` | ninguna | Todas las tareas, de la más nueva a la más antigua |
| `GET` | `?id=1` | Una tarea, o `404` |
| `POST` | `{"titulo": "Estudiar"}` | `201` con la tarea creada |
| `PATCH` o `PUT` | `{"id": 1, "completada": true}` | Actualiza `titulo`, `completada` o ambos |
| `DELETE` | `?id=1` o `{"id": 1}` | `{"ok": true}` |

Los datos no válidos devuelven `400`; una tarea inexistente, `404`; un método no admitido, `405`. `login.php` guarda un nombre de usuario en la sesión como ejercicio, pero no comprueba contraseñas ni protege la API.

## Una petición por dentro

```mermaid
sequenceDiagram
    participant R as React
    participant I as controlador.php
    participant M as modelo.php
    participant P as PostgreSQL
    R->>I: POST / con el título
    I->>I: Valida que haya título
    I->>M: crearTarea(titulo)
    M->>P: INSERT con parámetros
    P-->>M: Fila creada
    M-->>I: id, titulo, completada, created_at
    I-->>R: JSON
```

## Ejecutarlo

Con Docker, la API y la base de datos se levantan juntas y la tabla se crea sola:

```bash
git clone https://github.com/Gerson896/umb-web-taller.git
cd umb-web-taller
docker compose up --build
```

La API queda en `http://localhost:8080`:

```bash
curl -X POST http://localhost:8080 -H "Content-Type: application/json" -d '{"titulo":"Mi primera tarea"}'
```

Para usar otra base de datos, ejecuta [`database/schema.sql`](database/schema.sql) en ella y define estas variables:

| Variable | Uso |
|---|---|
| `DATABASE_URL` | Conexión completa: `postgres://usuario:clave@host:5432/base` |
| `DB_HOST`, `DB_PORT`, `DB_NAME`, `DB_USER`, `DB_PASS` | Alternativa a `DATABASE_URL` |
| `CORS_ORIGIN` | Dominio que puede usar la API desde el navegador; por defecto, cualquiera |

## Estructura

```text
├── api/
│   ├── index.php         Entrada: CORS y respuesta en JSON
│   ├── controlador.php   Validación y reparto por método
│   ├── modelo.php        Consultas sobre las tareas
│   ├── db.php            Conexión a PostgreSQL
│   └── login.php         Ejercicio de sesiones
├── database/schema.sql
├── docker-compose.yml
└── Dockerfile
```

> [!NOTE]
> Es un proyecto académico: las tareas son públicas para quien conozca la dirección de la API, porque no tiene autenticación.

---

<p align="center"><a href="https://github.com/Gerson896">Gerson Chamorro</a> · <a href="https://gerson-chamorro-portfolio.web.app/">Portafolio</a></p>
