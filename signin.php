<?php
  include "init.php";
  include $funcs . "db.php";
  // include $classes . "Auth.php";
  Session::has("lyman_username") ? Route::redirectTo("profile") : false; 
  ?>
<!DOCTYPE html>
<html>
  <head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" href="<?=$image?>icon.png">
    <link rel="shortcut" href="<?=$image?>icon.png">
    <link rel="apple-touch-icon" href="<?=$image?>icon.png">
    <link rel="stylesheet" href="<?=$css?>base/login.css">
    <link rel="stylesheet" href="<?=$css?>core/all.min.css">
    <title>إنشاء حساب</title>
  </head>

<?php

  $errorMsg = '';

  function signIn() {
    global $db;
    if ($_SERVER['REQUEST_METHOD'] == "POST") {
  
      $username  = addslashes(trim($_POST['username']));
      $fullName  = addslashes(trim($_POST['fullName']));
      $email     = filter_var($_POST['email'], FILTER_VALIDATE_EMAIL);
      $password  = password_hash($_POST['password'], 1);
      $repeatPassword = password_verify($_POST['repeatPassword'], $password);
  
  
      if ($password != $repeatPassword) {
        $errorMsg = "عفواً , كلمتا السر غير متطابقتين";
        echo "<span class='error'><i class='fas fa-xmark-circle'></i>  $errorMsg </span>";
        return false;
      } 
      if (strlen($password) <= 6) {
        $errorMsg = "يجب على كلمة السر الا تقل عن 6 خانات";
        echo "<span class='error'><i class='fas fa-xmark-circle'></i>  $errorMsg </span>";
        return false;
      }
       if (in_array($username, ["الرب","اله","النبي","god", "hell"])) {
        $errorMsg = "لايمكنك تعيين \"$username\" كإسم مستخدم";
        echo "<span class='error'><i class='fas fa-xmark-circle'></i>  $errorMsg </span>";
        return false;
      } 
      
  
      try {
        $sql  = $db->prepare("INSERT INTO users (UserName, UserPassword, FullName, Email, GroupID) VALUES (?, ?, ?, ?, ?)");
        $stmt  = $sql->execute([$username, $password, $fullName, $email, 0]);
  
        if ($stmt) {
          Session::set('lyman_username', $username);
          Route::redirectTo("profile");
        }
        
      } catch (PDOException $e) {
        if ($e->getCode() == 23000) {
          $errorMsg = "إسم المستخدم هذا موجود بالفعل";
          echo "<span class='error'><i class='fas fa-xmark-circle'></i>  $errorMsg </span>";
        }
      }
    }
  };
  signIn();
?>

<body>
  <div class="log sign-form">
    <form  action="<?php htmlspecialchars("signin")?>" method="post">
      <h1>إنشاء حساب</h1>
      <input type="text" name="username" placeholder="إسم المستخدم" required />
      <input type="text" name="fullName" placeholder="الإسم رباعي" required/>
      <input type="email" name="email" placeholder="البريد لإلكتروني" required/>
      <input type="password" name="password" placeholder="كلمة سر" required maxlength="16" autocomplete="new-password"/>
      <input type="password" name="repeatPassword" placeholder="إعادة كلمة سر" required maxlength="16" autocomplete="new-password"/>
      <input type="submit" value="إنشاء حساب" />
    </form>
  </div>
  <i hidden class="colors-icon">
  <script src="<?= $js?>login.js"></script>
  <script src="<?= $js?>colors.js"></script>
</body>
</html>