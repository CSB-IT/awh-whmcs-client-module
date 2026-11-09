<?php

if (!defined("WHMCS"))
    die("This file cannot be accessed directly");

foreach ((array) glob(__DIR__ . '/hooks/*.php') as $hookFile) {
    include_once $hookFile;
}
