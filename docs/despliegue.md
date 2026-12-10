# Demostración local con ngrok

## Estado comprobado

- PREVERIX respondió HTTP 200 en `http://127.0.0.1:8001/`.
- Mediante `app/database.php`, `SELECT DATABASE() AS db, CURRENT_USER() AS db_user` devolvió `preverix_db` y `preverix_app@localhost`.
- La configuración local de ngrok pasó `ngrok config check`. El token no se copió ni se registra aquí.
- Se inició una sola instancia con el comando exacto:

```powershell
ngrok http 8001 --url https://astrology-generous-ridden.ngrok-free.dev
```

- El endpoint público `https://astrology-generous-ridden.ngrok-free.dev` respondió HTTP 200 y el contenido correspondió a PREVERIX.
- El proceso de ngrok seguía activo al terminar la verificación.

## Pasos para iniciar la demostración

1. Iniciar el servidor local de PREVERIX en el puerto 8001.
2. Confirmar la base y cuenta con la consulta anterior a través de la conexión normal de la aplicación.
3. Confirmar que ngrok está autenticado localmente con `ngrok config check`; mantener el token fuera del repositorio y de la terminal compartida.
4. Ejecutar el comando de ngrok mostrado arriba y dejar ese proceso activo durante la demostración.
5. Abrir la URL pública registrada y comprobar que carga PREVERIX.

No se abrió ngrok hacia otra base de datos ni se modificaron datos o permisos.
