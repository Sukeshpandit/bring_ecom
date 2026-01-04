<?php
session_start();
$con=mysqli_connect("localhost","root","","ecomm");
// Use __DIR__ to get the directory where this file is located, then go up to project root
define('SERVER_PATH',__DIR__.'/');
define('SITE_PATH','http://localhost/Bring/');

define('PRODUCT_IMAGE_SERVER_PATH',SERVER_PATH.'media/product/');
define('PRODUCT_IMAGE_SITE_PATH',SITE_PATH.'media/product/');
?>