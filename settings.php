<?php
define('C_REST_CLIENT_ID','----');//Application ID
define('C_REST_CLIENT_SECRET','');//Application key
define('C_REST_REDIRECT_URI','-');

define('C_REST_MYSQL_DBNAME','-');//
define('C_REST_MYSQL_USERNAME','-');//
define('C_REST_MYSQL_PASSWORD','-');//
define('C_REST_MYSQL_HOST','localhost');//

define('C_REST_MAIN_DOMAIN','-');//
define('C_REST_VENDDOR_DIR','-');//


try {
    $db = new PDO('mysql:host='.C_REST_MYSQL_HOST.';dbname='.C_REST_MYSQL_DBNAME, C_REST_MYSQL_USERNAME, C_REST_MYSQL_PASSWORD);
} catch (PDOException $e) {
    die();
}