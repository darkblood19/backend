# Guía de Middlewares API

## 📋 Middlewares Disponibles

### 1. CheckActiveSession (`check.session`)

Valida que existe una sesión activa con token válido y no expirado.

**Uso:**

```php
Route::middleware('check.session')->group(function () {
    // Tus rutas protegidas
});
```

**Respuestas:**

- `401` - No hay sesión activa
- `401` - Token inválido
- `401` - Token expirado

---

### 2. CheckUserRole (`check.role`)

Valida que el usuario tiene uno de los roles requeridos.

**Uso:**

```php
// Un role
Route::middleware('check.role:admin')->post('/admin/action', ...);

// Múltiples roles
Route::middleware('check.role:admin,moderator')->post('/action', ...);
```

**Respuestas:**

- `401` - No hay sesión activa
- `403` - No tienes los roles requeridos

**Response 403 ejemplo:**

```json
{
    "message": "No tienes permisos para acceder a este recurso",
    "code": "INSUFFICIENT_ROLE",
    "required_roles": ["admin"],
    "user_roles": ["user"]
}
```

---

### 3. EnsureUserExists (`ensure.user`)

Valida que el usuario autenticado sigue existiendo en la BD.

**Uso:**

```php
Route::middleware('ensure.user')->post('/action', ...);
```

**Respuestas:**

- `404` - Usuario no encontrado

---

### 4. RateLimitByRole (`rate.limit`)

Limita solicitudes según el rol del usuario (admin tiene mayor límite).

**Configuración en `config/middleware.php`:**

```php
'rate_limit' => [
    'admin' => ['requests' => 1000, 'window' => 60],
    'user' => ['requests' => 100, 'window' => 60],
]
```

**Respuestas:**

- `429` - Límite de solicitudes excedido

**Response 429 ejemplo:**

```json
{
    "message": "Límite de solicitudes excedido",
    "code": "RATE_LIMIT_EXCEEDED",
    "limit": 100,
    "window": "60 segundos"
}
```

---

## 🔗 Combinación Recomendada

### Para rutas públicas (sin auth)

```php
Route::post('/login', ...);
Route::post('/register', ...);
Route::post('/forgot-password', ...);
```

### Para rutas de usuario autenticado

```php
Route::middleware([
    'auth:sanctum',
    'check.session',
    'ensure.user',
    'rate.limit',
])->group(function () {
    Route::get('/me', ...);
    Route::post('/chat/send', ...);
});
```

### Para rutas solo admin

```php
Route::middleware([
    'auth:sanctum',
    'check.session',
    'ensure.user',
    'rate.limit',
    'check.role:admin'
])->group(function () {
    Route::get('/admin/users', ...);
    Route::post('/admin/assign-role', ...);
});
```

---

## 🛡️ Flujo de Validación

```
Request
  ↓
auth:sanctum → Autenticar con token Bearer
  ↓
check.session → Validar sesión activa y token válido
  ↓
ensure.user → Validar que el usuario existe
  ↓
rate.limit → Verificar límite de solicitudes
  ↓
check.role:admin → Validar rol requerido (si aplica)
  ↓
Handler → Procesar request
```

---

## 📊 Códigos de Error Personalizados

| Código              | HTTP | Significado                           |
| ------------------- | ---- | ------------------------------------- |
| NO_ACTIVE_SESSION   | 401  | No hay token o sesión no válida       |
| INVALID_TOKEN       | 401  | Token no válido o revocado            |
| EXPIRED_TOKEN       | 401  | Token expirado                        |
| USER_NOT_FOUND      | 404  | Usuario no existe en BD               |
| INSUFFICIENT_ROLE   | 403  | Usuario no tiene los roles requeridos |
| RATE_LIMIT_EXCEEDED | 429  | Límite de solicitudes superado        |

---

## 💡 Ejemplos

### Ejemplo 1: Obtener perfil del usuario autenticado

```bash
curl -H "Authorization: Bearer TOKEN" \
  http://localhost:8000/api/me
```

### Ejemplo 2: Enviar mensaje (con rate limiting)

```bash
curl -X POST -H "Authorization: Bearer TOKEN" \
  -H "Content-Type: application/json" \
  -d '{"message":"Hola","from":"user@example.com"}' \
  http://localhost:8000/api/chat/send
```

### Ejemplo 3: Asignar rol (solo admin)

```bash
curl -X POST -H "Authorization: Bearer ADMIN_TOKEN" \
  -H "Content-Type: application/json" \
  -d '{"user_id":2,"role":"admin"}' \
  http://localhost:8000/api/admin/assign-role
```

---

## 🔐 Mejores Prácticas

1. **Siempre usar múltiples middlewares**: No solo `auth:sanctum`, también `check.session` + `ensure.user`
2. **Usar rate limiting**: Protege contra abuso de API
3. **Validar roles explícitamente**: No confiar solo en que el usuario existe
4. **Loguear intentos fallidos**: Actividad sospechosa para auditoría
5. **Usar HTTPS**: Protege el token en tránsito

---

## 📝 Testing

### Probar sin token

```bash
curl http://localhost:8000/api/me
# Response: 401 Unauthorized
```

### Probar con token inválido

```bash
curl -H "Authorization: Bearer invalid_token" \
  http://localhost:8000/api/me
# Response: 401 Unauthorized
```

### Probar acceso admin sin ser admin

```bash
curl -H "Authorization: Bearer USER_TOKEN" \
  http://localhost:8000/api/admin/users
# Response: 403 Forbidden (INSUFFICIENT_ROLE)
```
