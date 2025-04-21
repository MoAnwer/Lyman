<!DOCTYPE html>
<html lang="ar">
<head>
  <meta charset="UTF-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link rel="icon" href="./<?= $image?>png_logo.png">
  <link rel="shortcut" href="./<?= $image?>png_logo.png">
  <link rel="stylesheet" href="./<?= $css . $baseCss?>">
  <link rel="stylesheet" href="./<?= $css?>core/all.min.css">
  <meta property="og:site" content="ليمان التعليمي"/>
  <meta property="og:title" content="ليمان التعليمي , متعة التعلم"/>
  <meta property="og:description" content="<?=$desc?>"/>
  <meta property="og:image" content="https://lyman.000.pe/data/uploads/images/1719555092/jpeg">
  <title><?=$title?></title>
  <meta name="description" content="<?=$desc?>" />
  <meta name="keywords" content="<?=$keywords?>" />
  <script type="application/ld+json">
    <?= generateJsonD($jsonD);?>
  </script>
</head>
<body>
<?php
if (!isset($noNav)) {
  ?>
  <header>
    <div class="container">
      <h2 class="logo">ليمان التعليمي</h2>
      <nav class="navbar">
        <ul id="nav-links">
          <li><a href="http://lyman.com/" class="nav-link">الرئيسية<i class="fas fa-home"></i></a></li>
          <li><a href="http://lyman.com/interactive_classes" class="nav-link"> التفاعلية<i class="fas fa-atom"></i></a></li>
          <li><a href="http://lyman.com/content" class="nav-link">المحتوى<i class="fas fa-indent"></i></a></li>
          <li><a href="http://lyman.com/articles" class="nav-link"> المقالات<i class="fas fa-newspaper"></i></a></li>
          <li><a href="http://lyman.com/team" class="nav-link">فريقنا<i class="fas fa-people-roof"></i></a></li>
          <li><a href="http://lyman.com/eductional_issues" class="nav-link"> قضايا تربوية<i class="fas fa-pen-nib"></i></a></li>
          <li><a href="http://lyman.com/books" class="nav-link">الكتب<i class="fas fa-newspaper"></i></a></li>
          <?php 
            if (Session::has('lyman_username')) {

              $username = Session::get('lyman_username');

              echo "<li title='$username'><a href='profile' class='nav-link'>$username<i class='fas fa-user-circle'></i></a></li>";

            } else {

              echo "<li title='تسجيل دخول'><a href='login' class='nav-link'>تسجيل دخول<i class='fas fa-user-circle'></i></a></li>";

            }
          ?>
        </ul>
    </div>
    </nav>
  </header>
  <div class="settings-overly"></div>
  <header id="header">
    <nav id="nav">
      <i class="fas fa-bars" id="menu"></i>
      <h2>ليمان التعليمي</h2>
  </header>
  <aside id="bars">
    <i class="fas fa-xmark" id="close"></i>
    <span>ليمان التعليمي</span>
    <ul class="home-links">
      <li><a href="http://lyman.com/" class="link"><i class="fas fa-home"></i>الرئيسية</a></li>
      <li><a href="http://lyman.com/Interactive_classes" class="link"> <i class="fas fa-atom"></i>التفاعلية</a></li>
      <li><a href="http://lyman.com/Content" class="link"><i class="fas fa-indent"></i>المحتوى</a></li>
      <li><a href="http://lyman.com/Articles" class="link"> <i class="fas fa-newspaper"></i>المقالات</a></li>
      <li><a href="http://lyman.com/Team" class="link"><i class="fas fa-people-roof"></i>فريقنا</a></li>
      <li><a href="http://lyman.com/Eductional_issues" class="link"><i class="fas fa-pen-nib"></i>قضايا تربوية</a></li>
      <li><a href="http://lyman.com/Eductional_issues" class="link"><i class="fas fa-newspaper"></i>الكتب</a></li>
      <?php 
      if (Session::has('lyman_username')) {
        
        $username = Session::get('lyman_username');

        echo "<li title='$username'>
                <a href='http://lyman.com/Profile' class='nav-link'>
                  <i class='fas fa-user-circle'></i>
                  $username
                </a>
              </li>";
      } else {

        echo "<li title='تسجيل دخول' >
                <a href='http://lyman.com/Login' class='nav-link'>
                  <i class='fas fa-user-circle'></i> تسجيل دخول 
                </a>
              </li>";
      }?>
    </ul>
  </aside>
  <?php
}?>