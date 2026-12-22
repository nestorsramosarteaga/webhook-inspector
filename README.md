# Webhook Inspector

Crea una URL, envíale un webhook y revisa exactamente lo que llegó: método, ruta, cabeceras y cuerpo.

Sirve para integrar servicios externos (pagos, envíos, mensajería) cuando necesitas ver qué envían antes de escribir el código que lo procesa.

**Tecnologías:** Laravel 13, React 19, TypeScript, Tailwind CSS, MySQL, Docker, PHPUnit y GitHub Actions.

## Inicio rápido

Solo necesitas Docker:

```bash
docker compose up --build
```

Abre http://localhost:8090, pulsa **Crear URL** y envía una petición:

```bash
curl -X POST "URL_COPIADA/pedidos?origen=tienda" \
  -H "Content-Type: application/json" \
  -d '{"pedido": 15, "estado": "enviado"}'
```

Aparecerá en el panel en unos segundos. Para usar otro puerto: `APP_PORT=9000 docker compose up`.

## Desarrollo sin Docker

Requiere PHP 8.4, Composer y Node.js 24. Usa SQLite por defecto.

```bash
composer setup
composer dev
```

## Pruebas

```bash
php artisan test
vendor/bin/pint --test
npm run typecheck
```

## API

| Método | Ruta | Función |
|---|---|---|
| `POST` | `/api/endpoints` | Crea una URL |
| `GET` | `/api/endpoints/{id}` | Consulta una URL |
| `DELETE` | `/api/endpoints/{id}` | Borra la URL y sus peticiones |
| `GET` | `/api/endpoints/{id}/requests?method=POST` | Lista las peticiones, con paginación |
| Cualquiera | `/api/hooks/{id}/{ruta}` | Recibe y guarda un webhook |

## Decisiones de diseño

- **El cuerpo se guarda tal como llega**, sin interpretarlo. Verificar una firma HMAC exige los bytes originales. El contenido binario se guarda en base64.
- **Las credenciales no se guardan.** Los valores de cabeceras como `Authorization` o `Cookie` se reemplazan por `[redacted]`.
- **Límites:** 1 MB por cuerpo y 120 peticiones por minuto.
- **El panel consulta cada 3 segundos** en lugar de usar WebSockets. Es suficiente para depurar y evita otro servicio.

## Limitaciones

- No hay usuarios: quien tenga la URL puede ver y borrar sus peticiones. Está pensado para uso local, no para exponerlo a internet.
- PHP no entrega el cuerpo original de las peticiones `multipart/form-data`, así que se guardan sin él.
- Las peticiones no caducan: hay que borrarlas a mano.

## Próximos pasos

- [ ] Verificación de firmas HMAC
- [ ] Reenvío de peticiones a otra URL, con colas y reintentos
- [ ] Caducidad automática de peticiones
