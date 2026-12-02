# Diciembre para ti

Calendario de sorpresas para Carolina, construido con PHP y una interfaz web instalable.

## Antes de publicarlo

- Usa un hosting que ejecute PHP y tenga las sesiones habilitadas; GitHub Pages no ejecuta PHP.
- Publica el sitio con HTTPS.
- Configura `CALENDAR_ACCESS_PASSWORD` como variable de entorno del hosting con una clave larga y única. No guardes esa clave en Git ni la compartas por aquí.
- Sube `art/private/mjs-memory.php` directamente al hosting, conservando esa ruta. Está excluido del repositorio porque contiene una fotografía personal.

Sin la variable de acceso, el sitio responde con un error de configuración y no muestra el calendario. Sin el archivo privado, las fechas que incluyen esa fotografía no podrán cargarla.

Cuando el sitio tenga una URL HTTPS pública, se podrá enlazar con una app Android TWA y generar un APK firmado.
