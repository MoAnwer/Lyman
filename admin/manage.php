<?php
  include "../init.php";
  $dots = "../";
  include $dots . $funcs . "db.php";

  // Admin Check
  ! Session::has("lyman_admin") ? Route::redirectTo("../login") : false;

  // Get Action
  $action = isset($_GET['action']) && !empty($_GET['action']) ? htmlspecialchars($_GET['action']) : false;

  // Activate Comment
  if ($action == "activate") {
    $CommentID =  isset($_GET['id']) && is_numeric($_GET['id']) ? intval($_GET['id'], 10) : false;
    $sql = $db->prepare("UPDATE comments SET CommentActivate = 1 WHERE CommentID = ?");
    $sql->execute([$CommentID]);
    header("location: notifications");
    exit();
  } 
  // Activate All Comments
  elseif ($action == "activateAll") {
    $sql = $db->prepare("UPDATE comments SET CommentActivate = 1");
    $sql->execute();
    header("location: notifications");
    exit();
  }
  // Activate All Comments
  elseif ($action == "delete") {
    $CommentID =  isset($_GET['id']) && is_numeric($_GET['id']) ? intval($_GET['id'], 10) : false;
    $sql = $db->prepare("DELETE FROM comments WHERE CommentID = ?");
    $sql->execute([$CommentID]);
    header("location: notifications");
    exit();
  }

  if ($action == 'updateProfile') {
    $userID =  isset($_GET['id']) && is_numeric($_GET['id']) ? intval($_GET['id'], 10) : false;
    $userName = $_POST['username'];
    $password = !empty($_POST['newpassword']) ? password_hash($_POST['newpassword'], 1) : $_POST['oldpassword'];
    $fullName = $_POST['fullname'];
    $sql = $db->prepare("UPDATE users SET UserName = ?, FullName = ?, UserPassword = ? WHERE UserID = ?");

    $sql->execute([$userName, $fullName, $password, $userID]);
    header("location: profile");
    exit();
  }