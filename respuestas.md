
## Conexión a la Base de Datos

La conexión se realiza utilizando `mysqli` en PHP:

```php
$conexion = new mysqli("127.0.0.1", "root", "", "alquiler_autos", 3307);

if ($conexion->connect_error) {
    die("Error de conexión: " . $conexion->connect_error);
}
```

### Validación de conexión

Se valida mediante la propiedad `connect_error`.
Si los datos de conexión son incorrectos, el sistema muestra un error y detiene la ejecución, evitando que la aplicación continúe con fallos.

---

## Diferencia entre $_GET y $_POST

###  $_GET

* Envía datos a través de la URL
* Visible en el navegador
* Se utiliza para consultas

**Ejemplo en el proyecto:**

```php
detalle.php?id=1
```

---

###  $_POST

* Envía datos de forma oculta
* Más seguro
* Se usa para formularios

**Ejemplo en el proyecto:**

* Login
* Registro de usuarios
* Ingreso de datos

## Tu app va a usarse en una empresa de la zona oriental. ¿Qué riesgos de seguridad identificas en una app web con BD que maneja datos de los usuarios? ¿Cómo los mitigarían?

## Seguridad en la Aplicación

### Riesgos identificados:

* Inyección SQL
* Robo de contraseñas
* Acceso no autorizado
* Manipulación de datos

### Soluciones implementadas:

* Uso de `password_hash()` y `password_verify()`
* Validación de sesiones (`$_SESSION`)
* Restricción de acceso a usuarios autenticados
* Validación de campos en formularios

---

## Diccionario de Datos

### Tabla: usuarios

| Columna  | Tipo de dato | Límite | ¿Es nulo? | Descripción           |
| -------- | ------------ | ------ | --------- | --------------------- |
| id       | INT          | -      | NO        | Identificador único   |
| nombre   | VARCHAR      | 50     | NO        | Nombre del usuario    |
| correo   | VARCHAR      | 50     | NO        | Correo electrónico    |
| password | VARCHAR      | 255    | NO        | Contraseña encriptada |
| rol      | VARCHAR      | 20     | NO        | Tipo de usuario       |

---

### Tabla: vehiculos

| Columna     | Tipo de dato | Límite | ¿Es nulo? | Descripción             |
| ----------- | ------------ | ------ | --------- | ----------------------- |
| id          | INT          | -      | NO        | Identificador           |
| marca       | VARCHAR      | 50     | NO        | Marca del vehículo      |
| modelo      | VARCHAR      | 50     | NO        | Modelo                  |
| anio        | INT          | -      | NO        | Año del vehículo        |
| tipo        | VARCHAR      | 50     | NO        | Tipo (SUV, Sedan, etc.) |
| transmision | VARCHAR      | 20     | NO        | Tipo de transmisión     |
| estado      | VARCHAR      | 20     | NO        | Disponibilidad          |

---

### Tabla: alquileres

| Columna     | Tipo de dato | Límite | ¿Es nulo? | Descripción           |
| ----------- | ------------ | ------ | --------- | --------------------- |
| id          | INT          | -      | NO        | Identificador         |
| cliente     | VARCHAR      | 50     | NO        | Nombre del cliente    |
| fecha       | DATE         | -      | NO        | Fecha de alquiler     |
| dias        | INT          | -      | NO        | Días de renta         |
| nota        | TEXT         | -      | SÍ        | Observaciones         |
| vehiculo_id | INT          | -      | NO        | Relación con vehículo |

## integrantes
## Roobin Edgardo Sorto Hernandez SMSS089524
## Justin Steven Franco Martinez SMSS088124
