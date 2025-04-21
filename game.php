<?php
  
  include "init.php";
  include $funcs . 'db.php';
  $game = filter($_GET['gameid'] ?? 0, 'int');

  $sql = $db->prepare("SELECT * FROM games WHERE id = ?");
  $sql->execute([$game]);
  $gameData = $sql->fetch(PDO::FETCH_OBJ);

  if(!$gameData) {
    Components::error([
      'statusCode' => 404,
      'message' => 'عفواً هذه اللعبة غير موجودة'
    ]);
  }

  $gameName = $gameData->gameName;
  $gameSwf = $gameData->gameSwfFile;

  $gameSrc = $games . $gameSwf;

  Components::Header([
    "title" => "الالعاب التعليمية",
    "baseCss" => "base/class",
    "meta" => [
      "desc" => "الالعاب التعليمية ليمان التعليمي",
      "keywords" => "الإسطوانة التعليمية من سيربح المليون",
    ]
  ]);
?>
    <section class="game-container">
      <object title="<?=$gameName?>">
        <embed src="<?=$gameSrc?>"></embed>
      </object>
    </section>  
    <script src="<?=$js?>ruffle/ruffle.js"></script>

  <script>

      document.addEventListener('DOMContentLoaded', function() {
          const ruffle = document.querySelector('ruffle-embed');

          ruffle.addEventListener('slidechange', function(event) {
              const totalSlides = ruffle.slides.length; // الحصول على عدد الشرائح
              const currentSlide = event.detail.index; // الحصول على الشريحة الحالية

              if (currentSlide === totalSlides - 1) {
                  console.log('أنت في الشريحة الأخيرة!');
                  // يمكنك إضافة أي كود هنا لتنفيذ إجراء معين عند الوصول إلى الشريحة الأخيرة
              }
          });
      });

      console.log(s);
      
      
    </script> 

  <?php Components::Footer();




  /*
  if(!Session::has('lyman_username')) :?>
    <section class="game-container auth">
      <h1>قم بتسجيل الدخول اولاً حتى تستطيع تشغيل اللعبة</h1>
      <a href="login">تسجيل دخول</a>
    </section>
  <?php else: 
    
    $sql = $db->prepare('SELECT gameView FROM users WHERE UserName = ?');
    $sql->execute([Session::get('lyman_username')]);
    $gameView = $sql->fetchColumn();

    if($gameView == 0) {
      
    }
    
    ?>
  
   * 
   */