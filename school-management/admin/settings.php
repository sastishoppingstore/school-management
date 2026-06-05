<?php
$page_title = 'Website Settings';
$active_menu = 'settings';
require_once __DIR__ . '/includes/header.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Password change
    if (!empty($_POST['new_password'])) {
        $current = $_POST['current_password'] ?? '';
        $new = $_POST['new_password'];
        $confirm = $_POST['confirm_password'] ?? '';
        $stmt = $pdo->prepare("SELECT password FROM admins WHERE id = ?");
        $stmt->execute([$_SESSION['admin_id']]);
        $admin = $stmt->fetch();
        if (!password_verify($current, $admin['password'])) {
            setFlash('error', 'Current password is incorrect.');
        } elseif ($new !== $confirm) {
            setFlash('error', 'New passwords do not match.');
        } else {
            $pdo->prepare("UPDATE admins SET password = ? WHERE id = ?")->execute([password_hash($new, PASSWORD_BCRYPT), $_SESSION['admin_id']]);
            setFlash('success', 'Password changed successfully.');
        }
        redirect(ADMIN_URL . 'settings.php');
    }
    $keys = ['school_name','school_tagline','school_address','school_phone','school_email',
             'school_website','school_facebook','school_whatsapp','home_banner_title',
             'home_banner_subtitle','home_about_text','footer_text'];
    $stmt = $pdo->prepare("INSERT INTO settings (setting_key,setting_value) VALUES (?,?) ON DUPLICATE KEY UPDATE setting_value=?");
    foreach ($keys as $k) { $v = sanitize($_POST[$k] ?? ''); $stmt->execute([$k,$v,$v]); }
    setFlash('success', 'Settings saved.');
    redirect(ADMIN_URL . 'settings.php');
}

$rows = $pdo->query("SELECT setting_key,setting_value FROM settings")->fetchAll();
$s = array_column($rows, 'setting_value', 'setting_key');
function settingValue($settings, $key, $default = '') {
    if (isset($settings[$key]) && $settings[$key] !== '') {
        return htmlspecialchars($settings[$key]);
    }
    if (isset(DEFAULT_SETTINGS[$key])) {
        return htmlspecialchars(DEFAULT_SETTINGS[$key]);
    }
    return htmlspecialchars($default);
}
?>
<div class="row justify-content-center">
  <div class="col-lg-10">
    <div class="table-card">
      <div class="card-header"><h5 class="mb-0"><i class="bi bi-gear"></i> Website Settings</h5></div>
      <div class="card-body p-4">
        <form method="POST">
          <h6 class="text-primary mb-3">School Information</h6>
          <div class="row">
            <div class="col-md-6 mb-3">
              <label class="form-label">School Name</label>
              <input type="text" name="school_name" class="form-control" value="<?php echo settingValue($s, 'school_name'); ?>">
            </div>
            <div class="col-md-6 mb-3">
              <label class="form-label">Tagline</label>
              <input type="text" name="school_tagline" class="form-control" value="<?php echo settingValue($s, 'school_tagline'); ?>">
            </div>
          </div>
          <div class="mb-3">
            <label class="form-label">Address</label>
            <textarea name="school_address" class="form-control" rows="2"><?php echo settingValue($s, 'school_address'); ?></textarea>
          </div>
          <div class="row">
            <div class="col-md-4 mb-3">
              <label class="form-label">Phone / Mobile</label>
              <input type="text" name="school_phone" class="form-control" value="<?php echo settingValue($s, 'school_phone'); ?>">
            </div>
            <div class="col-md-4 mb-3">
              <label class="form-label">Email</label>
              <input type="email" name="school_email" class="form-control" value="<?php echo settingValue($s, 'school_email'); ?>">
            </div>
            <div class="col-md-4 mb-3">
              <label class="form-label">Website</label>
              <input type="text" name="school_website" class="form-control" value="<?php echo settingValue($s, 'school_website'); ?>">
            </div>
          </div>
          <div class="row">
            <div class="col-md-6 mb-3">
              <label class="form-label">Facebook URL</label>
              <input type="text" name="school_facebook" class="form-control" value="<?php echo settingValue($s, 'school_facebook'); ?>" placeholder="https://facebook.com/yourpage">
            </div>
            <div class="col-md-6 mb-3">
              <label class="form-label">WhatsApp Number (with country code)</label>
              <input type="text" name="school_whatsapp" class="form-control" value="<?php echo settingValue($s, 'school_whatsapp'); ?>" placeholder="923001234567">
            </div>
          </div>

          <hr class="my-4">
          <h6 class="text-primary mb-3">Homepage Content</h6>
          <div class="row">
            <div class="col-md-6 mb-3">
              <label class="form-label">Banner Title</label>
              <input type="text" name="home_banner_title" class="form-control" value="<?php echo settingValue($s, 'home_banner_title'); ?>">
            </div>
            <div class="col-md-6 mb-3">
              <label class="form-label">Banner Subtitle</label>
              <input type="text" name="home_banner_subtitle" class="form-control" value="<?php echo settingValue($s, 'home_banner_subtitle'); ?>">
            </div>
          </div>
          <div class="mb-3">
            <label class="form-label">About Text</label>
            <textarea name="home_about_text" class="form-control" rows="3"><?php echo settingValue($s, 'home_about_text'); ?></textarea>
          </div>

          <hr class="my-4">
          <h6 class="text-primary mb-3">Footer</h6>
          <div class="mb-3">
            <label class="form-label">Footer Text</label>
            <input type="text" name="footer_text" class="form-control" value="<?php echo settingValue($s, 'footer_text'); ?>">
          </div>

          <button type="submit" class="btn btn-primary"><i class="bi bi-save"></i> Save Settings</button>
        </form>

        <hr class="my-4">
        <h6 class="text-primary mb-3"><i class="bi bi-lock"></i> Change Password</h6>
        <form method="POST">
          <input type="hidden" name="new_password" value="">
          <div class="row">
            <div class="col-md-4 mb-3">
              <label class="form-label">Current Password</label>
              <input type="password" name="current_password" class="form-control" required>
            </div>
            <div class="col-md-4 mb-3">
              <label class="form-label">New Password</label>
              <input type="password" name="new_password" class="form-control" required>
            </div>
            <div class="col-md-4 mb-3">
              <label class="form-label">Confirm New Password</label>
              <input type="password" name="confirm_password" class="form-control" required>
            </div>
          </div>
          <button type="submit" class="btn btn-warning"><i class="bi bi-key"></i> Change Password</button>
        </form>
      </div>
    </div>
  </div>
</div>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
