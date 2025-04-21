<?php
  ob_start("ob_gzhandler");
  include "../init.php";
  $dots = "../";
  include "../" . $funcs . "db.php";

  if ( isset($_GET['stage']) && !empty($_GET['stage'])  ) {
    $image = "../". $image;
    $css = "../". $css;
    $js = "../". $js;
    $tpl = "../". $tpl;
    $uploads = "../". $uploads;
    $uploadsVideos = "../". $uploadsVideos;
    $uploadsImages = "../". $uploadsImages;

    // GET values
    $subjectName = htmlspecialchars($_GET['subject'] ?? 'الرياضيات');
    $unit = htmlspecialchars($_GET['unit']?? 1) ;
    $className = htmlspecialchars($_GET['class'] ?? "الأول");
    $stage = htmlspecialchars($_GET['stage']);
    $icon = htmlspecialchars($_GET['icon'] ?? "atom");

    // validation arrays (check if the subject exist in the subjects array)
    $subjectsNamesArray = [];

    foreach (Subjects::getSubjects() as $value) {
      $subjectsNamesArray[] = $value['SubjectName'];
    }

    in_array($subjectName, $subjectsNamesArray) ? TRUE : Auth::forbidden();


    Components::subjectHeader([
      'title' => "الصف " . $className,
      'icon' => "fas fa-" . $icon,
      'class' => $subjectName
    ]);

    Components::SubjectsBar([
      'title' => "الصف " . $className,
      'class' => $className,
      'stage' => $stage,
    ]);
    // get lesson data from database where the prams equal the array values
    $lessons = Subjects::getLessons([
      'stage' => $stage,
      'class' => $className,
      'subject' => $subjectName,
      'unit' => $unit
    ]);

    $videoDirs = [
      'الإبتدائي' => "base",
      'المتوسط' => "middle",
      'الثانوي' => "secondary"
    ];
    
    ?>
    <main>
    <section id="videos">
      <?php
        // Init the assets
        $videoSrc = '';
        $poster = '';

        // check if there is lessons or no
        if (count($lessons) == 0) {
          echo "<span class='no-lessons'>لاتوجد دروس بعد</span>";
        } else {
          ?>
          <div class="container">
            <div class="video-preview">
              <div class="video-aria">
                <video src='<?= $lessons[0]['VideoLink']?>'  poster="<?=$lessons[0]['VideoPoster']?>" controls mediagroup='mp4' autoplay></video>
              <span class="video-description"><?=$title ?? "الصف " . $className?></span>
            </div>
            <div class="lessons-names-aria">
              <ul>
                <span><?= $subjectName?>
                <i class="<?php echo "fas fa-" . $icon ?>">
                
                </i></span>
              <?php
                foreach ($lessons as $lesson) {
                  if (Session::has('lyman_admin')) {
                    echo "<li data-vs='{$lesson['VideoLink']}'>
                            {$lesson['VideoName']}
                            <a href='http://lyman.com/admin/classes?action=edit_lesson&lesson_id={$lesson['VideoID']}'>edit</a>
                            <a href='http://lyman.com/admin/classes?action=delete_lesson&lesson_id={$lesson['VideoID']}'>delete</a>
                            <a href='http://lyman.com/admin/classes?action=delete_lesson&lesson_id={$lesson['VideoID']}'>delete</a>
                          </li>\n\t\t\t";
                  } else {
                    echo "<li data-vs='{$lesson['VideoLink']}'>{$lesson['VideoName']}
                            <a href='http://lyman.com/view?resource=video&id={$lesson['VideoID']}'>
                              <i class='fas fa-eye'></i>
                            </a>
                          </li>";
                  }
                }
              ?>
            </ul>
        <?php } ?>
        </div>
      </div>
    </div>
  </section>

    <?php
      // get the numbers of units in this subject
      $sql = $db->prepare("SELECT SubjectUnitsNumber FROM subjects WHERE SubjectName = ? AND SubjectStage = ? AND SubjectClass = ?");
      $sql->execute([$subjectName, $stage, $className]);
      $SubjectUnitsNumber = $sql->fetch(PDO::FETCH_ASSOC)['SubjectUnitsNumber'] ?? 0;

      // Make the units bar component
      Components::unitsBar([
        'subject' => $subjectName,
        'subjectUnitsNumber' => $SubjectUnitsNumber,
        'icon' => $icon,
        'class' => $className,
        'stage' => $stage
      ]);?>
      
  </main>
    <i hidden class="colors-icon">
    <a href="#Interface" id="btn" class="scrollToTop"><i class="fas fa-angle-up"></i></a>
    <script src="<?= $js?>colors.js"></script>
    <script src="<?= $js?>toggler.js"></script>
    <script src="<?= $js?>6th.js"></script>
  </body>
  </html>
    <?php
  } else {
    Auth::forbidden();
  }
  ob_end_flush();
?>