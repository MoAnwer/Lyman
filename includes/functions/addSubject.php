<?php
  include "../../init.php";
  $dots = "../../" ;
  include $dots . $funcs . "db.php";

  if (isset($_POST['subjectName']) && !empty($_POST['subjectName'])) {
    $name = quotemeta($_POST['subjectName']);
    Subjects::newSubject([
      'name' => $name,
      'stage' => $_POST['stage'],
      'class' => $_POST['class'],
      'unitsNumber' => $_POST['unitsNumber']
    ]);
    header('refresh: .01;url=http://lyman.com/admin/classes?action=add_subject');
  }