<?php
$page_title = 'Results';
$active_page = 'results';
require_once 'includes/header.php';

$filter_exam    = sanitize($_GET['exam'] ?? '');
$filter_session = sanitize($_GET['session'] ?? '');
$filter_class   = sanitize($_GET['class'] ?? '');

$exams = $sessions = $classes = [];
try {
    $exams    = $pdo->query("SELECT DISTINCT exam_name FROM results WHERE status=1 ORDER BY exam_name")->fetchAll(PDO::FETCH_COLUMN);
    $sessions = $pdo->query("SELECT DISTINCT session FROM results WHERE status=1 ORDER BY session DESC")->fetchAll(PDO::FETCH_COLUMN);
    $classes  = $pdo->query("SELECT DISTINCT class_name FROM results WHERE status=1 AND class_name!='' ORDER BY class_name")->fetchAll(PDO::FETCH_COLUMN);
} catch(Exception $e){}

// Default to latest exam
if (empty($filter_exam) && !empty($exams)) {
    try {
        $le = $pdo->query("SELECT exam_name,session FROM results WHERE status=1 ORDER BY created_at DESC LIMIT 1")->fetch();
        if ($le) { $filter_exam = $le['exam_name']; $filter_session = $filter_session ?: $le['session']; }
    } catch(Exception $e){}
}

$results = [];
try {
    $sql = "SELECT * FROM results WHERE status=1";
    $params = [];
    if ($filter_exam)    { $sql .= " AND exam_name=?";   $params[] = $filter_exam; }
    if ($filter_session) { $sql .= " AND session=?";     $params[] = $filter_session; }
    if ($filter_class)   { $sql .= " AND class_name=?";  $params[] = $filter_class; }
    $sql .= " ORDER BY position, percentage DESC";
    $st = $pdo->prepare($sql); $st->execute($params); $results = $st->fetchAll();
} catch(Exception $e){}

$podium = [1=>null,2=>null,3=>null];
foreach ($results as $r) {
    if ($r['position'] >= 1 && $r['position'] <= 3 && !$podium[$r['position']]) $podium[$r['position']] = $r;
}
$rest = array_filter($results, function ($r) {
    return !$r['position'] || $r['position'] > 3;
});
?>

<section class="page-header">
  <div class="container"><h1 class="fw-bold">Exam Results</h1></div>
</section>

<section class="py-5">
<div class="container">

  <!-- Filters -->
  <form method="GET" class="row g-3 mb-5 justify-content-center">
    <div class="col-md-3">
      <select name="exam" class="form-select" onchange="this.form.submit()">
        <option value="">-- Select Exam --</option>
        <?php foreach($exams as $e):?><option value="<?php echo htmlspecialchars($e);?>" <?php echo $filter_exam===$e?'selected':'';?>><?php echo htmlspecialchars($e);?></option><?php endforeach;?>
      </select>
    </div>
    <div class="col-md-2">
      <select name="session" class="form-select" onchange="this.form.submit()">
        <option value="">All Sessions</option>
        <?php foreach($sessions as $s):?><option value="<?php echo htmlspecialchars($s);?>" <?php echo $filter_session===$s?'selected':'';?>><?php echo htmlspecialchars($s);?></option><?php endforeach;?>
      </select>
    </div>
    <div class="col-md-2">
      <select name="class" class="form-select" onchange="this.form.submit()">
        <option value="">All Classes</option>
        <?php foreach($classes as $c):?><option value="<?php echo htmlspecialchars($c);?>" <?php echo $filter_class===$c?'selected':'';?>>Class <?php echo htmlspecialchars($c);?></option><?php endforeach;?>
      </select>
    </div>
  </form>

  <?php if (!empty($results)): ?>

  <!-- Podium -->
  <?php if (array_filter($podium)): ?>
  <div class="text-center mb-4"><h3>🏆 Top Positions</h3></div>
  <div class="row g-4 justify-content-center mb-5">
    <?php
    $ps=[1=>['linear-gradient(135deg,#f59e0b,#d97706)','🥇','1st Position'],2=>['linear-gradient(135deg,#94a3b8,#64748b)','🥈','2nd Position'],3=>['linear-gradient(135deg,#cd7c2f,#a0522d)','🥉','3rd Position']];
    foreach([2,1,3] as $pos): if(!$podium[$pos])continue; $r=$podium[$pos]; [$bg,$icon,$lbl]=$ps[$pos];?>
    <div class="col-md-4 col-lg-3">
      <div style="background:<?php echo $bg;?>;border-radius:20px;padding:35px 20px;text-align:center;color:#fff;box-shadow:0 15px 40px rgba(0,0,0,.2);transition:.4s;" onmouseover="this.style.transform='translateY(-10px)'" onmouseout="this.style.transform=''">
        <div style="font-size:3.5rem;"><?php echo $icon;?></div>
        <div style="font-size:.8rem;text-transform:uppercase;letter-spacing:1px;opacity:.85;margin:8px 0;"><?php echo $lbl;?></div>
        <h4 style="font-weight:700;margin-bottom:10px;"><?php echo htmlspecialchars($r['student_name']);?></h4>
        <div style="font-size:1.8rem;font-weight:800;"><?php echo $r['percentage'];?>%</div>
        <?php if($r['grade']):?><span class="badge bg-white text-dark mt-1"><?php echo $r['grade'];?></span><?php endif;?>
        <?php if($r['roll_number']):?><div class="mt-2"><small>Roll No: <?php echo htmlspecialchars($r['roll_number']);?></small></div><?php endif;?>
        <div class="mt-1"><small><?php echo $r['obtained_marks'];?>/<?php echo $r['total_marks'];?> marks</small></div>
      </div>
    </div>
    <?php endforeach;?>
  </div>
  <?php endif;?>

  <!-- Full Results Table -->
  <?php if (!empty($rest)): ?>
  <h5 class="mb-3">All Results</h5>
  <div class="table-responsive">
    <table class="table table-hover bg-white shadow-sm rounded">
      <thead class="table-primary">
        <tr><th>Pos</th><th>Name</th><th>Roll No</th><th>Class</th><th>Marks</th><th>%</th><th>Grade</th></tr>
      </thead>
      <tbody>
        <?php foreach($rest as $r):
          $badge = 'light text-dark';
          $position = isset($r['position']) ? (int) $r['position'] : 0;
          if ($position === 1) {
              $badge = 'warning';
          } elseif ($position === 2) {
              $badge = 'secondary';
          } elseif ($position === 3) {
              $badge = 'danger';
          }
        ?>
        <tr>
          <td><?php echo $r['position']?'<span class="badge bg-'.$badge.'">'.$r['position'].'</span>':'-';?></td>
          <td><?php echo htmlspecialchars($r['student_name']);?></td>
          <td><?php echo htmlspecialchars($r['roll_number'])?:'-';?></td>
          <td><?php echo $r['class_name']?'Class '.htmlspecialchars($r['class_name']):'-';?></td>
          <td><?php echo $r['obtained_marks'];?>/<?php echo $r['total_marks'];?></td>
          <td><strong><?php echo $r['percentage'];?>%</strong></td>
          <td><?php echo $r['grade']?:'-';?></td>
        </tr>
        <?php endforeach;?>
      </tbody>
    </table>
  </div>
  <?php endif;?>

  <?php else: ?>
  <div class="text-center py-5">
    <i class="bi bi-trophy display-1 text-muted"></i>
    <p class="mt-3 text-muted">No results published yet. Please select an exam above.</p>
  </div>
  <?php endif;?>

</div>
</section>

<?php require_once 'includes/footer.php'; ?>
