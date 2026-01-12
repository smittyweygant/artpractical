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


ignore_user_abort();

include_once "admin/init.php";

if (isset($_GET['url']) && isset($_GET['title']))
{
  $ct_urls->Shift();
  $ct_urls->Set(Serialize(array($_GET['url'], $_GET['title'])), $_GET['title']);
}

?>
