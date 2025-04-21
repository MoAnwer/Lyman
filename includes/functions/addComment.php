<?php 
  include "../../init.php";
  include "db.php";

  if ($_SERVER['REQUEST_METHOD'] == "POST") {
    if(isset($_POST['addComment'])) {
      $user = $_SESSION['lyman_username'];
      $job = quotemeta($_POST['job']);
      $comment = strip_tags($_POST['comment']);
      $stars = quotemeta($_POST['stars']);

      $sql = $db->prepare("INSERT INTO comments (UserName, UserJop, Comment, CommentStars) VALUES (?, ?, ?, ?)");
      $sql->execute([$user, $job, $comment, $stars]);
      header("location: http://lyman.com/profile");
    } else {
      header("HTTP/1.1 403");
      exit();
    }
  }