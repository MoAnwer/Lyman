<?php
  session_start();
  require 'autoload.php';
  // Routes
  $css = "layout/css/";
  $js = "layout/Js/";
  $image = "layout/image/";
  $funcs = "includes/functions/";
  $classes = "includes/classes/";
  $tpl = "includes/templates/";
  $uploads = "data/uploads/";
  $uploadsBooks = "data/uploads/books/";
  $uploadsVideos = "data/uploads/videos/";
  $uploadsImages = "data/uploads/images/";
  $uploadAssets = "data/uploads/assets/";
  $games = "data/uploads/games/";
  include $funcs . "functions.php";

  $domin = "http://lyman.com";

  define('LYMAN_VEARSION', '1.2');
  header("X-Powered-By: Lyman Platform");
  
  // Don't try access me directly !!
  if ($_SERVER['SCRIPT_FILENAME'] === 'C:/xampp/htdocs/Projects/Lyman_Platform/init.php' ) {
    header('HTTP/1.1 404');
  }