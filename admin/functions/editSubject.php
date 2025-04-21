<?php
  
  include '../../init.php';
  include '../../' . $classes . 'Uploader.php';
  require_once '../../' . $classes . 'Subjects.php';
  include  '../../' . $funcs . 'db.php';


  if (isset($_POST['SubjectID'])) {
    
    $SubjectID = $_POST['SubjectID'];
    $SubjectName = $_POST['SubjectName'];
    $SubjectClass = $_POST['SubjectClass'];
    $SubjectStage = $_POST['SubjectStage'];
    $SubjectUnitsNumber = $_POST['SubjectUnitsNumber'];


    Subjects::updateSubject([
      'name' => $SubjectName,
      'stage' => $SubjectStage,
      'class' => $SubjectClass,
      'units' => $SubjectUnitsNumber,
      'id' => $SubjectID
    ]);

    header("location: http://lyman.com/admin/classes?action=edit_subject&id=$SubjectID");
    exit();
}
