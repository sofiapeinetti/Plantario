# GreenKeeper

Sistema web para gestionar plantas, organizar sus cuidados y realizar un seguimiento de las tareas de mantenimiento.

## Funcionalidades

- Registro, consulta, modificación y eliminación de plantas.
- Clasificación de plantas propias y deseadas.
- Organización mediante grupos personalizables.
- Fichas individuales con información de cada especie.
- Registro de necesidades de luz, agua y nutrientes.
- Configuración de frecuencia y fecha del último riego.
- Agenda diaria de plantas que requieren riego.

## Tecnologías

- **Frontend:** HTML5, CSS3 y jQuery.
- **Backend:** PHP 8.3.
- **Base de datos:** MySQL 8.
- **Conexión a datos:** PDO.
- **Comunicación:** AJAX y JSON.
- **Control de versiones:** Git.

## Arquitectura

Aplicación organizada en tres capas:

1. **Presentación:** interfaz y comunicación con el backend.
2. **Lógica de negocio:** procesamiento de solicitudes, validaciones y reglas de aplicación.
3. **Datos:** persistencia y consultas a la base de datos.

## Estructura

```text
greenkeeper/
├── public/
│   ├── index.html
│   ├── css/
│   └── js/
├── backend/
│   ├── config/
│   ├── models/
│   ├── controllers/
│   └── api/
├── database/
│   └── schema.sql
├── .gitignore
└── README.md
```

## Instalación y ejecución

1. Crear la base de datos ejecutando `database/schema.sql`.
2. Configurar las credenciales de conexión en `backend/config/database.php`.
3. Iniciar el servidor PHP desde el directorio raíz:

```bash
php -S localhost:8000 -t public
```

4. Abrir `http://localhost:8000` en el navegador.

## Alcance

La primera versión contempla la gestión de plantas, grupos y programación de riegos. Las funcionalidades adicionales podrán incorporarse posteriormente.
