<?php
  include "../../init.php";
  include "../../" . $funcs . "db.php";
  include "../../" . $classes .  "Components.php";
  include "../../" . $classes .  "Uploader.php";
  include "../../" . $classes .  "Article.php";
  include "../../" . $classes .  "Route.php";


if (isset($_POST['updata'])) {
  $id = $_POST['id'];
  $title = $_POST['title'];
  $bio = $_POST['bio'];
  $table = $_POST['table-content'];
  $content = $_POST['content'];
  $keywords = $_POST['keywords'];
  $author = $_SESSION['lyman_username'];
  $img = '';
  
  if (!empty($_FILES['img']['name'])) {
    // Extract the extension from files array
    $extension = explode('/', $_FILES['img']['type'])[1];
    // Updata the upload img and set has extension 
    $_FILES['img']['name'] = time() . '.' . $extension;
    $img = $_FILES['img']['name']; 
    $imageTargetDir = "../../" . $uploadsImages;
    // Uploading Article img
    Uploader::uploadImg($imageTargetDir, "img");
    // delete article img
    unlink("../../" . $uploadsImages . $_POST['oldImg']);
  } else {
    $img = $_POST['oldImg'];
  }

   Article::update($id, [
    'img'      => $img,
    'title'    => $_POST['title'],
    'bio'      => $_POST['bio'],
    'table'    => $_POST['table-content'],
    'author'   => $_SESSION['lyman_username'],
    'content'  => $_POST['content'], 
    'keywords' => $_POST['keywords'],
  ]);

  Route::redirectTo("../../article?artid=$id");
} else {
  Auth::forbidden();
}