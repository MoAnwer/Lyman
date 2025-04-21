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
    "title" => "الكتب",
    "baseCss" => "base/admin",
  ]);


  if ($_SERVER['REQUEST_METHOD'] === "POST") {

    // rename file to custom name
    Uploader::renameFile('book', 'book');

    // where is target dir
    $targerDir = "../" . $uploadsBooks;

    // upload book to target dir
    Uploader::uploadFile($targerDir, 'book');

    // add book to database
    Book::create([
      'name' => strip_tags($_POST['name']),
      'category' => strip_tags($_POST['book_categroy']),
      'book_link' => $targerDir . strip_tags($_FILES['book']['name'])
    ]);

    Route::redirectTo("../../view?resource=pdf&id=" . Book::lastId());

  }
?>
<body>
  <?php
  Components::SideBar(['links' => ['logoutLink' => "../" . $funcs . "logout.php"]]);
  ?>
  <section class="home">
    <div class="text">الكتب</div>
      <?php 
        
        if(isset($_GET['show']) && $_GET['show'] == 'list') {

          echo '<div class="book-list">';

              foreach (Book::all('DESC') as $book) :
              
                Components::BookCard($book);
                
                endforeach;

          echo '</div>';
        
        } else {

          echo '<a href="http://lyman.com/admin/books?show=list" class="books-list-link">قائمة الكتب</a>';

          Components::newBookForm('books');

        }

      ?>
    </section>
    <i hidden class="colors-icon">
    <script src="../<?=$js?>dashboard.js"></script>
    <script src="../<?=$js?>colors.js"></script>
</body>
</html>