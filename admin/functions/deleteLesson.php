<?php
  include "../../init.php";
  $dots = "../../";
  include $dots . $funcs . "db.php";

 

  if (Session::has('csrf_token') && $_GET['id'] && $_GET['stage'] && $_GET['lesson']) {

    $id = isset($_GET['id']) ? $_GET['id'] : false;

    $lesson = isset($_GET['lesson']) ? $_GET['lesson'] : false;
    $stage = isset($_GET['stage']) ? $_GET['stage'] : false;

    Subjects::deleteLesson($id, $stage, $lesson);

    Route::redirectTo("http://lyman.com/content");

  } else {

    Auth::forbidden();
    
  }