# Auditoría del Día 5

Se usa una instancia dedicada en Docker Desktop, contenedor `preverix-n8n-dia5` y volumen `preverix_n8n_dia5`. El editor escucha en http://localhost:5678. El flujo tiene disparador manual y cinco nodos. La rama falsa del IF llega al mismo guardado con el texto «sin vacíos detectados».

## Arranque local

Inicia Docker Desktop y ejecuta desde la raíz del proyecto.

```powershell
docker start preverix-n8n-dia5
php -S 0.0.0.0:8001 -t public
```

La instancia ya creada conserva sus datos en el volumen. Para una instalación nueva sin ese contenedor, el comando utilizado fue el siguiente.

```powershell
docker run -d --name preverix-n8n-dia5 -p 127.0.0.1:5678:5678 -e GENERIC_TIMEZONE=America/Lima -e TZ=America/Lima -v preverix_n8n_dia5:/home/node/.n8n docker.n8n.io/n8nio/n8n:stable
```

La versión comprobada fue 3.5.5. El flujo usa `http://host.docker.internal:8001` para llegar al PHP de Windows desde Docker. El servidor PHP escucha en las interfaces del equipo para permitir esa conexión. En n8n ejecutado directamente en Windows puede usarse `http://127.0.0.1:8001`. Una instancia en la nube requiere una URL accesible desde ella.

## Credenciales en n8n

Completa la cuenta local que solicite el editor. Abre el flujo **PREVERIX · Auditoría Día 5**. Si se está preparando otra instancia, importa `flujo_auditoria.json` desde el menú del editor.

1. En **Gemini resumen**, selecciona Generic Credential Type → Header Auth y crea una credencial. Usa `x-goog-api-key` como Name y tu clave de Gemini como Value.
2. En **Guardar informe**, crea otra credencial Header Auth. Usa `Authorization` como Name y `Bearer ` seguido del token local de `secrets/n8n.php` como Value. El token ya se generó en este equipo. Puedes copiarlo localmente desde ese archivo privado.
3. Guarda las credenciales dentro de n8n y guarda el flujo. Mantén sus valores fuera del chat, del JSON exportado y del repositorio.
4. Pulsa **Execute workflow**. Abre la ejecución y comprueba los nodos ejecutados y el ID devuelto por **Guardar informe**. En PREVERIX abre `http://127.0.0.1:8001/auditoria.php` y verifica el informe con fecha UTC y ejecución.

El nodo Gemini usa HTTP a `gemini-3.5-flash-lite:generateContent` y recibe el JSON del auditor como datos. Se requieren cinco líneas y hasta 1000 caracteres. Una respuesta fuera de ese formato detiene el guardado y requiere repetir la generación. La rama sin vacíos guarda el texto de cierre directamente. Esa rama no se ha ejecutado de extremo a extremo.

## Contratos de los endpoints

- `GET /api/auditoria.php` devuelve el informe determinista existente.
- `POST /api/informe.php` requiere el encabezado Authorization configurado y un objeto con `ejecucion_n8n` y `resumen`. Acepta de 1 a 1000 caracteres Unicode, guarda con fecha UTC y devuelve el registro. Un reintento con la misma ejecución y texto devuelve el registro existente. Si cambia el texto, responde 422.

La migración `database/migrations/006_informes_auditoria.sql` crea la tabla y concede SELECT e INSERT a la cuenta de aplicación. Los informes se muestran escapados en la pantalla del auditor. El texto se trata como dato y se inserta mediante parámetros SQL.

Para volver a comprobar la conexión desde n8n.

```powershell
docker exec preverix-n8n-dia5 node -e "fetch('http://host.docker.internal:8001/api/auditoria.php').then(async r=>console.log(r.status,(await r.json()).vacios.length))"
```
