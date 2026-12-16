<?php
/**
 * Statt der Standard-Fehlerseite bei Datenbankproblemen anzeigen.
 *
 * NICHT Teil des automatischen Deployments: Diese Datei per FTP in den Ordner
 *   /wp-content/db-error.php
 * der Liveseite hochladen. WordPress nutzt sie automatisch, solange die Datenbank
 * nicht erreichbar ist, und ignoriert sie, sobald sie wieder läuft (zum Aufräumen löschen).
 */
header('HTTP/1.1 503 Service Temporarily Unavailable');
header('Status: 503 Service Temporarily Unavailable');
header('Retry-After: 3600');
header('Content-Type: text/html; charset=utf-8');
?>
<!doctype html>
<html lang="de">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="robots" content="noindex">
<title>micinterart – kurze Pause</title>
<style>
body { margin: 0; font-family: Arial, sans-serif; background: #fafafa; color: #2c2c2c; display: flex; min-height: 100vh; align-items: center; justify-content: center; text-align: center; }
main { max-width: 560px; padding: 30px 20px; }
h1 { font-size: 2em; margin: 0 0 15px; color: #C48F00; letter-spacing: 1px; }
p { line-height: 1.6; margin: 0 0 12px; }
a { color: #C48F00; }
</style>
</head>
<body>
<main>
    <h1>micinterart</h1>
    <p>Aufgrund eines technischen Problems ist die Website derzeit nicht erreichbar. Workshops können aktuell leider nicht gebucht werden. Wir arbeiten an der Behebung.</p>
    <p>Bei Fragen erreichst du uns unter <a href="mailto:info@micinterart.de">info@micinterart.de</a>.</p>
    <p><em>Due to a technical problem the website is currently unavailable. Workshops cannot be booked at the moment. Questions? <a href="mailto:info@micinterart.de">info@micinterart.de</a></em></p>
</main>
</body>
</html>
