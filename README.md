# Diciembre para ti

Calendario público para Carolina, publicado con GitHub Pages en:

**https://marcopmorocho17-afk.github.io/Versi/**

La página se genera como HTML estático a partir de `index.php`. Para volver a generar `index.html`, ejecuta `php build-static.php` desde este repositorio. Hace falta el archivo local `art/private/mjs-memory.php`, ignorado por Git, para incluir la foto personal en la página generada.

GitHub Pages no ejecuta PHP. La versión pública incluye los mensajes y la foto en el contenido que descarga el navegador; cualquier visitante puede inspeccionarlos antes de la fecha. El desbloqueo usa la hora del teléfono y se puede alterar cambiando el reloj. El progreso se guarda localmente en cada dispositivo y no se sincroniza entre equipos.

## Aplicación Android con Expo

La app móvil, en `mobile/`, muestra esta misma página estática en una vista integrada, con los mensajes, las canciones, el diseño y los recordatorios locales. Crea `mobile/.env` desde `mobile/.env.example`; la URL de GitHub Pages ya está indicada.

```powershell
cd mobile
Copy-Item .env.example .env
npm install
npx expo start
```

Escanea el código QR con Expo Go para probar la app. El botón de recordatorios programa notificaciones locales para las fechas futuras; una vez programadas, pueden llegar aunque se cierre la app. Las fechas se desbloquean según el reloj del teléfono.

Expo Go sirve para desarrollo, no para distribuir un APK. Como EAS compila en la nube y no sube los archivos `.env` ignorados, configura la URL pública como variable del entorno `preview` de EAS. Cuando el sitio tenga HTTPS, inicia sesión en EAS y ejecuta:

```powershell
cd mobile
npx eas-cli@latest env:set --name EXPO_PUBLIC_CALENDAR_URL --value "https://marcopmorocho17-afk.github.io/Versi/" --environment preview --visibility plaintext
npx eas-cli@latest build --platform android --profile preview
```

El APK se podrá enlazar desde la web después de descargarlo y publicarlo en una URL HTTPS.
