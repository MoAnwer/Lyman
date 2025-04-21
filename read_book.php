<?php
  include 'init.php';
  include $funcs . 'db.php';
  
  Components::Header([
    'title' => " الكتب",
    'baseCss' => "base/content",
    'meta' => [
      'desc' => "الكتب التعليمية و المؤالفات التربوية و كتب المرحلة المتوسطة و الصف السادس - ليمان التعليمي",
      'keywords' => "الكتب التعليمية و المؤالفات التربوية و كتب المرحلة المتوسطة و الصف السادس - ليمان التعليمي"
    ]
  ]);

  $book = $uploadsBooks . $_GET['book'];

  ?>


  <div class="container">
    <iframe src="<?= $book?>" frameborder="1"></iframe>
  </div>