# API Clientes - Laravel

## 📌 Descripción
Este proyecto es una API REST desarrollada con Laravel que permite gestionar clientes (crear, listar, actualizar y eliminar).

---

## 🔄 Flujo de una petición HTTP

Cuando un cliente (por ejemplo Thunder Client o Postman) realiza una petición a la API, ocurre lo siguiente:

### 1. Petición HTTP
El cliente envía una solicitud HTTP (GET, POST, PUT, DELETE) a una URL del servidor, por ejemplo:

GET /api/clients

---

### 2. Recepción en el Servidor
Laravel recibe la petición a través del archivo de rutas (`routes/api.php`), donde se define qué controlador manejará esa solicitud.

---

### 3. Procesamiento en el Controlador
El controlador (por ejemplo `ClientController`) procesa la lógica:

- Valida los datos (si aplica)
- Consulta la base de datos mediante el modelo `Client`
- Ejecuta acciones como crear, actualizar o eliminar registros

---

### 4. Respuesta JSON
Finalmente, el servidor devuelve una respuesta en formato JSON con:

- Datos solicitados
- Mensajes
- Código de estado HTTP (200, 201, 404, etc.)

Ejemplo de respuesta:

```json
{
  "client": {
    "id": 1,
    "firstName": "Juan",
    "lastName": "Perez",
    "email": "juan@email.com",
    "phone": "123456789"
  },
  "status": 200
}
