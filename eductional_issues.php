<?php 
  ob_start("ob_gzhandler");
  include "init.php";
  include $funcs . "db.php";

  Components::Header([
    "title" => "قضايا تربوية",
    "baseCss" => "base/art",
    "meta" => [
      "desc" => "الحصص التعليمية ليمان التعليمي",
      "keywords" => "الإسطوانة التعليمية من سيربح المليون",
    ]
  ]);

  Components::Landing([
    "title" => "قضايا تربوية",
    "icon" => "fas fa-pen-nib"
  ]);
?>
  <section class="articles">
    <div class="articles-container">
      <?php
        $issue = 'قضايا تربوية';
        $sql = $db->query("SELECT ArtID, ArtImg, ArtTitle, ArtBio, ArtDate, ArtViews FROM articles WHERE ArtTags LIKE '%$issue%'");
        $issues = $sql->fetchAll(PDO::FETCH_ASSOC);
        foreach ($issues as $issue) {
          Components::Article([
            'id'     => $issue['ArtID'],
            'img'    => "http://lyman.com/" . $uploadsImages . $issue['ArtImg'],
            'title'  => $issue['ArtTitle'],
            'bio'    => $issue['ArtBio'],
            'date'   => $issue['ArtDate'],
            'views'  => $issue['ArtViews'],
            'admin'  => Session::has('lyman_admin') ? Session::get('lyman_admin') : null
          ]);
        }
      ?>
    </div>
  </section>
  <?php Components::Footer();?>
</body>
</html