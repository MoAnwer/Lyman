<?php
  include "../init.php";
  include "../" . $funcs . "db.php";
  include "../" . $classes .  "Components.php";
  include "../" . $classes .  "Subjects.php";
  include "../" . $classes .  "Route.php";
  $css = "../" . $css;
  $image = "../" . $image;
  $tpl = "../" . $tpl;
  $funcs = "../" . $funcs;
  $noNav = true;

  !isset($_SESSION["lyman_admin"]) ? Route::redirectTo("../login") : false;

  Components::Header([
    "title" => "الحصص",
    "baseCss" => "base/admin",
  ]);

  $action = htmlspecialchars($_GET['action']) ?? "show";
?>

<body>
  <?php
  Components::SideBar([
    'links' => [
      'logoutLink' => "../". $funcs . "logout.php"
    ]
  ]);
  ?>
  <section class="home">
    <div class="text">الحصص</div>
    <?php if ($action == "show") {
      ?>
      <div class="actions-container">
        <span class="title">المواد</span>
        <div class="boxes-container">
          <a href="http://lyman.com/admin/classes?action=subjects_list" class="action-box">
            <i class="fas fa-bars"></i>
            قائمة المواد
          </a>
          <a href="http://lyman.com/admin/classes?action=add_subject" class="action-box">
            <i class="fas fa-plus-circle"></i>
            إضافة مادة 
          </a>
          <a href="http://lyman.com/admin/classes?action=edit_subject" class="action-box">
            <i class="fas fa-edit"></i>
            تعديل مادة 
          </a>
          <a href="http://lyman.com/admin/classes?action=delete_subject" class="action-box">
            <i class="fas fa-xmark-circle"></i>
            حذف مادة 
          </a>
        </div>
        <span class="title">الدروس</span>
        <div class="boxes-container">
          <a href="http://lyman.com/admin/classes?action=lessons_list" class="action-box">
            <i class="fas fa-plus-circle"></i>
             قائمة الدروس 
          </a>
          <a href="http://lyman.com/admin/classes?action=add_lesson" class="action-box">
            <i class="fas fa-plus-circle"></i>
            إضافة درس 
          </a>
          <a href="http://lyman.com/admin/classes?action=edit_lesson" class="action-box">
            <i class="fas fa-edit"></i>
            تعديل درس 
          </a>
          <a href="http://lyman.com/admin/classes?action=delete_lesson" class="action-box">
            <i class="fas fa-xmark-circle"></i>
            حذف درس 
          </a>
        </div>
      </div>
    <?php } elseif ($action == "add_subject") { ?>
      <div class="add-subject">
        <h2 class="title">إضافة مادة :</h2>
        <form action="<?= $funcs?>addSubject.php" method="post">
          <label for="subjectName">إسم المادة :</label>
          <input type="text" name="subjectName" id="subjectName" required/>
          <label for="class"> المرحلة :</label>
          <select name="stage" id="stage">
            <option value="الإبتدائي">الإبتدائي</option>
            <option value="المتوسط">المتوسط</option>
            <option value="الثانوي">الثانوي</option>
          </select>
          <label for="class"> الصف :</label>
          <select name="class" id="class">
            <option value="الأول">الأول</option>
            <option value="الثاني">الثاني</option>
            <option value="الثالث">الثالث</option>
            <option value="الرابع">الرابع</option>
            <option value="الخامس">الخامس</option>
            <option value="السادس">السادس</option>
          </select>
          <label for="unitsNumber">عدد الوحدات :</label>
          <select name="unitsNumber" id="unitsNumber">
            <option value="1">1</option>
            <option value="2">2</option>
            <option value="3">3</option>
            <option value="4">4</option>
            <option value="5">5</option>
            <option value="6">6</option>
            <option value="7">7</option>
            <option value="8">8</option>
            <option value="9">9</option>
            <option value="10">10</option>
            <option value="11">11</option>
            <option value="12">12</option>
            <option value="13">13</option>
            <option value="14">14</option>
            <option value="15">15</option>
          </select>
          <input type="submit" value="إضافة" >
        </form>
      </div>
  <?php } elseif ($action == "lessons_list") { ?>

      <div class="book-list">

        <?php foreach (Subjects::getLesson() as $book) :
          
          Components::BookCard($book);
            
          endforeach; 
        ?>

      </div>

  <?php } elseif($action == "add_lesson") { ?>
      <div class="upload-video">
        <form action="http://lyman.com/includes/functions/uploadLesson.php" method="post" enctype="multipart/form-data">
          <label for="subjectName"> إسم المادة :</label>
          <select name="subjectName" id="subjectName">
            <?php 
              $subjects = Subjects::getSubjects();
              foreach ($subjects as $subjects) {
                $subjectName = $subjects['SubjectName'];
                echo "<option value='$subjectName'>$subjectName</option>\n";
              }
            ?>
          </select>
          <label for="lessonName"> إسم الدرس :</label>
          <input type="text" name="lessonName" id="lessonName" required>
          <label for="unit">في الوحدة رقم:</label>
          <select name="unit" id="unit">
            <option value="1">1</option>
            <option value="2">2</option>
            <option value="3">3</option>
            <option value="4">4</option>
            <option value="5">5</option>
            <option value="6">6</option>
            <option value="7">7</option>
            <option value="8">8</option>
            <option value="9">9</option>
            <option value="10">10</option>
            <option value="11">11</option>
            <option value="12">12</option>
            <option value="13">13</option>
            <option value="14">14</option>
            <option value="15">15</option>
          </select>
          <label for="class"> الصف  :</label>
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
          <label for="lessonVideo"> الدرس :</label>
          <input type="file" name="lessonVideo" id="lessonVideo" accept=".mp4">
          <label for="poster"> الصورة المصغرة :</label>
          <input type="file" name="poster" id="poster" accept=".png,.jpg,.jpeg">
          <input type="submit" value="رفع">
        </form>
      </div>
  <?php } elseif($action == "edit_lesson" && !empty($_GET['lesson_id'])) {
    
    $id = isset($_GET['lesson_id']) ? htmlspecialchars($_GET["lesson_id"]) : Auth::forbidden();
    $sqlQuery = $db->prepare('SELECT * FROM videos WHERE VideoID = ?');
    $sqlQuery->execute([$id]);
    $video = $sqlQuery->fetch(PDO::FETCH_ASSOC);

    ?>
      <div class="add-subject">
        <form action="http://lyman.com/admin/functions/editLesson.php" method="POST" enctype="multipart/form-data">
        <h2 class="title">تعديل درس :</h2>
          <label for="lessonName"> إسم المادة :</label>
          <input type="text" name="subjectName" id="subjectName" value="<?= $video['VideoSubject']?>">
          <label for="lessonName"> إسم الدرس :</label>
          <input type="text" name="lessonName" id="lessonName" value="<?= $video['VideoName']?>">
          <label for="unit">في الوحدة رقم:</label>
          <input type="number" name="unit" id="unit" value="<?=$video['VideoUnit'];?>" max='15' min='1'/>
          <label for="class"> الصف  :</label>
          <input name="class" id="class" value="<?=$video['VideoClass']?>">
          <label for="stage"> المرحلة :</label>
          <input name="stage" id="stage" value="<?=$video['VideoStage']?>"/>
          <label for="lessonVideo"> الدرس :</label>
          <input type="file" id="lessonVideo" accept="video/*">
          <input type="hidden" name="lessonVideo" value="<?= $video['VideoLink']?>">
          <label for="poster"> الصورة المصغرة :</label>
          <input type="file"  id="poster" accept="image/*" >
          <input type="hidden" name="poster" value="<?= $video['VideoPoster']?>">
          <input type="hidden" name="id" value="<?= $video['VideoID']?>">
          <input type="submit" value="تحديث" name="update">
        </form>
      </div>
    <?php } elseif ($action = 'delete_lesson'  && !empty($_GET['lesson_id'])) {
      
      $id = isset($_GET['lesson_id']) ? htmlspecialchars($_GET["lesson_id"]) : false;
      $sqlQuery = $db->prepare('SELECT * FROM videos WHERE VideoID = ?');
      $sqlQuery->execute([$id]);

      $data = $sqlQuery->fetch(PDO::FETCH_ASSOC);

      $video = $data['VideoLink'];
      $stage = $data['VideoStage'];

      ?>
        
      <div class="new-article">
        <form action="<?=htmlspecialchars("functions/deleteLesson")?>" method="get">
        <h4>هل أنت متأكد من هذا ؟ </h4>
        <input type="hidden" name="id" value="<?= $id?>">
        <input type="hidden" name="lesson" value="<?= $video?>">
        <input type="hidden" name="stage" value="<?= $stage?>">
        <input type="submit" value="حذف">
      </form>
    <?php } elseif($action = 'edit_subject'  && !empty($_GET['id'])) {
            
      $id = isset($_GET['id']) ? htmlspecialchars($_GET["id"]) : false;
      $sqlQuery = $db->prepare('SELECT * FROM subjects WHERE SubjectID = ?');
      $sqlQuery->execute([$id]);

      $data = $sqlQuery->fetch(PDO::FETCH_ASSOC);
      ?>
      <div class="add-subject">
        <form action="http://lyman.com/admin/functions/editSubject.php" method="POST" enctype="multipart/form-data">
        <h2 class="title">تعديل درس :</h2>
          <label for="lessonName"> إسم المادة :</label>
          <input type="text" name="SubjectName" id="subjectName" value="<?= $data['SubjectName']?>">
          <label for="lessonName"> المرحلة  :</label>
          <input type="text" name="SubjectStage" id="lessonName" value="<?= $data['SubjectStage']?>">
          <label for="lessonName"> الصف  :</label>
          <input type="text" name="SubjectClass" id="lessonName" value="<?= $data['SubjectClass']?>">
          <label for="unit">  عدد الوحدات :</label>
          <input type="number" name="SubjectUnitsNumber" id="unit" value="<?=$data['SubjectUnitsNumber'];?>" max='15' min='1'/>
          <input type="hidden" name="SubjectID" value="<?=$data['SubjectID']?>">
          <input type="submit" value="تحديث">
        </form>
      </div>
    <?php }?>
  </section>
  <script src="../<?=$js?>dashboard.js"></script>
</body>
</html>