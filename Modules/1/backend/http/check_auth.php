<?php

require_once __DIR__ . "/../api.php";

$auth = new Api();
$auth->check_auth();