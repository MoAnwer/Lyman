<?php
  ob_start("ob_gzhandler");
  include "init.php";
  include $funcs . "db.php";
  Components::Header([
    'title' => "المقالات",
    'baseCss' => "base/art",
    'meta' => [
      "desc" => "ليمان التعليمي قسم المقالات التعليمية",
      "keywords" => "المقالات تعليمية ليمان التعليمي",
    ]
  ]);
  Components::Landing(["المقالات التعليمية", "fas fa-newspaper"]);
  ?>
  <section class="articles" id="articles">
    <div class="articles-container"></div>      
    <div class="pagination"></div>
  </section>
  <?php Components::footer();?>
  <script src="<?=$js?>pagination.js"></script>
</body>
</html>