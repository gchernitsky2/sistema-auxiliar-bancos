# 🚀 Iniciar el Servidor

## Método Recomendado

Para iniciar el servidor con los límites de archivo correctos (50MB):

```bash
./start-server.sh
```

O especificando un puerto diferente:

```bash
./start-server.sh 8000
```

## Método Manual

Si prefieres iniciar el servidor manualmente:

```bash
php -d upload_max_filesize=50M -d post_max_size=50M -d memory_limit=256M artisan serve --port=8002
```

## ¿Por qué es necesario?

El servidor Laravel necesita configuraciones especiales de PHP para permitir la subida de archivos grandes (hasta 50MB):

- **upload_max_filesize**: Tamaño máximo de archivo individual (50M)
- **post_max_size**: Tamaño máximo total del POST request (50M)
- **memory_limit**: Memoria disponible para PHP (256M)

## Problemas Comunes

### Error: "Content Too Large"
Si ves este error, asegúrate de:
1. Usar el script `./start-server.sh` para iniciar el servidor
2. Reiniciar el servidor después de cambios de configuración
3. Verificar que no hay otros procesos PHP corriendo en el mismo puerto

### Verificar límites actuales
```bash
php -i | grep -E "upload_max_filesize|post_max_size"
```

## Acceder a la Aplicación

Una vez iniciado el servidor, accede a:
- **URL**: http://localhost:8002
- **Dashboard**: http://localhost:8002/dashboard-gray

---

**Nota**: El archivo `public/.user.ini` también está configurado con estos límites como respaldo.
