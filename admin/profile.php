<?php

  include "../init.php";
  $dots = "../";
  include $dots . $funcs . "db.php";

  ! Session::has("lyman_admin") ? Route::redirectTo("../login") : false;

  // reset the main variables
  $css = $dots . $css;
  $image = $dots . $image;
  $tpl = $dots . $tpl;


    // don't include navbar links
  $noNav = true;
  $pageTitle = 'الملف الشخصي';
  Components::Header([
    "title" => $pageTitle,
    "baseCss" => "base/admin",
  ]);
?>

<body>
  <?php
  Components::SideBar([
    'links' => [
      'logoutLink' => "../" . $funcs ."logout.php"
    ]
  ]);

  $sql = $db->prepare('SELECT * FROM users WHERE UserName = ?');
  $sql->execute([Session::get('lyman_username')]);
  $data = $sql->fetch(PDO::FETCH_ASSOC);
  $id = $data['UserID'];
  ?>
  <section class="home">
    <div class="text"><?=$pageTitle?></div>
    <div class="profile">
    <div class="add-subject">
      <form action="http://lyman.com/admin/manage?action=updateProfile&id=<?=$id?>" method="POST" enctype="multipart/form-data">
        <h2 class="title">تعديل درس :</h2>
        <label for="lessonName"> إسم المستخدم :</label>
        <input type="text" name="username" id="subjectName" value="<?= $data['UserName']?>">
        <label for="lessonName"> كلمة السر ("اتركها فارغة إذا كنت لا تريد تعديلها")  :</label>
        <input type="text" name="newpassword" id="subjectName" >
        <label for="lessonName"> الإسم رباعي :</label>
        <input type="text" name="fullname" id="subjectName" value="<?= $data['FullName']?>">
        <input type="hidden" name="oldpassword" value="<?=$data['UserPassword']?>">
        <input type="submit" value="تعديل">
      </form>
    </div>
    </div>
  </section>
  <i hidden class="colors-icon">
  <script src="../<?=$js?>dashboard.js"></script>
  <script src="../<?=$js?>colors.js"></script>
</body>
</html>