<?php

// Copyright (C) 2005-2008 Ilya S. Lyubinskiy. All rights reserved.
// Technical support: http://www.php-development.ru/
//
// YOU MAY NOT
// (1) Remove or modify this copyright notice.
// (2) Re-distribute this code or any part of it.
//     Instead, you may link to the homepage of this code:
//     http://www.php-development.ru/php-scripts/click-tracker.php
// (3) Use this code as a part of another product.
//
// YOU MAY
// (1) Use this code on your website.
//
// NO WARRANTY
// This code is provided "as is" without warranty of any kind.
// You expressly acknowledge and agree that use of this code is at your own risk.


// ***** Config ****************************************************************

// MySQL access information
$ct_host      = ($_SERVER['SERVER_NAME'] === 'localhost') ? 'localhost' : 'localhost';
$ct_username  = ($_SERVER['SERVER_NAME'] === 'localhost') ? 'root'      : 'artpracticaldb';
$ct_password  = ($_SERVER['SERVER_NAME'] === 'localhost') ? 'pass'      : 'Sh0tgun!';
$ct_database  = ($_SERVER['SERVER_NAME'] === 'localhost') ? 'phpdevel'  : 'artpracticaldb';

// MySQL table name
$ct_table     = "click_tracker";

// If you set this to true, old tables will be removed during setup (BE CAUTIOS)
$ct_replace   = ($_SERVER['SERVER_NAME'] === 'localhost') || preg_match("/(?i:php-development\\.ru)/sDX", $_SERVER['SERVER_NAME']);

// Period (in days) to keep stats for
$ct_days_keep = 180;


// ***** Initialization ********************************************************

header('Pragma: no-cache');
header('Cache-Control: no-store, no-cache, must-revalidate, post-check=0, pre-check=0');
header('Expires: Fri, 31 Dec 1999 23:59:59 GMT');

if (get_magic_quotes_gpc() && !function_exists('strip_slashes_deep'))
{
  function strip_slashes_deep($value)
  {
    if (is_array($value)) return array_map('strip_slashes_deep', $value);
    return stripslashes($value);
  }

  $_GET    = strip_slashes_deep($_GET);
  $_POST   = strip_slashes_deep($_POST);
  $_COOKIE = strip_slashes_deep($_COOKIE);
}

mysql_connect  ($ct_host, $ct_username, $ct_password);
mysql_select_db($ct_database);

include_once dirname(__FILE__) . "/api.php";

$ct_urls = new TMySQL_KeyVal();
$ct_urls->init($ct_table, 'urls_', $ct_days_keep);

?>
