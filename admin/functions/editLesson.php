<?php
  
  include '../../init.php';
  include '../../' . $classes . 'Uploader.php';
  require_once '../../' . $classes . 'Subjects.php';
  include  '../../' . $funcs . 'db.php';


  if (isset($_POST['update'])) {
    
    $id = $_POST['id'];
    $lessonName = quotemeta($_POST['lessonName']);
    $unit = $_POST['unit'];
    $class = $_POST['class'];
    $stage = $_POST['stage'];
    $subjectName = $_POST['subjectName'];
    $lessonVideo = '';
    $poster = '';

    if (!empty($_FILES['lessonVideo']['name'])) {

      // Extract the extension from files array
      $extension = explode('/', $_FILES['lessonVideo']['type'])[1];

      // Updata the upload img and set has extension 
      $_FILES['lessonVideo']['name'] = time() . '.' . $extension;

      $lessonVideo = $_FILES['lessonVideo']['name']; 
      

      $videoDirs = [
        'الإبتدائي' => "base",
        'المتوسط' => "middle",
        "الثانوي" => "secondary"
      ];

    
      $videoTargetDir = "../../" . $uploadsVideos . $videoDirs[$stage] ;

      // Uploading 
      Uploader::uploadVideo($videoTargetDir, "lessonVideo");

      if(is_file("../../" . $uploadsVideos . $_POST['lessonVideo'])) {
        @unlink("../../" . $uploadsVideos . $_POST['lessonVideo']);
      }

    } else {

      $lessonVideo = $_POST['lessonVideo'];

    } 
    
    if(!empty($_FILES['poster']['name'])) {
      
      // Extract the extension from files array
      $extension = explode('/', $_FILES['poster']['type'])[1];

      // Updata the upload img and set has extension 
      $_FILES['poster']['name'] = time() . '.' . $extension;

      $poster = $_FILES['poster']['name']; 

      $imageTargetDir = "../../" . $uploadsImages ;

    
      Uploader::uploadImg($imageTargetDir, "poster");

      // delete poster img
      if(is_file("../../" . $uploadsImages . $_POST['poster'])) {
        @unlink("../../" . $uploadsImages . $_POST['poster']);
      }
    } else {

      $poster = $_POST['poster'];

    } 


    // add lesson to database
    Subjects::updateLesson([
      'name' => $lessonName,
      'video' => $lessonVideo,
      'poster' => $poster,
      'stage' => $stage,
      'class' => $class,
      'subject' => $subjectName,
      'unit' => $unit,
      'id' => $id
    ]);

    header("location: http://lyman.com/admin/classes?action=edit_lesson&lesson_id=$id");
    exit();
}
