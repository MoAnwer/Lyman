<?php 
  include "init.php";
  include $funcs . "db.php";
  Components::Header([
    "title" => "المحتوى",
    "baseCss" => "base/content",
    "meta" => [
      "desc" => "الحصص التعليمية ليمان التعليمي المراحل التعليمية",
      "keywords" => "المرحلة الإبتدائية الصف السادس المتوسطة المراحلة الثانوية",
    ]
  ]);
?>

  <?php Components::Landing(["المحتوى", "fas fa-indent"]);?>

  <section class="stages">
    <div class="choosing-box">
      <div class="stage-title">
        <h2>المرحلة الإبتدائية</h2>
      </div>
      <div class="container">
        <a href="class/lessons?subject=الرياضيات&class=الأول&stage=الإبتدائي&unit=1" class="class">
          <p class="class-name">
            <i class="fas fa-atom"></i>
            الصف الأول</p>
            <div class="lessons-count">
              <span class="lesson-title">الدروس</span>
              <span class="count">
                <?=Subjects::LessonsCount([
                  'stage' => "الإبتدائي",
                  'class' => "الأول"
                ]);?>
              </span>
            </div>
        </a>
        <a href="class/lessons?subject=الرياضيات&class=الثاني&stage=الإبتدائي&unit=1" class="class">
          <p class="class-name">
            <i class="fas fa-atom"></i>
            الصف الثاني</p>
            <div class="lessons-count">
              <span class="lesson-title">الدروس</span>
              <span class="count">
                <?=Subjects::LessonsCount([
                  'stage' => "الإبتدائي",
                  'class' => "الثاني"
                ]);?>
              </span>
            </div>
        </a>
        <a href="class/lessons?subject=الرياضيات&class=الثالث&stage=الإبتدائي&unit=1" class="class">
          <p class="class-name">
            <i class="fas fa-atom"></i>
            الصف الثالث</p>
            <div class="lessons-count">
              <span class="lesson-title">الدروس</span>
              <span class="count">
                <?=Subjects::LessonsCount([
                  'stage' => "الإبتدائي",
                  'class' => "الثالث"
                ]);?>
              </span>
            </div>
        </a>
        <a href="class/lessons?subject=الرياضيات&class=الرابع&stage=الإبتدائي&unit=1" class="class">
          <p class="class-name">
            <i class="fas fa-atom"></i>
            الصف الرابع</p>
            <div class="lessons-count">
              <span class="lesson-title">الدروس</span>
              <span class="count">
                <?=Subjects::LessonsCount([
                  'stage' => "الإبتدائي",
                  'class' => "الرابع"
                ]);?>
              </span>
            </div>
        </a>
        <a href="class/lessons?subject=الرياضيات&class=الخامس&stage=الإبتدائي&unit=1" class="class">
          <p class="class-name">
            <i class="fas fa-atom"></i>
            الصف الخامس</p>
            <div class="lessons-count">
              <span class="lesson-title">الدروس</span>
              <span class="count">
                <?=Subjects::LessonsCount([
                  'stage' => "الإبتدائي",
                  'class' => "الخامس"
                ]);?>
              </span>
            </div>
        </a>
        <a href="class/lessons?subject=الرياضيات&class=السادس&stage=الإبتدائي&unit=1" class="class">
          <p class="class-name">
            <i class="fas fa-atom"></i>
            الصف السادس</p>
            <div class="lessons-count">
              <span class="lesson-title">الدروس</span>
              <span class="count">
                <?=Subjects::LessonsCount([
                  'stage' => "الإبتدائي",
                  'class' => "السادس"
                ]);?>
              </span>
            </div>
        </a>
      </div>
    </div>
    <div class="choosing-box">
      <div class="stage-title">
        <h2>المرحلة المتوسطة</h2>
      </div>
      <div class="container">
        <a class="class" href="class/lessons?subject=الرياضيات&class=الأول&stage=المتوسط&unit=1">
          <p class="class-name">
            <i class="fas fa-atom"></i>
            الصف الأول</p>
          <div class="lessons-count">
            <span class="lesson-title">الدروس</span>
            <span class="count">
              <?=Subjects::LessonsCount([
                  'stage' => "المتوسط",
                  'class' => "الأول"
                ]);?>
            </span>
          </div>
        </a>
       <a class="class" href="class/lessons?subject=الرياضيات&class=الثاني&stage=المتوسط&unit=1">
          <p class="class-name">
            <i class="fas fa-atom"></i>
            الصف الثاني</p>
            <div class="lessons-count">
              <span class="lesson-title">الدروس</span>
              <span class="count">
                <?=Subjects::LessonsCount([
                  'stage' => "المتوسط",
                  'class' => "الثاني"
                ]);?>
              </span>
            </div>
        </a>
        <a class="class" href="class/lessons?subject=الرياضيات&class=الثالث&stage=المتوسط&unit=1">
          <p class="class-name">
            <i class="fas fa-atom"></i>
            الصف الثالث</p>
            <div class="lessons-count">
              <span class="lesson-title">الدروس</span>
              <span class="count">
                <?=Subjects::LessonsCount([
                  'stage' => "المتوسط",
                  'class' => "الثالث"
                ]);?>
              </span>
            </div>
        </a>
      </div>
    </div>
    <div class="choosing-box">
      <div class="stage-title">
        <h2>المرحلة الثانوية</h2>
      </div>
      <div class="container">
        <a class="class" href="class/lessons?subject=الرياضيات&class=الأول&stage=الثانوي&unit=1">
          <p class="class-name">
            <i class="fas fa-atom"></i>
            الصف الأول</p>
            <div class="lessons-count">
              <span class="lesson-title">الدروس</span>
              <span class="count">
                <?=Subjects::LessonsCount([
                  'stage' => "الثانوي",
                  'class' => "الأول"
                ]);?>
              </span>
            </div>
        </a>
        <a class="class" href="class/lessons?subject=الرياضيات&class=الثاني&stage=الثانوي&unit=1">
          <p class="class-name">
            <i class="fas fa-atom"></i>
            الصف الثاني</p>
            <div class="lessons-count">
              <span class="lesson-title">الدروس</span>
              <span class="count">
                <?=Subjects::LessonsCount([
                  'stage' => "الثانوي",
                  'class' => "الثاني"
                ]);?>
              </span>
            </div>
          </a>
        <a class="class" href="class/lessons?subject=الرياضيات&class=الثالث&stage=الثانوي&unit=1">
          <p class="class-name">
            <i class="fas fa-atom"></i>
            الصف الثالث</p>
            <div class="lessons-count">
              <span class="lesson-title">الدروس</span>
              <span class="count">
                <?=Subjects::LessonsCount([
                  'stage' => "الثانوي",
                  'class' => "الثالث"
                ]);?>
              </span>
            </div>
        </a>
      </div>
    </div>
  </section>
  <?php Components::footer();?>
</body>
</html>