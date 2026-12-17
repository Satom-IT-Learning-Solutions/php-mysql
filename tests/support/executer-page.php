<?php
// Exécute une page PHP dans un processus séparé, comme le ferait le serveur web,
// puis écrit en JSON le HTML produit, la session finale et si la page est allée au bout.
// Utilisé par ExerciceTestCase::executerPageIsolee() ; reçoit sa demande en JSON sur l'entrée standard.

ob_start();
$demande = json_decode(stream_get_contents(STDIN), true);

ini_set('session.use_cookies', '0');
ini_set('session.use_only_cookies', '0');
ini_set('session.use_strict_mode', '0');
ini_set('session.save_path', sys_get_temp_dir());
session_id('coursphp' . bin2hex(random_bytes(8)));
session_start();
$_SESSION = $demande['session'];
session_write_close();
$GLOBALS['__id_initial'] = session_id();

$_GET = $demande['get'];
$_POST = $demande['post'];
$_SERVER['REQUEST_METHOD'] = $demande['methode'];

$GLOBALS['__fin_de_page'] = false;
register_shutdown_function(static function (): void {
    $html = ob_get_clean();
    $erreur = error_get_last();
    echo json_encode([
        'html' => $html,
        'session' => $_SESSION ?? [],
        'session_active' => session_status() === PHP_SESSION_ACTIVE,
        'termine' => $GLOBALS['__fin_de_page'],
        'session_id_initial' => $GLOBALS['__id_initial'],
        'session_id_final' => session_id(),
        'erreur' => $erreur === null ? null : $erreur['message'] . ' (ligne ' . $erreur['line'] . ')',
    ], JSON_INVALID_UTF8_SUBSTITUTE);
});

chdir(dirname($demande['page']));
include $demande['page'];
$GLOBALS['__fin_de_page'] = true;
