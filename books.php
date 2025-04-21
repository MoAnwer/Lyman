<?php

  include 'init.php';
  include $funcs . 'db.php';
  
  Components::Header([
    'title' => "الكتب",
    'baseCss' => "base/books",
    'meta' => [
      'desc' => "الكتب التعليمية و المؤالفات التربوية و كتب المرحلة المتوسطة و الصف السادس - ليمان التعليمي",
      'keywords' => "الكتب التعليمية و المؤالفات التربوية و كتب المرحلة المتوسطة و الصف السادس - ليمان التعليمي"
    ]
  ]);

  Components::Landing(["الكتب", "fas fa-newspaper"]);
  
  // get all books 
  $books = Book::all();

  // Stages of books arrays
  $baseBooks = [];
  $middleBooks = [];
  $educationalBooks = [];

  // add books to her stage
  foreach ($books as $book) {
    str_contains($book->category, 'إبتدائي') ?  $baseBooks[] = $book          :  '';
    str_contains($book->category, 'متوسط')   ?  $middleBooks[] = $book        :  '';
    str_contains($book->category, 'تعليمي')  ?  $educationalBooks[] = $book   :  '';
  }
  
  ?>
  <div class="stages">
    <div class="choosing-box">
      <div class="stage-title">
        <h2>المرحلة الإبتدائية</h2>
      </div>
      <div class="container">
        <div class="books">
          <?php foreach ($baseBooks as $book) {
            ?>
              <div class="book">
                <div class="head">
                  <i class="fas fa-newspaper"></i>
                </div>
                <div class="text-content">
                  <a href="http://lyman.com/view?resource=pdf&id=<?=$book->id?>">
                    <?=$book->name?>
                  </a>
                  <span class="class"><?=str_replace('_', ' ', $book->category)?></span>
                </div>
              </div>
          <?php }?>
          </ul>
        </div>
      </div>
    </div>
    <div class="choosing-box">
      <div class="stage-title">
        <h2>المرحلة المتوسطة</h2>
      </div>
      <div class="container">
        <div class="books">
          <?php foreach ($middleBooks as $book) {
            ?>
              <div class="book">
                <div class="head">
                  <i class="fas fa-newspaper"></i>
                </div>
               <div class="text-content">
                  <a href="http://lyman.com/view?resource=pdf&id=<?=$book->id?>">
                    <?=$book->name?>
                  </a>
                  <span class="class"><?=str_replace('_', ' ', $book->category)?></span>
                </div>
              </div>
          <?php }?>
          </ul>
        </div>
      </div>
    </div>
    <div class="choosing-box" id="d.anwerbooks">
      <div class="stage-title">
        <h2>مؤلفات د.أنور ليمان</h2>
      </div>
      <div class="container">
        <div class="books">
          <?php foreach ($educationalBooks as $book) {
            ?>
              <div class="book">
                <div class="head">
                  <i class="fas fa-newspaper"></i>
                </div>
               <div class="text-content">
                  <a href="http://lyman.com/view?resource=pdf&id=<?=$book->id?>">
                    <?=$book->name?>
                  </a>
                  <span class="class"><?=str_replace('_', ' ', $book->category)?></span>
                </div>
              </div>
          <?php }?>
          </ul>
        </div>
      </div>
    </div>
  </div>

  <?php Components::footer();?>