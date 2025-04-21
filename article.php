<?php
  ob_start("ob_gzhandler");

  include "init.php";
  include $funcs . "db.php";

  $id = filter($_GET['artid'] ?? 0, 'int');

  $articleData =  Article::getArticleById($id, TRUE);

  
  !$articleData ? Components::error([
    'statusCode' => 404,
    'message' => 'عفواً هذا المقال غير موجود'
  ]) : true;
  
  $saveArtjson = json_encode([$articleData->ArtID, 'article']);
  
  $date            =  Article::getArabicDate("-", $articleData->ArtDate);
  $tableOfContent  =  Article::getArtTableContent(",", $articleData->ArtTableContent);
  $artTags         =  Article::getArtTableContent(",", $articleData->ArtTags);

  Components::Header([
    'title' => $articleData->ArtTitle,
    'baseCss' => "base/article",
    'meta' => [
      'desc' => $articleData->ArtBio .  " - ليمان التعليمي",
      'keywords' => implode(',', $artTags)
    ]
  ]);

  Article::incrementViews($id);
  
?>
<article>
  <div class="container">
    <div class="article-main">
      <h2><?= $articleData->ArtTitle ?></h2>
      <p><?= $articleData->ArtBio ?></p>
      <div class="article-copyright">
        <span class="writer" title="الكاتب" ><i class="fa fa-pen"></i><?=$articleData->ArtAuthor?></span>
        <span class="data" title="تاريخ النشر" ><i class="fa fa-calendar-days"></i><?=$date?></span>
      </div>
    </div>
    <div class="article-content">
      <div class="article-img">
        <img src="http://lyman.com/<?=$uploadsImages . $articleData->ArtImg?>" alt="<?= $articleData->ArtImg?>" loading="lazy">
      </div>
      <br>
      <div class="article-text-content">
        <p>المحتويات : </p>
        <div class="article-content-table">
          <ul>
            <?php foreach ($tableOfContent as $content) {
              echo "<li class='item'>" . $content . "</li>";
            }?>
          </ul>
        </div>
        <div class="article-text-body-content"><?=$articleData->ArtContent?></div>
        <div class="key-words">الكلمات الدلالية : </div>
        <div class="tags">
          <?php foreach ($artTags as $tag) {
            echo "<a href='http://lyman.com/tags?tag=$tag' class='tag'>$tag</a>";
          }?>
          <?php 
            if(Session::has('lyman_username')) {
              if (!User::saveCheck($articleData->ArtID, Session::get('user_id'))) :?>
                <button id='save' title="حفظ المقالة في المفضلة">
                  <i class='fas fa-bookmark'></i>
                </button>
              <?php else:?>
                <button class="saved">
                  <i class='fas fa-bookmark'></i>
                  محفوظة
                </button>
              <?php endif;
            } ?>
        </div>
      </div>
    </div>
    <div class="random-articles">
      <div class="random-title">مقالات عشوائية: </div>
      <div class="cards">
        <?php foreach (Article::randomArticles() as $article) :?>
          <div class="article-card">
          <div class="img">
            <img src="<?= $uploadsImages . $article['ArtImg'] ?>">
          </div>
          <div class="description">
            <a href="http://lyman.com/article?artid=<?=$article['ArtID']?>"><?= $article['ArtTitle'] ?></a>
          </div>
        </div>
        <?php 
          endforeach; 
          Session::forget('hasView');
        ?>
      </div>
    </div>
  </div>
</article>
<script type="text/javascript">
  document.querySelector('.article-text-body-content').onselectstart = () => false;
  document.querySelector('.article-text-body-content').oncontextmenu = () => false;

  let saveBtn = document.querySelector('#save');

  function saveArticle() {
    const data = {
      userid: <?= Session::get('user_id')?>,
      artid: <?= $articleData->ArtID?>, 
      category: "article"
    };
    fetch('/includes/functions/saveArticle', {
      method: 'POST', 
      headers: {
        'Content-Type': 'application/json', 
      },
      body: JSON.stringify(data) 
    }).then(data => {
      saveBtn.className = 'saved';
      saveBtn.lastChild.textContent = "تم الحفظ ";
      saveBtn.id = '';
    }).catch((error) => {
      console.error('خطأ:', error); // display error 
    });
  }

  saveBtn.addEventListener('click', () => saveArticle());
    
</script>
<?php Components::footer(); ob_end_flush();?>