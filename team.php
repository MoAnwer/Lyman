<?php 
  include "init.php";
  include $funcs . "db.php";


  Components::Header([
    "title" => "فريقنا",
    "baseCss" => "base/team",
    "meta" => [
      "desc" => "دكتور أنور ليمان و سلسلة ليمان التعليمية",
      "keywords" => "أنور ليمان سلسلة ليمان التعليمية",
    ]
  ]);
  
  Components::Landing(["فريقنا", "fas fa-people-roof"]);
  
  ?>

  <!-- Stats Counter-->
  <section class="stats-counter">
    <div class="container">
        <div class="stats-item">
            <span><?= date('Y') - '2008'?></span>
            <p>عام من الخبرة</p>
        </div>
        <div class="stats-item">
            <span><?= countItems('*', 'videos')?></span>
            <p>درس تفاعلي</p>
        </div>
        <div class="stats-item">
            <span>20</span>
            <p>عمل تعليمي</p>
        </div>
        <div class="stats-item">
            <span><?= countItems('*', "users");?></span>
            <p>مستخدم </p>
        </div>
    </div>
  </section>
  <!-- Stats Counter-->
  <section id="founder">
      <?php Components::mainTitle([
        "title" => "المؤسس",
        "desc" => "المؤسس الدكتور أنور ليمان"
      ])?>
      <div class="founder">
          <div class="container">
              <div class="founder-text">
                  <h2 class="founder-title"> <i class="fas fa-lightbulb"></i> | الدكتور أنور ليمان</h2>
                  <p class="founder-description"> الدكتور أنور ليمان , مدرس لمادة الرياضيات في الأصل و المؤسس لمجموعة
                      <span> ليمان التعليمية</span>
                      الحافلة بالإنجازات لسنوات عديدة , قدم الدكتور أنور ليمان الكثير في الساحة التربوية لأكثر من
                      ثلاثة
                      عقود سخرها في خدمة التعليم في البلاد , كما انه توجه للتعليم الإلكتروني حيث رأى مدى جدواه في
                      المجال
                      التعليمي حيث أطلق في العام 2010م <span>سلسلة ليمان التعليمية </span> التي كانت نقلة نوعية في طرق
                      التعلم الذاتي في ذلك الوقت , و تتوالى الإصدارات في تجديد المحتوى و تشمل المراحل التعليمية
                      المختلفة ,
                      كما تم في العام 2022م إطلاق مذكرة <span> Qr Code </span> التي غيرت مفهوم المذكرات الورقية
                      العادية .
                      كانت رسالة الدكتوراة لدكتور أنور ليمان في الهدف الرابع من أهداف التنمية المستدامة و هو
                      <span>"التعليم
                          للجميع"</span> , حيث كانت الرسالة الأولى من نوعها في الحقل التعليمي بالبلاد , كما انه لديه
                      مؤلفات
                      تربوية يمكنكم الإطلاع عليها <a href="http://lyman.com/books#d.anwerbooks">من
                          هنا</a>
                  </p>
              </div>
              <div class="founder-img">
                  <img src="<?= $image?>founder-3.jpg" alt="انور ليمان">
              </div>
          </div>
      </div>
  </section>

  <section>
    <?php Components::mainTitle([
      "title" => "المطور التقني",
      "desc" => "محمد أنور ليمان"
    ])?>
      <div class="founder">
        <div class="container">
          <div class="founder-text">
            <h2 class="founder-title"><i class="fas fa-code"></i> | محمد أنور ليمان</h2>
            <p class="founder-description">
                محمد أنور ليمان طالب علوم حاسوب و مبرمج و مطور ويب و بالتحديد <span>Web Developer</span>
                يبلغ
                من عمره 
                <span class="age">
                  <?= (int)(date("Y-m-d")) - (int)(date("2006-03-01"))?>
                </span> عاماً , المطور الرسمي لمنصة ليمان التعليمي , متمكن من كل من الـ :
                <span>Front-end &
                    Back-end </span> لديه خبرة في المجال كما لديه العديد من المشاريع و المواقع المختلفة يمكنكم
                التعرف عليها من خلال الموقع الشخصي الخاص به . 
            </p>
          </div>
          <div class="founder-img">
            <img src="<?= $image?>malogo.png" alt="image">
          </div>
        </div>
      </div>
  </section>
  <?php Components::footer();?>
</body>
</html>