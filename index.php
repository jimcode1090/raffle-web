<?php
const DIR = __DIR__;
/* ========================================
 = Depurar Errores
===========================================*/
ini_set("display_errors", 1);
ini_set("log_errors", 1);
ini_set("error_log", DIR."/php_errors.log");
/* ========================================
 = Requerimientos del sistema
===========================================*/
require_once 'controllers/template.controller.php';

/* ========================================
 = Obtenemos la plantilla del Frontend
===========================================*/
$controller = new TemplateController();
$controller->index();