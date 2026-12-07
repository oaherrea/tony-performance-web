<?php
// Cierre de sesión: borra la sesión y vuelve a la página principal.

require 'config.php';

$_SESSION = [];          
session_destroy();       

header('Location: index.php');
exit;
