<?php 
  include "init.php";
  include $funcs . "db.php";

  $noNav = true;

  Session::has('lyman_admin') ? Route::redirectTo("admin/dashboard") : false;
  
  Session::has('lyman_username') && ! Session::has('lyman_admin') ? Route::redirectTo("profile") : false;

  Components::Header([
    "title" => "تسجبل دخول",
    "baseCss" => "base/login",
    "meta" => [
      "desc" => "منصة ليمان التعليمي تسجبل دخول",
      "keywords" => "تسجبل دخول",
    ]
  ]);


  if ($_SERVER['REQUEST_METHOD'] == "POST") {

    // CSRF Token Check

    if (!isset($_POST['__token']) || !password_verify('mohamed_anwer_csrf_token', $_POST['__token'])) {

      Components::error([
        'statusCode' => 403,
        'message' => 'لا تملك حق الوصول لهذه الصفحة'
      ]);

      // Delete session
      Session::forget('__token');
      
      // Regenerate session
      generateToken();


    } else {
      
      // Sended data
      $username  = filter(trim($_POST['username']), 'string');
      
      $password  = trim($_POST['password']);

      // Login process
      Auth::Login($username, $password);
    }

  }

?>
  <body>
    <div class="log">
      <form action="<?=htmlspecialchars("login")?>" method="post">
        <h1>تسجيل دخول</h1>
        <input type="text" name="username" placeholder="إسم المستخدم" required/>
        <input type="password" name="password" placeholder="كلمة السر" required/>
        <input type="hidden" name="__token" value="<?= generateToken()?>">
        <input type="submit" value="تسجيل دخول" />
        <span>ليس لديك حساب ؟ <a href="signin">إنشاء حساب جديد</a></span>
      </form>
      <div class="img">
        <img src="<?=$image?>login.svg" alt="log-in">
      </div>
    </div>
    <i hidden class="colors-icon">
      <script src="<?= $js?>colors.js"></script>
      <script src="<?= $js?>login.js"></script>
  </body>
</html>