<?php 

class Auth {

  public static function isLog()  {

    if (!Session::has('lyman_username')) {

      header("HTTP/1.1 403 Forbidden");

      exit();

    } else {

      return true;

    }
  }

  public static function isAdmin(){

    if (!Session::has('lyman_admin')) {

      header("HTTP/1.1 403 Forbidden");

      exit();

    } else {

      return true;
    }
  }

  public static function forbidden(){

    header("HTTP/1.1 403 Forbidden");

    exit();
  }
  
  public static function notFount(){

    header("HTTP/1.1 404 NOT Fount");

    exit();
  }

  /**
   * login process and set sessions with username and password.
   * @param string $username
   * @param string $password
   * @return void
  */

  public static function Login(string $username, string $password) {

    global $db;

    $sql   = $db->prepare("SELECT * FROM users WHERE UserName = ?");

    $stmt  = $sql->execute([$username]);

    $data  = $sql->fetch(PDO::FETCH_ASSOC);

      // Check if the user data is exist
      if (!$data) {

        echo "<span class='error'>" . 
              errorMsg(message: 'لايوجد حساب بهذا الإسم') . 
             "</span>" ;
             
      } 
      // verify password
      else if (password_verify($password, $data['UserPassword'])) {
        
        Session::set('user_id', $data['UserID']);
        Session::set('lyman_username', $data['UserName']);

        // Is admin
        if ($data['GroupID'] == 1) {

          Session::set('lyman_admin', 'yes');
          
          Route::redirectTo("admin/dashboard");
        }

        Route::redirectTo("profile");

      } 
      // incorrect password
      else {

        echo "<span class='error'>" . 
              errorMsg(message: 'كلمة السر غير صحيحة ') . 
             "</span>" ;
      }

        
  }
      
}