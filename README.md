# TPE WEB 2 - Cine | Parte 3

Trabajo Práctico Especial de Web 2 - 2026  
Sede Lobería

## Integrantes

- Thiago Leonel Martinez - teaxmartinez2025@gmail.com
- Evelyn Rojas Alem - Evelynalemr@gmail.com

## Descripción

La tercera parte del Trabajo Práctico Especial consiste en una API REST desarrollada en PHP, utilizando arquitectura MVC, PDO y MySQL. Continúa la temática del cine de las entregas anteriores y permite integrar la gestión de clientes y entradas con otros sistemas mediante peticiones HTTP y respuestas JSON.

La API se encuentra en un repositorio independiente y comparte la base de datos `tp_especialweb` con las partes anteriores. No requiere un frontend para su utilización; puede consumirse mediante Postman.

## Modelo de datos

La relación principal es **CLIENTE 1:N ENTRADA**: un cliente puede tener cero o muchas entradas y cada entrada pertenece a un único cliente.

### CLIENTE

- `id_cliente`: clave primaria.
- `socio`: indica si el cliente es socio (0 o 1).
- `nombre`: nombre del cliente.
- `fecha_nacimiento`: fecha de nacimiento.

### ENTRADA

- `id_entrada`: clave primaria.
- `valor_final`: valor de la entrada.
- `tipo_entrada`: tipo de entrada.
- `descuento_aplicado`: descuento aplicado.
- `CLIENTE_id_cliente`: clave foránea hacia CLIENTE.

### USUARIO

- `id_usuario`: clave primaria.
- `usuario`: nombre de usuario único.
- `password`: contraseña almacenada mediante hash.

## Arquitectura

- **Model:** acceso y modificación de datos mediante PDO y consultas preparadas.
- **Controller:** procesamiento de peticiones, validación de campos obligatorios y coordinación con los modelos.
- **View:** `JSONView.php` genera respuestas JSON y establece los códigos HTTP.
- **Helpers:** gestión de encabezados de autenticación, generación y verificación de tokens.
- **Router:** asociación de métodos HTTP y rutas con los controladores.

## Instalación y ejecución

### 1. Clonar el repositorio

```bash
git clone https://github.com/evelyn-r123/TPE_WEB2_PARTE3.git
```

Ubicar la carpeta dentro del directorio público del servidor (por ejemplo, `htdocs` en XAMPP). El nombre de la carpeta puede variar.

### 2. Iniciar Apache y MySQL

Se requiere PHP, Apache con `mod_rewrite` y soporte para `.htaccess`, MySQL/MariaDB y PDO MySQL. El proyecto fue desarrollado utilizando XAMPP.

### 3. Configurar la conexión

Verificar `config.php`. La configuración local utilizada es:

| Parámetro | Valor |
|---|---|
| Host | localhost |
| Usuario | root |
| Contraseña | vacía |
| Base de datos | tp_especialweb |

Para un entorno distinto de las pruebas locales, configurar una clave secreta aleatoria mediante la variable de entorno `JWT_SECRET`. No publicar claves reales en el repositorio.

### 4. Base de datos y autodeploy

El modelo comprueba si existe `tp_especialweb`. Si no existe, la crea y ejecuta `db/db_cine.sql`, que contiene las tablas y los datos iniciales. Si ya existe, utiliza la base compartida sin volver a ejecutar el script. El usuario de MySQL debe contar con los permisos necesarios. Si la base existe pero está incompleta, deberá inicializarse manualmente sin sobrescribir datos existentes.

### 5. URL base

```text
http://localhost/nombre_de_la_carpeta/api
```

Ejemplo de la instalación utilizada durante las pruebas:

```text
http://localhost/misProyectos/TPE_PRT3/api
```

Las rutas se gestionan mediante `.htaccess`, `route-api.php` y `libs/Router.php`. En los ejemplos siguientes, agregar cada ruta `/api/...` a la dirección de la carpeta del proyecto.

