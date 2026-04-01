<?php

foreach ((array) glob(__DIR__ . '/hooks/*.php') as $hookFile) {
    include_once $hookFile;
}
