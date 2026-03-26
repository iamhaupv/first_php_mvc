<?php
define("_DIR_ROOT", __DIR__);

use app\App;

require_once "configs/routes.php";
require_once "core/Route.php";
require_once "app/App.php";
require_once "core/Controller.php";
$app = new App();