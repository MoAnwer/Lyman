<?php

  include "../../init.php";
  $dots = "../../";
  include $dots . $funcs . "db.php";

  $id = isset($_GET['id']) ? $_GET['id'] : false;

  if (file_exists('../' . $_GET['book'])) {
    unlink('../' . $_GET['book']);
  }

  Book::delete($id);

  Route::redirectTo("../books?show=list");

