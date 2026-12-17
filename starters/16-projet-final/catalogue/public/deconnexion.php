<?php
session_start();
require_once __DIR__ . '/../src/utilisateurs.php';

deconnecter();
header('Location: index.php');
exit;
