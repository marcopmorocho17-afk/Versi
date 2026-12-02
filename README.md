# Diciembre para ti

Calendario de sorpresas para Carolina, construido con PHP y una interfaz web instalable.

## Antes de publicarlo

- Usa un hosting que ejecute PHP y tenga las sesiones habilitadas; GitHub Pages no ejecuta PHP.
- Publica el sitio con HTTPS.
- Sube `art/private/mjs-memory.php` directamente al hosting, conservando esa ruta. Está excluido del repositorio porque contiene una fotografía personal.

El calendario no solicita clave: cualquier persona que tenga la URL podrá ver su contenido. La foto personal también será visible al abrir las fechas que la incluyen. El repositorio de GitHub puede seguir privado aunque el sitio publicado sea accesible por internet.

## Aplicación Android con Expo

La app móvil, en `mobile/`, muestra esta misma web en una vista integrada para conservar la validación PHP de fechas, los mensajes, las canciones y el diseño. Crea `mobile/.env` desde `mobile/.env.example` y sustituye la URL de ejemplo. Usa HTTPS para publicar; para probar en la red local, usa la IP de la computadora y conecta el teléfono al mismo Wi-Fi.

```powershell
cd mobile
Copy-Item .env.example .env
npm install
npx expo start
```

Escanea el código QR con Expo Go para probar la app. El botón de recordatorios programa notificaciones locales en Android para las fechas futuras que entrega el servidor; una vez programadas, pueden llegar aunque se cierre la app. Las sorpresas siguen necesitando conexión al sitio PHP para validar las fechas y cargar el contenido.

Expo Go sirve para desarrollo, no para distribuir un APK. Como EAS compila en la nube y no sube los archivos `.env` ignorados, configura la URL pública como variable del entorno `preview` de EAS. Cuando el sitio tenga HTTPS, inicia sesión en EAS y ejecuta:

```powershell
cd mobile
npx eas-cli@latest env:set --name EXPO_PUBLIC_CALENDAR_URL --value "https://tu-dominio/index.php" --environment preview --visibility plaintext
npx eas-cli@latest build --platform android --profile preview
```

El APK se podrá enlazar desde la web después de descargarlo y publicarlo en una URL HTTPS. El archivo con la foto privada debe seguir subido aparte al hosting; no se incluye en el APK ni en GitHub.
