<?php
  // autoloading classes files
  $dots = '.';
  spl_autoload_register(function ($class) { 
    global $dots;
    require_once $dots . '/includes/classes/' . $class .'.php';
  });