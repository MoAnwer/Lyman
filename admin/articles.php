<?php
  include "../init.php";
  $dots = "../";
  include $dots . $funcs . "db.php";
  
  $css = $dots . $css;
  $image = $dots . $image;
  $tpl = $dots . $tpl;

  $noNav = true;

  $action = filter($_GET["action"] ?? 'show', 'string');

  ! Session::has("lyman_admin") ? Route::redirectTo("../login") : false;

  Components::Header([
    "title" => "المقالات",
    "baseCss" => "base/admin",
  ]);

  if ($_SERVER['REQUEST_METHOD'] == "POST") {

    $img = '';

    // Extract img extension
    $extension = explode('/', $_FILES['img']['type'])[1];

    // Updata the upload img and set has extension 
    $_FILES['img']['name'] = time() . '.' . $extension;
  
    $img = $_FILES['img']['name']; 

    $imageTargetDir = "../" . $uploadsImages;

    // Uploading Article img
    Uploader::uploadImg($imageTargetDir, "img");

    Article::create([
      'img'      => $img,
      'title'    => $_POST['title'],
      'bio'      => $_POST['bio'],
      'table'    => $_POST['table-content'],
      'author'   => Session::get('lyman_username'),
      'content'  => $_POST['content'], 
      'keywords' => $_POST['keywords'],
    ]);

    Route::redirectTo("../../articles");
  }
?>

<body>
  <?php
  Components::SideBar([
    'links' => [
      'logoutLink' => "../" . $funcs . "logout.php"
    ]
  ]);
  ?>
  <section class="home">
    <div class="text">المقالات</div>
    <?php if($action == 'show') :?>
      <div class="new-article">
        <form action="<?=htmlspecialchars("articles")?>" method="post" enctype="multipart/form-data">
          <input type="text" name="title" placeholder="عنوان المقال" required/>
          <input type="text" name="bio" placeholder="وصف المقال" required/>
          <textarea name="table-content" placeholder="جدول المحتويات (قم بالفصل بعلامة , )" required></textarea>
          <textarea name="content" cols="30" rows="10" placeholder="محتوي المقال" required style="white-space: pre;"></textarea>
          <textarea name="keywords" cols="0" rows="0" placeholder=" الكلمات الدالة (قم بالفصل بعلامة , )" required></textarea>
          <input type="file" name="img" onchange="showEvent(event)" accept="image/*">
          <label for="">معاينة الصورة: </label>
          <img src="" width="100" id="file-preview" alt='image'>
          <input type="submit" value="إضافة">
        </form>
    </div>
    <?php elseif($action == 'edit') :
      $id = isset($_GET['id']) ? htmlspecialchars($_GET["id"]) : Auth::forbidden();
      $sqlQuery = $db->prepare('SELECT * FROM articles WHERE ArtID = ?');
      $sqlQuery->execute([$id]);
      $article = $sqlQuery->fetch(PDO::FETCH_ASSOC);
      ?>
      <form action="<?=htmlspecialchars("functions/editArticle")?>" method="post" enctype="multipart/form-data">
        <input type="text" name="title"  required value="<?= $article['ArtTitle']?>"/>
        <input type="text" name="bio" placeholder="وصف المقال" required value="<?=$article['ArtBio']?>"/>
        <textarea name="table-content" placeholder="جدول المحتويات (قم بالفصل بعلامة , )" ><?=$article['ArtTableContent']?></textarea>
        <textarea name="content" cols="30" rows="10" placeholder="محتوي المقال"><?=$article['ArtContent']?></textarea>
        <textarea name="keywords" cols="0" rows="0" placeholder=" الكلمات الدالة (قم بالفصل بعلامة , )"><?=$article['ArtTags']?>
        </textarea>
        <input type="hidden" name="id" value="<?= $id?>">
        <input type="hidden" name="oldImg" value="<?= $article['ArtImg']?>">
        <input type="file" name="img" onchange="showEvent(event)">
        <img src="http://lyman.com/<?=$uploadsImages . $article['ArtImg']?>" width="150" id="file-preview">
        <input type="submit" value="إضافة" name="updata">
      </form> 
    <?php endif;?>
    <?php if($action == 'delete') :
      $id = isset($_GET['id']) ? htmlspecialchars($_GET["id"]) : Auth::forbidden();
      $sqlQuery = $db->prepare('SELECT ArtImg FROM articles WHERE ArtID = ?');
      $sqlQuery->execute([$id]);
      $artImg = $sqlQuery->fetch(PDO::FETCH_ASSOC)['ArtImg'];
    ?>
      <div class="new-article">
        <form action="<?=htmlspecialchars("functions/deleteArticle")?>" method="get">
        <h4>هل أنت متأكد من هذا ؟ </h4>
        <input type="hidden" name="id" value="<?= $id?>">
        <input type="hidden" name="img" value="<?= $artImg?>">
        <input type="submit" value="حذف">
      </form>
    <?php endif;?>
  </section>
  <script src="../<?=$js?>dashboard.js"></script>
  <script>
    function showEvent(event) {
      var input = event.target;
      let reader = new FileReader();
      reader.onload = function () {
        var dataURL = reader.result;
        var output = document.getElementById('file-preview');
        output.src = dataURL;
      }
      reader.readAsDataURL(input.files[0])
    }
  </script>
</body>
</html>