## Autenticación y autorización

### POST /api/login

Obtiene un token mediante HTTP Basic Auth. En Postman, seleccionar **Authorization > Basic Auth** e ingresar las credenciales de prueba:

- Usuario: `webadmin`
- Contraseña: `admin`

Ejemplo de respuesta HTTP 200:

```json
{
  "status": 200,
  "data": { "name": "webadmin" },
  "token": "TOKEN_GENERADO"
}
```

El token utiliza una firma HMAC SHA-256 (HS256) y vence después de 3600 segundos (una hora). Para las rutas protegidas, seleccionar **Authorization > Bearer Token** en Postman y pegar el token obtenido, o enviar el encabezado:

```http
Authorization: Bearer TOKEN_GENERADO
```

Las operaciones de escritura requieren token, al igual que los listados y consultas de entradas. La consulta de un cliente por ID no requiere token. Las credenciales incorrectas en el login devuelven 404 según la implementación actual; la ausencia de autenticación o un esquema incorrecto devuelve 401.

## Endpoints disponibles

`:ID` representa el identificador del recurso (o del cliente en `entradaCliente`). Reemplazarlo por un ID existente.

| Método | Endpoint | Descripción | Autenticación |
|---|---|---|---|
| POST | `/api/login` | Obtener token | Basic Auth |
| GET | `/api/entradas` | Listar entradas | Bearer Token |
| GET | `/api/entradas/:ID` | Obtener una entrada | Bearer Token |
| GET | `/api/entradaCliente/:ID` | Listar entradas de un cliente | Bearer Token |
| POST | `/api/entradaAgregar` | Agregar entrada | Bearer Token |
| PUT | `/api/entradasEditar/:ID` | Modificar entrada | Bearer Token |
| DELETE | `/api/entradasEliminar/:ID` | Eliminar entrada | Bearer Token |
| GET | `/api/clientes` | Listar clientes | Bearer Token |
| GET | `/api/clientes/:ID` | Obtener un cliente | No requiere |
| POST | `/api/clienteAgregar` | Agregar cliente | Bearer Token |
| PUT | `/api/clientesEditar/:ID` | Modificar cliente | Bearer Token |
| DELETE | `/api/clientesEliminar/:ID` | Eliminar cliente | Bearer Token |

## Servicios de entradas

### GET /api/entradas

Devuelve todas las entradas junto con el nombre del cliente relacionado. No requiere Body.

```http
GET /api/entradas
```

Ejemplo de respuesta 200 (fragmento ilustrativo):

```json
{
  "status": 200,
  "data": [
    {
      "id_entrada": "1",
      "valor_final": "8000",
      "tipo_entrada": "General",
      "descuento_aplicado": "10",
      "CLIENTE_id_cliente": "1",
      "nombre_cliente": "Juan Perez"
    }
  ]
}
```

Si no hay entradas, devuelve 404.

#### Ordenamiento opcional

| Parámetro | Descripción |
|---|---|
| `sort` | Campo de la tabla entrada por el cual ordenar |
| `order` | `asc` (ascendente) o `desc` (descendente) |

Campos permitidos: `id_entrada`, `valor_final`, `tipo_entrada`, `descuento_aplicado`, `CLIENTE_id_cliente`.

```http
GET /api/entradas?sort=valor_final&order=asc
GET /api/entradas?sort=valor_final&order=desc
GET /api/entradas?sort=id_entrada&order=asc
GET /api/entradas?sort=tipo_entrada&order=desc
GET /api/entradas?sort=descuento_aplicado&order=asc
GET /api/entradas?sort=CLIENTE_id_cliente&order=asc
```

Sin `sort` válido se mantiene la consulta original sin orden explícito. Si se indica un campo válido y se omite `order` o se envía una dirección de texto no reconocida, se utiliza ASC. Los campos y direcciones permitidos se controlan antes de construir el ORDER BY.

