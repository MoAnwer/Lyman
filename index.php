<?php
  include "init.php";
  include $funcs . "db.php";

  Components::Header([
    "title" => "ليمان التعليمي",
    "baseCss" => "base/style",
    "meta" => [
      "desc" => "السر وراء النجاح و التفوق هو الإيمان بقدراتك و توفير أميز طرق التعليم نوفر لك أفضل الخيارات التعليمية و التفاعلية و بطريقة مسلية .",
      "keywords" => "ليمان التعليمي ليمان الدروس التفاعلية مذكرة qr code منصه تعليمية",
    ]
  ]);
  ?>
  <!-- Start Landing -->
  <main class="landing" id="Landing">
    <div class="overly">
      <div class="intro">
        <div class="content-info">
          <h2> ليمان التعليمي </h2>
          <p>السر وراء النجاح و التفوق
            هو الإيمان بقدراتك و توفير أميز طرق التعليم<br>
            نوفر لك أفضل الخيارات التعليمية و التفاعلية و بطريقة مسلية .</p>
          <div class="btn-group">
            <a href="http://lyman.com/Content"> مشاهدة الدروس </a>
            <a href="http://lyman.com/Interactive_classes">الدروس التفاعلية </a>
          </div>
        </div>
        <div class="features-container">
          <div class="features-box">
            <i class="fas fa-star"></i>
            <div class="feat-title">أساليب مميزة</div class="feat-title">
            <p> أساليب متميزة في شرح المقرارت و التجديد في الشروح و الحصص </p>
          </div>
          <div class="features-box">
            <i class="fas fa-person-chalkboard"></i>
            <div class="feat-title"> الطرق الحديثة</div class="feat-title">
            <p>التعليم بشكل مختلف و متميز و سلسل و بطريقة في قمة السهولة</p>
          </div>
          <div class="features-box">
            <i class="fas fa-arrow-up-z-a"></i>
            <div class="feat-title">المناهج المؤسسة </div class="feat-title">
            <p>مناهج تستند على طرق مبتكرة تجعل الطالب في حالة من الإستمتاع في المذاكرة</p>
          </div>
          <div class="features-box">
            <i class="fas fa-handshake"></i>
            <div class="feat-title"> أميز المعلمين</div class="feat-title">
            <p>المعلم المتميز في طريقة شرحه هو أول طرق النجاح و هذا ما يميزنا عن غيرنا</p>
          </div>
        </div>
      </div>
    </div>
  </main>
  <!-- End landing -->
  <!-- Start Vision -->
  <section id="vision">
    <?php Components::mainTitle([
      "title" => "رؤيتنا",
      "desc" => "نطمح لبناء أجيال متعلمة تحقق التمييز في كل المجالات"
    ])?>
    <div class="container">
      <div class="vision-item">
        <div class="vision-content">
          <div class="features-vision-item-header">
            <div class="features-vision-item-image">
              <img loading="lazy" src="<?=$image?>feature-tile-icon-01.svg" alt="Feature tile icon 01"></div>
          </div>
          <div class="features-vision-item-content">
            <h3 class="vision-title">التفكير المنطقي</h3>
            <p class="m-0 text-sm">تنمية التفكير المنطقي لدى الطالب من أهم الأشياء حيث يفيده في حل المسائل المختلفة و
              يعمل على تطوير الطالب و طريقة تعامله مع المشاكل .</p>
          </div>
        </div>
      </div>
      <div class="vision-item">
        <div class="vision-content">
          <div class="features-vision-item-header">
            <div class="features-vision-item-image"><img loading="lazy" src="<?=$image?>feature-tile-icon-02.svg"
                alt="Feature tile icon 02"></div>
          </div>
          <div class="features-vision-item-content">
            <h3 class="vision-title">جيل صاحب رؤية</h3>
            <p class="m-0 text-sm">صناعة طالب يعرف مايريد و كيف يمكن أن يحقق ما يريد , يعرف ما يميل إليه من دون الباقي و
              يستطيع أن ينجز فيه الكثير و يرى نفسه متمييز فيه .</p>
          </div>
        </div>
      </div>
      <div class="vision-item">
        <div class="vision-content">
          <div class="features-vision-item-header">
            <div class="features-vision-item-image mb-16"><img loading="lazy" src="<?=$image?>feature-tile-icon-03.svg"
                alt="Feature tile icon 03"></div>
          </div>
          <div class="features-vision-item-content">
            <h3 class="vision-title">التمييز الأكاديمي</h3>
            <p class="m-0 text-sm"> التمييز الأكاديمي هو أهم شئ في العملية التربوية و الذي يؤكد ما إذا نجحت ام لا , لذلك
              تمييز ليمان عن غيره في مجموعة الشروح و البرامج التعليمية المميزة .</p>
          </div>
        </div>
      </div>
      <div class="vision-item">
        <div class="vision-content">
          <div class="features-vision-item-header">
            <div class="features-vision-item-image mb-16"><img loading="lazy" src="<?=$image?>feature-tile-icon-04.svg"
                alt="Feature tile icon 04"></div>
          </div>
          <div class="features-vision-item-content">
            <h3 class="vision-title">جيل متعلم</h3>
            <p class="m-0 text-sm">إن الطالب المتعلم يعرف جيداً أن التعليم لرفعة نفسه في المقام الاول لذلك حرصنا في
              ليمان التعليمي على تقديم أفضل تعليم للطلاب .</p>
          </div>
        </div>
      </div>
      <div class="vision-item reveal-from-bottom">
        <div class="vision-content">
          <div class="features-vision-item-header">
            <div class="features-vision-item-image"><img loading="lazy" src="<?=$image?>feature-tile-icon-05.svg"
                alt="Feature tile icon 05"></div>
          </div>
          <div class="features-vision-item-content">
            <h3 class="vision-title">جيل واعي</h3>
            <p class="m-0 text-sm">تكوين جيل واعي مواكب للتطور و المعارف و لا يكتفي بمعلومة المدرس بل يحب أن يعرف أكثر و
              يتعلم أكثر و يزيد من معلوماته بشكل أكثر فاعلية .</p>
          </div>
        </div>
      </div>
      <div class="vision-item reveal-from-bottom">
        <div class="vision-content">
          <div class="features-vision-item-header">
            <div class="features-vision-item-image"><img loading="lazy" src="<?=$image?>feature-tile-icon-06.svg"
                alt="Feature tile icon 06"></div>
          </div>
          <div class="features-vision-item-content">
            <h3 class="vision-title">حب للدراسة</h3>
            <p class="m-0 text-sm">تنمية حب الدراسة و العمل بجد لإحراز أعلى الدرجات و حب المواد الدراسية و المدرسة ,
              يجعل في نفس الطالب العزيمة و ينمي روح التنافس بين الطلاب .</p>
          </div>
        </div>
      </div>
    </div>
    </div>
  </section>
  <!-- End Vision -->
  <!-- start services -->
  <section id="services">
    <?php Components::mainTitle([
      "title" => "البرامج التعليمية",
      "desc" => "نقدم افضل الخدمات التعليمية المتاحة و بجودة منافسة"
    ])?>
    <div class="cards-container container">
      <div class="services-card">
        <div class="card-img">
          <img src="./<?=$image?>card.png" alt="card" loading="lazy">
        </div>
        <div class="description">
          <h5>مذكرات Qr Code </h5>
          <p>ذاكر دروسك عبر مذكرة qr code عبر شرح مرئي و تمارين لتركيز الفهم</p>
        </div>
      </div>
      <div class="services-card">
        <div class="card-img">
          <img src="./<?=$image?>projector.png" alt="projector" loading="lazy">
        </div>
        <div class="description">
          <h5> الدروس التفاعلية</h5>
          <p>متعة , سهولة , تمييز , و تفوق هذا ما يميز ليمان التعليمي</p>
        </div>
      </div>
      <div class="services-card">
        <div class="card-img">
          <img src="./<?=$image?>monitor.png" alt="monitor" loading="lazy">
        </div>
        <div class="description">
          <h5>المحتوى المرئي</h5>
          <p> الحصص التعليمية المميزة و البسيطة في الشرح الوافي للمقرر</p>
        </div>
      </div>
    </div>
  </section>
  <!-- end services -->
  <!-- start articles -->
  <section class="articles" id="articles">
    <?php Components::mainTitle([
      "title" => "المقالات التعليمية",
      "desc" => "اخر المقالات المضافة "
    ])?>
    <div class="container">
      <?php
        $articles = Article::getLatest();
        foreach ($articles as $key => $article) {
          Components::ArticleCard([
            'id'    => $article['ArtID'],
            'img'   => "http://lyman.com/" . $uploadsImages . $article['ArtImg'],
            'title' => $article['ArtTitle'],
          ]);
        }
      ?>
    </div>
    <a href="http://lyman.com/articles" class="btn"> المزيد من المقالات </a>
  </section>
  <!-- end articles -->

  <!-- start interactive-classes -->
  <section class="interactive-classes">
    <?php Components::mainTitle([
      "title" => "الدروس التفاعلية",
      "desc" => "الدروس التفاعلية تعمل على ان يكون الدرس اقرب للعبة و لها وقع في نفس التلميذ"
    ])?>
    <div class="container">
      <div class="cards-container">
        <div class="col-right">
          <div class="card">
            <h2 class="card-title">
              لعبة من سيربح المليون
            </h2>
            <p class="card-description">
              لا يمكن ان تكتمل المتعة من دون لعبة من سيربح المليون  اللعبة الأشهر في اللعاب سلسلة ليمان التعليمية ,
              اللعبة تشبه البرنامج الشهير من سيربح المليون .
              تقود اللعبة الطالب عبر مجموعة من الأسئلة المنوعة من المادة و كل سؤال له نقاط معينة وصولاً لسؤال المليون
            </p>
          </div>
          <div class="card">
            <h2 class="card-title">
              لعبة الأدغال
            </h2>
            <p class="card-description">
              يجب عليك الإجابة على الأسئلة للوصول الى المنتجع السياحي الفاخر , و تجنب الإجابة بشكل خاطئ و إلا مررت بالأدغال المتوحشة التي يقطنها الأسود و النمور و البحيرات المخيفة , رحلة سعيدة الى المنتجع ايها المغامر الصغير .
            </p>
          </div>
          <div class="card">
            <h2 class="card-title">
              لعبة المزاوجة
            </h2>
            <p class="card-description">
              مجموعة من الأسئلة على شكل كرات ملونة حيث يوجد كرة تحتوي على سؤال او مفهوم و يجب عليك أن تقوم بتوصيل الإجابات الصحيحة مع  ما يناسبها من الكرات المعطاه اماماك , لا تظنها سهلة فهنالك الكثير من التحديات الصعبة و  الأسئلة الشيقة فستعد .
            </p>
          </div>
        </div>
        <div class="col-left">
          <div class="card">
            <h2 class="card-title">
              لعبة كرة القدم
            </h2>
            <p class="card-description">
              الساحرة المستديرة , جهز نفسك للمنافسة على الكأس الذهبية و أختر فريقك المفضل و أستعد لخوض مباريات الكأس من دروي ال32 حتى مباراة الكأس , أجب بإجابات صحيحة حتى لا تخرج من الدوري , هل انت مستعد ؟ إذن فالكرة في ملعبك و الكأس بإنتظارك يا بطل .
            </p>
          </div>
          <div class="card">
            <h2 class="card-title">
              لعبة المصارعة
            </h2>
            <p class="card-description">
              جهز نفسك لتلعب مع جون سينا بطل العالم في المصارعة 16 مرة , أجب على الأسئلة حتى تحافظ على اللقب لأطول فترة ممكنة و تجنب الخسارة فلا مكان للخاسرين في عالم المصارعة , جهز نفسك فالكل عيناه على اللقب .
            </p>
          </div>
          <div class="card">
            <h2 class="card-title">
              لعبة السلم و الثعبان
            </h2>
            <p class="card-description">
              واحدة من اقدم و أشهر الألعاب الكلاسيكية , عليك أن تتجنب الثعابين المفترسة و عدم الإجابة بإجابة خاطئه و الإجابة على الأسئلة بشكل صحيح حتى تفوز , عليك أن تقوم بالصعود على السلالم حتى تفوز أسرع و تجنب لدغات الثعابين .
            </p>
          </div>
        </div>
      </div>
    </div>
  </section>
  <!-- end interactive-classes -->
  <!-- start comments -->
  <section class="comments" id="comments">
    <?php Components::mainTitle([
      "title" => "قالوا عنا",
      "desc" => "ماذا قالوا عنا ؟"
    ])?>
    <div class="about-us">
      <div class="container">
        <?php
         $comments = getComments();
          foreach ($comments as $comment) : ?>
            <div class="about-us-card">
              <i class="fas fa-quote-left"></i>
              <div class="about-us-img">
                <img src="./<?=$image?>man1.png" alt="man" loading="lazy">
                <div class="name">
                  <p><?=$comment['UserName']?></p>
                  <p><?=$comment['UserJop']?></p>
                  <?php
                    for ($i = 1; $i <= $comment['CommentStars']; $i++) { 
                      echo "<i class='fas fa-star icon'></i>";
                    }
                  ?>
                </div>
              </div>
              <div class="about-us-text-content">
                <p><?=$comment['Comment']?></p>
              </div>
            </div>
          <?php endforeach; ?>
      </div>
    </div>
  </section>
  <!-- end comments -->
  <!-- qrcode ads -->
  <article>
    <div class="qr-box">
      <div class="overly">
        <div class="text">
          <h2>ليمان التعليمي</h2>
          <p> Qr Code ذاكر جميع دروسك عبر المذكرة المميزة </p>
          <p>!! سارع بحجز نسختك الأن</p>
          <a href="http://lyman.com/QR_books" class="btn">إتصل الأن</a>
        </div>
      </div>
    </div>
  </article>
  <!-- qrcode ads -->
  <!-- start educational issues -->
  <section>
    <?php Components::mainTitle([
      "title" => "قضايا تربوية",
      "desc" => "أهم القضايا و التحديات التي تواجه العملية التعليمية"
    ])?>
    <div class="issues-container">
      <div class="container">
        <div class="issue-card">
          <i class="fas fa-user-graduate icon"></i>
          <h2>التعليم للجميع</h2>
          <p>التعليم للجميع يمثل الهدف الرابع من أهداف التنمية المستدامة و قضية مهمة جداً , فما هي العوائق و الحلول .
          </p>
        </div>
        <div class="issue-card">
          <i class="fa fa-venus icon"></i>
          <h2>تعليم المراة</h2>
          <p>قضية ذات أهمية بالغة , نتعرف على أهم المراحل المستهدفة و الحلول و الخطط و أهم مايخص هذة المسألة .</p>
        </div>
        <div class="issue-card">
          <i class="fas fa-school-circle-check icon"></i>
          <h2>التعليم في القرى و الأرياف</h2>
          <p>مما لا شك فيه أن القرى و الأرياف لا تتمتع بنفس الحظ الوافر من التعليم الذي تتمتع به المدن , تعرف أكثر على
            القضية</p>
        </div>
      </div>
    </div>
  </section>
  <!-- end educational issues -->
  <?php 
    Components::ColorsBox();
    Components::Footer();
  ?>
  <script>
    ScrollReveal({reset: false, distance: '30px', duration: 2000, delay: 500,});
    ScrollReveal().reveal('.services-card .description', { delay: 300, interval: 200 , origin: 'rigth'});
    ScrollReveal().reveal('.card-content , .card *' , { delay: 500, interval: 100, origin: 'left'} );
    ScrollReveal().reveal('.text *, .about-us-text-content p, .features-vision-item-content *' , { delay: 300, interval: 200 } );
  </script>
</body>
</html>