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
  
  Components::Header([
    "title" => "الألعاب التعليمية",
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
  ?>
  <section class="home">
    <div class="text">الالعاب التعليمية</div>
      <div class="add-subject">
        <h2 class="title">إضافة لعبة :</h2>
        <form action="../admin/functions/addGame.php" method="post" enctype="multipart/form-data">
          <label for="gameName">اسم العبة :</label>
          <input type="text" name="gameName" id="gameName" required/>
          <label for="gameDesciption">وصف العبة :</label>
          <input type="text" name="gameDesciption" id="gameDesciption" required/>
          <label for="subject">المادة :</label>
          <input type="text" name="subject" id="subject" required/>
          <label for="class"> الصف :</label>
          <select name="class" id="class">
            <option value="الأول">الأول</option>
            <option value="الثاني">الثاني</option>
            <option value="الثالث">الثالث</option>
            <option value="الرابع">الرابع</option>
            <option value="الخامس">الخامس</option>
            <option value="السادس">السادس</option>
          </select>
          <label for="stage"> المرحلة :</label>
          <select name="stage" id="stage">
            <option value="الإبتدائي">الإبتدائي</option>
            <option value="المتوسط">المتوسط</option>
            <option value="الثانوي">الثانوي</option>
          </select>
          <label for="gameSwfFile"> ملف اللعبة :</label>
          <input type="file" name="gameSwfFile" id="gameSwfFile" accept=".swf">
          <input type="submit" name="addGame" value="إضافة" >
        </form>
      </div>
  </section>
  <i hidden class="colors-icon">
  <script src="../<?=$js?>dashboard.js"></script>
  <script src="../<?=$js?>colors.js"></script>
</body>
</html>