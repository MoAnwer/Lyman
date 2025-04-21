<?php
  include "init.php";
  include $funcs . "db.php";

  ! Session::has('lyman_username') ? Route::redirectTo("login") : false; 
    Session::has("lyman_admin") ? Route::redirectTo("admin/dashboard") : false;

  $username = Session::get('lyman_username');

  Components::Header([
    "title" => $username,
    "baseCss" => "base/profile"
  ]);

  $sql = $db->prepare('SELECT c.comment, u.UserName From comments c INNER JOIN users u ON u.UserID = c.UserID  WHERE u.UserName = ?');
  $sql->execute([$username]);
  $result = $sql->fetch(PDO::FETCH_ASSOC);
?>
  <div class="profile-container">
    <div class="profile">
    <div class="pro-img">
        <i class="fa fa-user-circle"></i>
      </div>
      <div class="pro-text">
        <h3 class="username"><?=$username?></h3>
        <a href="<?=$funcs?>logout" class="logout"><i class="fas fa-arrow-right-from-bracket"></i></a>
      </div>
      <?php if (!$result) :?>
      <div class="container">
        <div class="add-box">
          <div class="add-comment">
          <form action="<?=$funcs?>addComment" method="post">
              <p class="form-title">إضافة تعليق : </p>
              <input type="text" name="job" placeholder="المهنة" />
              <label for="stars">النجوم</label>
              <select name="stars" id="stars">
                <option value="1">1</option>
                <option value="2">2</option>
                <option value="3">3</option>
                <option value="4">4</option>
                <option value="5">5</option>
              </select>
              <textarea name="comment" cols="30" rows="10" placeholder="التعليق..."></textarea>
              <input type="submit" value="إضافة" name="addComment">
            </form>
          </div>
        </div>
      </div>
      <?php endif; ?>
    </div>
  </div>  
  </div>
  <input type="hidden" name="main-color-effect" class="colors-icon">
  <script src="<?=$js?>colors.js"></script>
  <script src="<?=$js?>toggler.js"></script>
</body>
</html>