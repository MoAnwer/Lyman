<?php 
  include "init.php";
  include $classes . "Components.php";
?>

<?php 
  Components::Header([
    "title" => "مذكرات Qr Code",
    "baseCss" => "base/qr_code",
    "meta" => [
        "desc" => "هي عبارة عن مذكرة ورقية تحتوي على رموز Qrcode التي تحوي داخلها حصة تعليمية , كل ما عليك فعله هو مسح الرمز الموجود داخلها عبر كاميرا هاتفك او اي قارئ Qrcode للدخول الى الحصة , كما توجد تمارين فيها لزيادة الإستفادة من المذكرة .",
        "keywords" => "المذكرات مذكرة Qrcode مذكرة ليمان",
    ]
  ]);
?>

  <!-- landing -->
  <?php Components::Landing(["مذكرات Qr Code", "fas fa-qrcode"]);?>
  <!-- landing -->

  <section>
  <?php Components::mainTitle([
    "title" => "مذكرة Qr code",
    "desc" => "ما هي مذكرة Qr Code ؟"
  ]);?>
    <div class="qr-content">
      <div class="text-description">
        <div class="code2">
          <i class="fas fa-qrcode"></i>
        </div>
          <h2>ما هي مذكرة Qr Code ؟</h2>
          <p>هي عبارة عن مذكرة ورقية تحتوي على رموز Qrcode التي تحوي داخلها حصة تعليمية , كل ما عليك فعله هو مسح
            الرمز الموجود داخلها عبر كاميرا هاتفك او اي قارئ Qrcode للدخول الى الحصة , كما توجد تمارين فيها
            لزيادة الإستفادة من المذكرة . </p>
      </div>
      <img src="<?=$image?>qrcode-phone.jpg" id="img" alt="qrcode-phone">
    </div>
  </section>

  <section>
  <?php Components::mainTitle([
    "title" => "المراحل",
    "desc" => "المراحل التي تشملها المذكرات"
  ]);?>
    <div class="container">
      <div class="mrahel">
        <p>مذكرات <span>Qr code</span> تعتبر جديدة و حديثة على الحقل التعليمي في السودان , كانت البداية في عام
            2021م
          و كانت المرحلة التجريبية تستهدف الصف الثامن و هنالك خطط لتشمل جميع المراحلة و حاليا متوقفة حتى تتم
            دراسة
          الهيكل التعليمي في البلاد .</p>
        </div>
    </div>
  </section>
  <?php Components::footer();?>
</body>
</html>