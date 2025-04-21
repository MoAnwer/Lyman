<?php
  include "../../init.php";
  $dots = "../../";
  include $dots . $funcs . "db.php";


  if (Session::has('csrf_token') && $_GET['id'] && $_GET['img']) {

    $id = isset($_GET['id']) ? $_GET['id'] : false;

    $img = isset($_GET['img']) ? $_GET['img'] : false;

    unlink("../../" . $uploadsImages . $img);

    Article::delete($id);

    Route::redirectTo("../../articles");

  } else {

    Auth::forbidden();
    
  }