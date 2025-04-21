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
    "title" => "لوحة التحكم",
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
    <div class="text">لوحة التحكم</div>
      <div class="statistics">
        <div class="stat">
          <div class="st-head">
            عدد المستخدمين
          </div>
          <span class="count">
            <?= countItems("UserID", "users");?>
          </span>
        </div>
        <div class="stat">
          <div class="st-head">
            عدد التعليقات
          </div>
          <span class="count">
            <?= countItems("CommentID", "comments");?>
          </span>
        </div>
        <div class="stat">
          <div class="st-head">عدد الدروس</div>
          <span class="count">
            <?= countItems("VideoID", "Videos");?>
          </span>
        </div>
        <div class="stat">
          <div class="st-head">عدد المقالات</div>
          <span class="count">
            <?= countItems("ArtID", "articles");?>
          </span>
        </div>
      </div>
      <div class="latests">
        <?php $latestCount = 5?>
        <div class="latest-box">
          <div class="title">
            <div>
              <i class="fa fa-users"></i> أخر <?= $latestCount?> مستخدمين 
            </div>
          </div>
          <ul>
            <?php 
              // Get Latest Users
              $latestUsers = getLatest('*', "users", "UserID", $latestCount);
              foreach ($latestUsers as $user) {
                echo "<li>" . $user['UserName'] . "</li>";
              }
            ?>
          </ul>
        </div>
        <div class="latest-box">
          <div class="title">
            <div>
              <i class="fas fa-indent"></i> أخر <?= $latestCount?> دروس مرفوعة  
            </div>
          </div>
          <ul>
            <?php
              // Get Latest Users
              $latestVideos= getLatest("*", "videos", "VideoID", $latestCount);
              foreach ($latestVideos as $video) {
                echo "<li>" . $video['VideoName'] . "<span><a href='http://lyman.com/admin/classes?action=edit_lesson&lesson_id={$video['VideoID']}'><i class='fas fa-edit'></i> تعديل</a></span></li>";
              }
            ?>
          </ul>
        </div>
      </div>
  </section>
  <i hidden class="colors-icon">
  <script src="../<?=$js?>dashboard.js"></script>
  <script src="../<?=$js?>colors.js"></script>
</body>
</html>