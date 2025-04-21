<?php 
  include "init.php";

  Components::Header([
    "title" => "الدروس التفاعلية",
    "baseCss" => "base/class",
    "meta" => [
      "desc" => "الحصص التعليمية ليمان التعليمي",
      "keywords" => "الإسطوانة التعليمية من سيربح المليون",
    ]
  ]);
?>
  <?php Components::Landing(["الدروس التفاعلية", "fas fa-atom"]);?>

  <section class="examples">
    <?php Components::mainTitle([
      "title" => "الدروس",
      "desc" => "المواد التي نوفرها"
    ]);?>
    <div class="container">
      <div class="class-card">
        <div class="class-card-img">
          <img src="./<?=$image?>classes-01.jpg" alt="game">
        </div>
      </div>
      <div class="class-card">
        <div class="class-card-img">
          <img src="./<?=$image?>classes-19.jpg" alt="game">
        </div>
      </div>
      <div class="class-card">
        <div class="class-card-img">
          <img src="./<?=$image?>classes-20.jpg" alt="game">
        </div>
      </div>
      <div class="class-card">
        <div class="class-card-img">
          <img src="./<?=$image?>classes-21.jpg" alt="game">
        </div>
      </div>
      <div class="class-card">
        <div class="class-card-img">
          <img src="./<?=$image?>classes-23.jpg" alt="game">
        </div>
      </div>
      <div class="class-card">
        <div class="class-card-img">
          <img src="./<?=$image?>classes-18.jpg" alt="game">
        </div>
      </div>
    </div>
  </section>
  <section class="interactive-classes">
    <?php Components::mainTitle([
      "title" => "الأسطوانة التعليمية",
      "desc" => "الدروس التفاعلية تعمل على ان يكون الدرس اقرب للعبة و لها وقع في نفس التلميذ"
    ]);?>
    <div class="container">
      <div class="cards-container">
        <div class="col-right">
          <div class="card">
            <h2 class="card-title">
              الكتاب
            </h2>
            <p class="card-description">
              
            </p>
          </div>
          <div class="card">
            <h2 class="card-title">
              الشرح
            </h2>
          </div>
        </div>
        <div class="col-left">
          <div class="card">
            <h2 class="card-title">
              الالعاب
            </h2>
          </div>
          <div class="card">
            <h2 class="card-title">
              التمارين
            </h2>
          </div>
        </div>
      </div>
    </div>
  </section>

  <section class="examples">
    <?php Components::mainTitle([
      "title" => "الالعاب",
      "desc" => "المواد التي نوفرها"
    ])?>
    <div class="container">
      <div class="class-card">
        <div class="class-card-img">
          <img src="./<?=$image?>classes-06.jpg" alt="game">
        </div>
        <div class="class-card-text">
        </div>
      </div>
      <div class="class-card">
        <div class="class-card-img">
          <img src="./<?=$image?>classes-08.jpg" alt="game">
        </div>
        <div class="class-card-text">
        </div>
      </div>
      <div class="class-card">
        <div class="class-card-img">
          <img src="./<?=$image?>classes-11.jpg" alt="game">
        </div>
        <div class="class-card-text">
        </div>
      </div>
      <div class="class-card">
        <div class="class-card-img">
          <img src="./<?=$image?>classes-12.jpg" alt="game">
        </div>
        <div class="class-card-text">
        </div>
      </div>
      <div class="class-card">
        <div class="class-card-img">
          <img src="./<?=$image?>classes-13.jpg" alt="game">
        </div>
        <div class="class-card-text">
        </div>
      </div>
      <div class="class-card">
        <div class="class-card-img">
          <img src="./<?=$image?>classes-14.jpg" alt="game">
        </div>
        <div class="class-card-text">
        </div>
      </div>
      <div class="class-card">
        <div class="class-card-img">
          <img src="./<?=$image?>classes-15.jpg" alt="game">
        </div>
        <div class="class-card-text">
        </div>
      </div>
      <div class="class-card">
        <div class="class-card-img">
          <img src="./<?=$image?>classes-16.jpg" alt="game">
        </div>
        <div class="class-card-text">
        </div>
      </div>
      <div class="class-card">
        <div class="class-card-img">
          <img src="./<?=$image?>classes-17.jpg" alt="game">
        </div>
        <div class="class-card-text">
        </div>
      </div>
    </div>
  </section>

    <section class="examples">
    <?php Components::mainTitle([
      "title" => "العاب تعليمية",
      "desc" => "العب الان, هل انت مستعد ؟"
    ])?>
    <div class="container">
      <div class="class-card">
        <div class="class-card-img">
          <img src="./<?=$image?>game_01.jpeg" alt="من سيربح المليون">
        </div>
        <div class="class-card-text">
          <span class="game-title">من سيربح المليون</span>
          <span class="game-class"> علوم الثالث المتوسط</span>
          <a class="play-btn" href="game?gameid=1" type="button">
            <i class="fas fa-gamepad"></i>
            العب الأن
          </a>
        </div>
      </div>
      <div class="class-card">
        <div class="class-card-img">
          <img src="./<?=$image?>game_01.jpeg" alt="من سيربح المليون">
        </div>
        <div class="class-card-text">
          <span class="game-title">من سيربح المليون</span>
          <span class="game-class"> علوم الثالث المتوسط</span>
          <a class="play-btn" href="game?gameid=1" type="button">
            <i class="fas fa-gamepad"></i>
            العب الأن
          </a>
        </div>
      </div>
      <div class="class-card">
        <div class="class-card-img">
          <img src="./<?=$image?>game_01.jpeg" alt="من سيربح المليون">
        </div>
        <div class="class-card-text">
          <span class="game-title">من سيربح المليون</span>
          <span class="game-class"> علوم الثالث المتوسط</span>

          <a class="play-btn" href="game?gameid=1" type="button">
            <i class="fas fa-gamepad"></i>
            العب الأن
          </a>
        </div>
      </div>
    </div>
  </section>

  <section class="study">
    <?php Components::mainTitle([
      "title" => "كيفية المذاكرة",
      "desc" => "كيفية تشغيل الدرس التفاعلي الخاص بك"
    ])?>
    <div class="class-video">
      <div class="container">
        <div class="text-class-content">
          <h3>لتحقيق أقصى إستفادة من الدرس التفاعلي الخاص بك إتبع الأتي : </h3>
          <ul>
            <li>قم بمذاكرة المادة جيداً عبر الشرح المكتوب و الصوتي و المرئي الموجود ضمن المادة</li>
            <li>لا تنتقل الى التمارين الا بعد التأكد من انك فهمت الدروس جيداً</li>
            <li>قم بمراجعة المادة كاملة قبل الدخول الى التمارين و المسابقات</li>
            <li>قم بمتابعة الخطوات الموضحة في الفيديو</li>
          </ul>
        </div>
        <video src="<?= $uploadAssets?>arabic.mp4" controls poster="./<?=$image?>math.jpg"></video>
      </div>
    </div>
  </section>
  </section>
  <?php Components::footer();?>
  <!-- <script>
    ScrollReveal({reset: false, distance: '0', duration: 2000, delay: 500,});
    ScrollReveal().reveal('.card-content , .card *' , { delay: 500, interval: 100, origin: 'left'} );
    ScrollReveal().reveal('.class-card' , { delay: 300, interval: 200 } );
  </script> -->
</body>
</html>