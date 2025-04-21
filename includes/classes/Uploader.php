<?php

  class Uploader {
    public static function uploadImg(string $targetDir, string $imgName, $redirect = false) {
      if(!is_dir($targetDir)) {
        mkdir($targetDir);
      } 
        $uploadPath = "$targetDir/" . $_FILES[$imgName]["name"];
        @move_uploaded_file($_FILES[$imgName]["tmp_name"], $uploadPath) or die("IMG_UPLOADING_ERROR");
      if ($redirect) {
        header("location: $targetDir/" . $_FILES["$imgName"]["name"]. "");
      }
    }

    public static function uploadFile(string $targetDir, string $file, $redirect = false) {
      if(!is_dir($targetDir)) {
        mkdir($targetDir);
      }
      $uploadPath = "$targetDir" . $_FILES["$file"]["name"];
      @move_uploaded_file($_FILES["$file"]["tmp_name"], $uploadPath);
      if ($redirect) {
        header("location: $targetDir" . $_FILES["$file"]["name"]. "");
      }
    }
    
    public static function uploadVideo(string $targetDir, string $file, $redirect = false) {
      if(!is_dir($targetDir)) {
        mkdir($targetDir);
      }
        $uploadPath = "$targetDir/" . $_FILES["$file"]["name"];
        @move_uploaded_file($_FILES["$file"]["tmp_name"], $uploadPath) or die("FILE_UPLOADING_ERROR");
        if ($redirect) {
          header("location: $targetDir/" . $_FILES["$file"]["name"]. "");
        }
    }

    public static function renameFile(string $fileType, string $file)  {
      
      $arabicNameOfFileType = [
        'book' => 'كتاب_',
        'lesson' => 'درس_'
      ];
    
      // hasing file name
      $_FILES[$file]['name'] = '@ليمان_التعليمي_' . $arabicNameOfFileType[$fileType] . time() . '_' . $_FILES[$file]['name'];
    }
  }
