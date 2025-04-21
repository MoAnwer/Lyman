<?php
  include "../init.php";
  $dots = "../";
  include "../" . $funcs . "db.php";
  include "../" . $classes .  "Components.php";
  include "../" . $classes .  "Route.php";
  $css = "../" . $css;
  $image = "../" . $image;
  $tpl = "../" . $tpl;
  $noNav = true;

  ! Session::has("lyman_admin") ? Route::redirectTo("../login") : false;

  Components::Header([
    "title" => "الإشعارات",
    "baseCss" => "base/admin",
  ]);
  
  // Get Latest Comments
  $latestComment = getLatestWhere("*", "comments", "CommentID", [
    'limit' => 1000
  ]);
?>

<body>
  <?php
  Components::SideBar([
    'links' => [
      'logoutLink' => "../ " .$funcs . "logout.php"
    ]
  ]);
  ?>
  <section class="home">
    <div class="text">الإشعارات</div>
      <div class="latests">
        <div class="latest-box">
          <div class="title">
            <?php
              // Activate All Link
              $activateAll = "";
              if(!empty($latestComment)) {
                $activateAll = "<a href='http://lyman.com/admin/manage?action=activateAll' class='activate-all'>
                  <i class='fas fa-check-circle'></i> 
                    الموافقة على الكل
                  </a>";
              }
            ?>
            <div>
              <i class="fas fa-comment-dots"></i> تعليقات  </div>
              <?= $activateAll?>
            </div>
          <ul>
            <?php
              if(!empty($latestComment)) {
                foreach ($latestComment as $comment) {
                  if ($comment['CommentActivate'] == 0) {?>
                     <li>
                      <p>
                         <b>[ <?=$comment['UserName']?> ] : </b>
                        <?=$comment['Comment']?>
                      </p>
                      <span>
                        <a href='http://lyman.com/admin/manage?action=activate&id=<?=$comment['CommentID']?>' title="موافقة">
                        <i class='fas fa-check-circle'></i>
                        </a>
                        <a href="http://lyman.com/admin/manage?action=delete&id=<?=$comment['CommentID']?>" class='delete' title="حذف">
                          <i class='fas fa-xmark-circle'></i>
                          </a>
                        </span>
                      </li>
                  <?php 
                  } else {?>
                     <li>
                       <p>
                         <b>[ <?=$comment['UserName']?> ] : </b>
                          <?= $comment['Comment'] ?>
                       </p>
                        <span>
                          <b>[ مفعل ]</b>
                          <a href="http://lyman.com/admin/manage?action=delete&id=<?=$comment['CommentID']?>" class='delete' title="حذف">
                            <i class='fas fa-xmark-circle'></i> 
                          </a>
                        </span>
                    </li>
                  <?php }
                }
              } else {
                echo "<div class='no-comments'>ليس هناك تعليقات </di>";
              }
            ?>
          </ul>
        </div>
      </div>
  </section>
  <script src="../<?=$js?>dashboard.js"></script>
</body>
</html>