### GET /api/entradas/:ID

Obtiene una entrada determinada por su identificador.

```http
GET /api/entradas/1
```

Ejemplo de respuesta 200:

```json
{
  "status": 200,
  "message": {
    "id_entrada": "1",
    "valor_final": "8000",
    "tipo_entrada": "General",
    "descuento_aplicado": "10",
    "CLIENTE_id_cliente": "1",
    "nombre_cliente": "Juan Perez"
  }
}
```

Si no existe, devuelve 404.

### GET /api/entradaCliente/:ID

Devuelve las entradas asociadas al cliente indicado. Permite consultar un subconjunto de entradas por cliente mediante una ruta específica.

```http
GET /api/entradaCliente/1
```

Respuesta 200: objeto con `status` y `message`, donde `message` contiene un arreglo de entradas con los mismos campos del listado. Si no hay entradas asociadas, devuelve 404.

### POST /api/entradaAgregar

Agrega una entrada asociada a un cliente existente. En Postman, seleccionar **Body > raw > JSON** y enviar `Content-Type: application/json`.

```http
POST /api/entradaAgregar
```

```json
{
  "valor_final": 777,
  "tipo_entrada": "mega_vip",
  "descuento_aplicado": 70,
  "id_cliente": 3
}
```

Los cuatro campos son obligatorios. El campo `id_cliente` del Body corresponde a `CLIENTE_id_cliente` en la base de datos.

Respuesta 201 (ID ilustrativo):

```json
"Se insertó correctamente con id: 9"
```

Devuelve 400 si faltan campos obligatorios, 404 si el cliente no existe y 401 si falta autorización.

### PUT /api/entradasEditar/:ID

Modifica una entrada existente. Debe enviarse el conjunto completo de campos obligatorios.

```http
PUT /api/entradasEditar/7
```

```json
{
  "valor_final": 1010,
  "tipo_entrada": "media general",
  "descuento_aplicado": 10,
  "id_cliente": 3
}
```

Respuesta 200:

```json
"Se editó correctamente la entrada con id: 7"
```

Devuelve 400 si faltan datos, 404 si la entrada o el cliente no existe y 401 si falta autorización.

### DELETE /api/entradasEliminar/:ID

Elimina una entrada por ID. No requiere Body.

```http
DELETE /api/entradasEliminar/9
```

Respuesta 200:

```json
"Entrada 9, eliminada"
```

Devuelve 404 si no existe y 401 si falta autorización.

## Servicios de clientes

### GET /api/clientes

Lista todos los clientes registrados.

```http
GET /api/clientes
```

Ejemplo de respuesta 200 (fragmento ilustrativo):

```json
{
  "status": 200,
  "data": [
    {
      "id_cliente": "1",
      "socio": "1",
      "nombre": "Juan Perez",
      "fecha_nacimiento": "1995-04-15"
    }
  ]
}
```

Si no hay clientes, devuelve 404.

### GET /api/clientes/:ID

Obtiene un cliente por ID. No requiere autenticación.

```http
GET /api/clientes/1
```

Ejemplo de respuesta 200:

```json
{
  "status": 200,
  "message": {
    "id_cliente": "1",
    "socio": "1",
    "nombre": "Juan Perez",
    "fecha_nacimiento": "1995-04-15"
  }
}
```

Si no existe, devuelve 404.

### POST /api/clienteAgregar

Registra un cliente. Los tres campos son obligatorios; `socio` admite 0 o 1 y la fecha utiliza el formato `AAAA-MM-DD`.

```http
POST /api/clienteAgregar
```

```json
{
  "socio": 0,
  "nombre": "Cliente de prueba",
  "fecha_nacimiento": "2000-05-15"
}
```

Ejemplo de respuesta 201 (ID ilustrativo):

```json
"Se insertó correctamente con id: 4"
```

