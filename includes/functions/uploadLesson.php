<?php
  include "../../init.php";
  include "../../" . $funcs . "db.php";
  include "../../" . $classes . "Uploader.php";
  include "../../" . $classes . "Subjects.php";

  if (isset($_POST['lessonName'])) {
    $lessonName = quotemeta($_POST['lessonName']);
    $unit = $_POST['unit'];
    $class = $_POST['class'];
    $stage = $_POST['stage'];
    $lessonVideo = '';
    $poster = $_FILES['poster']['name'];
    $subjectName = $_POST['subjectName'];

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
    $imageTargetDir = "../../" . $uploadsImages ;
    // 
    Uploader::uploadVideo($videoTargetDir, "lessonVideo");
    Uploader::uploadImg($imageTargetDir, "poster");

    $videoLink =  $videoTargetDir . "/" . $lessonVideo;
    $posterLink = $imageTargetDir . "/" . $poster;

    // add lesson to database
    Subjects::newLesson([
      'name' => $lessonName,
      'video' => $videoLink,
      'poster' => $posterLink,
      'stage' => $stage,
      'class' => $class,
      'subject' => $subjectName,
      'unit' => $unit
    ]);


    $id = Subjects::lastId();

    header("location: ../../view?resource=video&id={$id}");
  
  }
