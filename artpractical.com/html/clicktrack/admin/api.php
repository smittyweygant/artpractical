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


// ***** Aux *******************************************************************

// ***** Queries *****

function  __checked($key, $val) { return (isset($_POST[$key]) && $_POST[$key] == $val) ? '  checked= "checked"' : ''; }
function __selected($key, $val) { return (isset($_POST[$key]) && $_POST[$key] == $val) ? ' selected="selected"' : ''; }

// ***** mysql_query_debug *****

function mysql_query_debug($str)
{
  $result = mysql_query($str);
  if (mysql_error())
  {
    ?>
    <hr />
    <b>Message:</b> <?=mysql_error();?>
    <br />
    <b>Query:  </b> <?=$str;?>
    <hr />
    <?php
  }
  return $result;
}

// ***** url_extension *****

function url_extension($url)
{
  $url = parse_url($url);
  $url['path'] =   isset($url['path'])         ? end(explode('/', $url['path'])) : '';
  $url['path'] = (strpos($url, '.') !== false) ? end(explode('.', $url['path'])) : '';
  return $url['path'];
}


// ***** TMySQL_KeyVal *********************************************************

class TMySQL_KeyVal
{
  var $tbl    = null;
  var $prefix = null;
  var $ncnt   = null;

  // ***** Init *****

  function Init($tbl, $prefix, $ncnt)
  {
    $this->tbl    = $tbl;
    $this->prefix = $prefix;
    $this->ncnt   = $ncnt;
  }

  // ***** CreateTable *****

  function CreateTable($drop = false)
  {
    if ($drop) mysql_query_debug("drop table if exists {$this->tbl}");

    $cnt = array();
    for ($i = 0; $i < $this->ncnt; $i++)
    $cnt[] = "{$this->prefix}cnt$i smallint unsigned not null default 0";
    $cnt = implode(", ", $cnt);

    mysql_query_debug(
    "create table {$this->tbl}
     ({$this->prefix}hash  smallint unsigned not null,
      {$this->prefix}key   varchar(255)      not null unique,
      {$this->prefix}val   text              not null,
      {$this->prefix}total bigint   unsigned not null default 0,
      $cnt,
      index {$this->prefix}hash ({$this->prefix}hash))");
  }

  // ***** Set *****

  function Set($key, $val)
  {
    $hash  = '0x' . substr(md5($key), 0, 4);
    $key   = mysql_real_escape_string($key);
    $val   = mysql_real_escape_string($val);

    mysql_query_debug(
    "insert into {$this->tbl}
     ({$this->prefix}hash,
      {$this->prefix}key,
      {$this->prefix}val,
      {$this->prefix}cnt0,
      {$this->prefix}total) values ($hash, '$key', '$val', 1, 1)
     on duplicate key update
      {$this->prefix}val   = '$val',
      {$this->prefix}cnt0  = {$this->prefix}cnt0 +1,
      {$this->prefix}total = {$this->prefix}total+1");
  }

  // ***** Get *****

  function Get($key, $start = 0, $end = 0)
  {
    $hash  = '0x' . substr(md5($key), 0, 4);
    $key   = mysql_real_escape_string($key);

    if ($start < $end && $start >= 0 && $end <= $this->ncnt)
    {
      $cnt = array();
      for ($i = $start; $i < $end; $i++) $cnt[] = "{$this->prefix}cnt$i";
      $cnt = implode("+", $cnt);
    }
    else $cnt = "{$this->prefix}total";

    $result = mysql_query_debug(
              "select {$this->prefix}key 'key', {$this->prefix}val 'val', $cnt 'cnt'
               from   {$this->tbl}
               where  {$this->prefix}hash = $hash && {$this->prefix}key = '$key'");
    $result = mysql_fetch_assoc($result);

    return $result ? $result['val'] : false;
  }

  // ***** GetAll *****

  function GetAll   ($start = 0, $end = 0)
  {
    if ($start < $end && $start >= 0 && $end <= $this->ncnt)
    {
      $cnt = array();
      for ($i = $start; $i < $end; $i++) $cnt[] = "{$this->prefix}cnt$i";
      $cnt = implode("+", $cnt);
    }
    else $cnt = "{$this->prefix}total";

    $result = mysql_query_debug(
              "select {$this->prefix}key 'key', {$this->prefix}val 'val', $cnt 'cnt'
               from   {$this->tbl}
               where  {$this->prefix}key != '<< Time >>' && $cnt <> 0
               order by $cnt desc, {$this->prefix}val, {$this->prefix}key");

    $data = array();
    while($row = mysql_fetch_assoc($result)) $data[] = $row;
    return $data;
  }

  // ***** Shift *****

  function Shift()
  {
    $time  = (integer)(time()/24/3600);
    $shift = $time-(integer)$this->Get("<< Time >>");
    $shift = ($shift >           0) ? $shift :           0;
    $shift = ($shift < $this->ncnt) ? $shift : $this->ncnt;

    if ($shift)
    {
      $this->Set("<< Time >>", $time);

      $cnt = array();
      for ($i = $this->ncnt-1; $i >= $shift; $i--) $cnt[] = "{$this->prefix}cnt$i = {$this->prefix}cnt" . ($i-$shift);
      for ($i =      $shift-1; $i >=      0; $i--) $cnt[] = "{$this->prefix}cnt$i = 0";
      $cnt = implode(", ", $cnt);

      mysql_query_debug("update {$this->tbl} set $cnt");
    }
  }
}

?>
