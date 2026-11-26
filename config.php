<?php

define('MYSQL_HOST', 'localhost');
define('MYSQL_USER', 'root');
define('MYSQL_PASS', '');
define('MYSQL_DB', 'tp_especialweb');
define('JWT_SECRET', getenv('JWT_SECRET') ?: 'clave-local-solo-para-pruebas');