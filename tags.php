<?php
  ob_start("ob_gzhandler");
  include "init.php";
  include $funcs . "db.php";
  // GET Tag
  $tag = isset($_GET['tag']) && !empty($_GET['tag']) ? htmlspecialchars(trim($_GET['tag'])) : FALSE;
  // Tag count
  $tagCount =  Article::getTagCount($tag);

  Components::Header([
    'title' => "Tag | $tag",
    'baseCss' => "base/tag",
    'meta' => [
      "desc" => "$tag في ليمان التعليمي",
      "keywords" => "المقالات تعليمية ليمان التعليمي",
    ]
  ]);

  ?>
  <section class="tags">
    <div class="art-count">
      <i class="fa fa-tags"></i>
      <?php if ($tagCount > 0) {?>
        تم العثور على <span><?= $tagCount;?></span> من المقالات تحتوي على <q> <?=$tag?> </q> 
        <?php } else { ?>
          لم يتم العثور على <q> <?=$tag?> </q> 
      <?php } ?>
    </div>
    <div class="tags-container">
      <?php
        // Get Tag Data
        $tags =  Article::getTagData($tag);
        // Tags Counting
        $indexOfTag = 1;
        foreach ($tags as $tag) {
          Components::Tag([
            'id'    => $tag['ArtID'],
            'title' => $tag['ArtTitle'],
            'views' => $tag['ArtViews'],
            'count' => $indexOfTag++
          ]);
        }?>
    </div>
  </section>
  <?php Components::footer();  ob_end_flush();?>
</body>
</html>