Devuelve 400 si faltan campos obligatorios y 401 si falta autorización.

### PUT /api/clientesEditar/:ID

Modifica un cliente existente. Enviar todos los campos obligatorios.

```http
PUT /api/clientesEditar/4
```

```json
{
  "socio": 1,
  "nombre": "Cliente de prueba actualizado",
  "fecha_nacimiento": "2000-05-15"
}
```

Ejemplo de respuesta 200:

```json
"Se editó correctamente el cliente con id: 4"
```

Devuelve 400 si faltan datos, 404 si no existe y 401 si falta autorización.

### DELETE /api/clientesEliminar/:ID

Elimina un cliente por ID. No requiere Body. Utilizar un cliente sin entradas asociadas, ya que la clave foránea impide eliminar clientes referenciados por entradas.

```http
DELETE /api/clientesEliminar/4
```

Ejemplo de respuesta 200:

```json
"cliente 4, eliminado"
```

Devuelve 404 si no existe y 401 si falta autorización. La implementación actual no proporciona una respuesta JSON específica para todas las excepciones de integridad referencial.

## Códigos de respuesta HTTP

| Código | Significado | Uso |
|---|---|---|
| 200 | OK | Consultas, login, modificaciones y eliminaciones exitosas |
| 201 | Created | Creación exitosa de un cliente o entrada |
| 400 | Bad Request | Campos obligatorios ausentes o vacíos |
| 401 | Unauthorized | Solicitud protegida sin autorización válida |
| 404 | Not Found | Recurso inexistente, colección vacía y otros casos previstos por los controladores |
| 500 | Internal Server Error | Errores internos contemplados por los controladores |

Ejemplo de validación 400, enviando una entrada sin `tipo_entrada`:

```json
"Faltan datos obligatorios"
```

Ejemplo de respuesta 401 en una operación protegida sin token:

```json
"Sin autorizacion"
```

## Pruebas con Postman

1. Obtener un token con POST `/api/login`.
2. Configurar Bearer Token en las rutas protegidas.
3. Ejecutar GET de clientes y entradas.
4. Probar ordenamiento ascendente y descendente por `valor_final`.
5. Enviar un POST válido y comprobar el código 201.
6. Omitir un campo obligatorio y comprobar el código 400.
7. Ejecutar PUT sobre un registro de prueba y comprobar el código 200.
8. Ejecutar DELETE de un cliente sin token y comprobar el código 401.
9. Consultar un ID inexistente para comprobar el código 404.

Utilizar registros de prueba para las modificaciones y eliminaciones, ya que la base de datos es compartida con las entregas anteriores. Los identificadores de los ejemplos pueden variar según los datos existentes.

## Funcionalidades adicionales

- Ordenamiento ascendente y descendente por todos los campos de la tabla entrada.
- Autenticación mediante token para las operaciones de escritura.
- Consulta de entradas por cliente mediante una ruta específica.
- Eliminación de clientes y entradas.

No se implementó paginación ni filtrado genérico mediante parámetros de consulta. La validación de los cuerpos comprueba principalmente la presencia de campos obligatorios.

## Estructura principal

```text
TPE_WEB2_PARTE3/
├── app/
│   ├── controller/
│   │   ├── ApiControllerCliente.php
│   │   ├── ApiControllerEntrada.php
│   │   └── AuthController.php
│   ├── helpers/
│   │   └── Helpers.php
│   ├── model/
│   │   ├── AuthModel.php
│   │   ├── Model.php
│   │   ├── ModelCliente.php
│   │   ├── ModelEntrada.php
│   │   └── ModelUsuario.php
│   └── view/
│       └── JSONView.php
├── db/
│   └── db_cine.sql
├── libs/
│   └── Router.php
├── .htaccess
├── config.php
├── route-api.php
└── README.md
```

## Repositorio de las partes anteriores

https://github.com/Teax20-Tech/TPE_WEB2
