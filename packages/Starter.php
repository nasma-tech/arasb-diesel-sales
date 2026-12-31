<?php

namespace Packages;

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

date_default_timezone_set("Asia/Tehran");

require_once "bootstrap/Define.php";

require_once "Functions/UsefulFunctions.php";
