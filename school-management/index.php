<?php
$active_page = 'home';
require_once 'includes/header.php';
$page_title = getSetting('school_name') ?: 'Wafa Schools System';

$total_students = getCount('students', 'status = 1');
$total_teachers = getCount('teachers', 'status = 1');
$total_classes  = getCount('classes');

$banners = [];
try { $banners = $pdo->query("SELECT * FROM banners WHERE status=1 ORDER BY sort_order,id LIMIT 8")->fetchAll(); } catch(Exception $e){}

$notices = $pdo->query("SELECT * FROM notices WHERE status=1 AND is_public=1 ORDER BY created_at DESC LIMIT 4")->fetchAll();
$teachers = $pdo->query("SELECT * FROM teachers WHERE status=1 ORDER BY name LIMIT 4")->fetchAll();

$top_results = []; $latest_exam = null;
try {
    $latest_exam = $pdo->query("SELECT exam_name,session FROM results WHERE status=1 ORDER BY created_at DESC LIMIT 1")->fetch();
    if ($latest_exam) {
        $rs = $pdo->prepare("SELECT * FROM results WHERE exam_name=? AND session=? AND status=1 ORDER BY position,percentage DESC LIMIT 10");
        $rs->execute([$latest_exam['exam_name'], $latest_exam['session']]);
        $top_results = $rs->fetchAll();
    }
} catch(Exception $e){}
?>

<!-- 3D Banner Slider -->
<section style="position:relative;overflow:hidden;">
<?php if (!empty($banners)): ?>
<div id="bannerWrap" style="position:relative;height:520px;overflow:hidden;">
    <?php foreach ($banners as $i => $b): ?>
    <div class="bslide<?php echo $i===0?' bactive':''; ?>" style="position:absolute;inset:0;background:url('<?php echo htmlspecialchars($b['image']); ?>') center/cover no-repeat;transition:transform .7s cubic-bezier(.4,0,.2,1),opacity .7s;<?php echo $i===0?'':'opacity:0;transform:translateX(100%) rotateY(15deg);'; ?>">
        <div style="position:absolute;inset:0;background:linear-gradient(to right,rgba(0,0,0,.65),rgba(0,0,0,.2));"></div>
        <div class="container" style="position:relative;z-index:2;height:100%;display:flex;flex-direction:column;justify-content:center;padding-top:60px;">
            <?php if ($b['title']): ?><h1 style="font-size:clamp(1.8rem,4vw,3.2rem);font-weight:800;color:#fff;text-shadow:0 2px 12px rgba(0,0,0,.4);margin-bottom:1rem;"><?php echo htmlspecialchars($b['title']); ?></h1><?php endif; ?>
            <?php if ($b['subtitle']): ?><p style="font-size:clamp(1rem,2vw,1.3rem);color:rgba(255,255,255,.9);margin-bottom:2rem;"><?php echo htmlspecialchars($b['subtitle']); ?></p><?php endif; ?>
            <div>
                <a href="admissions.php" class="btn btn-warning btn-lg me-3"><i class="bi bi-journal-plus"></i> Apply Now</a>
                <?php if ($b['link']): ?><a href="<?php echo htmlspecialchars($b['link']); ?>" class="btn btn-outline-light btn-lg">Learn More</a><?php endif; ?>
            </div>
        </div>
    </div>
    <?php endforeach; ?>
    <?php if (count($banners)>1): ?>
    <button onclick="moveBanner(-1)" style="position:absolute;left:15px;top:50%;transform:translateY(-50%);z-index:10;background:rgba(255,255,255,.2);border:2px solid rgba(255,255,255,.5);color:#fff;width:48px;height:48px;border-radius:50%;font-size:1.2rem;cursor:pointer;display:flex;align-items:center;justify-content:center;"><i class="bi bi-chevron-left"></i></button>
    <button onclick="moveBanner(1)"  style="position:absolute;right:15px;top:50%;transform:translateY(-50%);z-index:10;background:rgba(255,255,255,.2);border:2px solid rgba(255,255,255,.5);color:#fff;width:48px;height:48px;border-radius:50%;font-size:1.2rem;cursor:pointer;display:flex;align-items:center;justify-content:center;"><i class="bi bi-chevron-right"></i></button>
    <div style="position:absolute;bottom:18px;left:50%;transform:translateX(-50%);display:flex;gap:8px;z-index:10;" id="bdots">
        <?php foreach ($banners as $i => $b): ?><span onclick="goBanner(<?php echo $i; ?>)" style="width:12px;height:12px;border-radius:50%;background:<?php echo $i===0?'#fff':'rgba(255,255,255,.5)'; ?>;cursor:pointer;transition:.3s;display:inline-block;"></span><?php endforeach; ?>
    </div>
    <?php endif; ?>
</div>
<script>
var bIdx=0,bSlides=document.querySelectorAll('.bslide'),bDots=document.querySelectorAll('#bdots span'),bTimer;
function goBanner(n){
    bSlides[bIdx].style.opacity='0';bSlides[bIdx].style.transform='translateX(-100%) rotateY(-15deg)';bSlides[bIdx].classList.remove('bactive');
    if(bDots[bIdx])bDots[bIdx].style.background='rgba(255,255,255,.5)';
    bIdx=(n+bSlides.length)%bSlides.length;
    bSlides[bIdx].style.opacity='1';bSlides[bIdx].style.transform='translateX(0) rotateY(0)';bSlides[bIdx].classList.add('bactive');
    if(bDots[bIdx])bDots[bIdx].style.background='#fff';
    clearInterval(bTimer);bTimer=setInterval(()=>moveBanner(1),5000);
}
function moveBanner(d){goBanner(bIdx+d);}
if(bSlides.length>1)bTimer=setInterval(()=>moveBanner(1),5000);
</script>
<?php else: ?>
<div style="background:linear-gradient(135deg,#667eea,#764ba2);min-height:420px;display:flex;align-items:center;">
    <div class="container text-center text-white py-5">
        <h1 class="display-4 fw-bold"><?php echo getSetting('home_banner_title')?:'Welcome to '.getSetting('school_name'); ?></h1>
        <p class="lead"><?php echo getSetting('home_banner_subtitle')?:'Excellence in Education'; ?></p>
        <a href="admissions.php" class="btn btn-warning btn-lg mt-3"><i class="bi bi-journal-plus"></i> Apply Now</a>
    </div>
</div>
<?php endif; ?>
</section>

<!-- Stats -->
<section class="py-5" style="background:#f8f9fa;">
<div class="container">
<div class="row g-4 justify-content-center">
<?php
$stats=[['#6366f1','bi-people-fill',$total_students,'Total Students'],['#10b981','bi-person-badge',$total_teachers,'Expert Teachers'],['#f59e0b','bi-building',$total_classes,'Classes Running']];
foreach($stats as [$c,$ic,$n,$l]):?>
<div class="col-md-4">
  <div class="stat3d" style="--sc:<?php echo $c;?>">
    <i class="bi <?php echo $ic;?>" style="font-size:2.5rem;opacity:.9;"></i>
    <h2 style="font-size:2.8rem;font-weight:800;margin:8px 0 4px;"><?php echo $n;?>+</h2>
    <p style="margin:0;opacity:.85;"><?php echo $l;?></p>
  </div>
</div>
<?php endforeach;?>
</div>
</div>
</section>

<!-- Top Results -->
<?php if (!empty($top_results)): ?>
<section class="py-5">
<div class="container">
  <div class="text-center mb-4">
    <h2 class="section-title">🏆 Top Results</h2>
    <p class="text-muted"><?php echo htmlspecialchars($latest_exam['exam_name']); ?> &mdash; <?php echo htmlspecialchars($latest_exam['session']); ?></p>
  </div>
  <?php
  $podium=[1=>null,2=>null,3=>null];
  foreach($top_results as $r){ if($r['position']>=1&&$r['position']<=3&&!$podium[$r['position']])$podium[$r['position']]=$r; }
  $styles=[1=>['linear-gradient(135deg,#f59e0b,#d97706)','🥇','1st'],2=>['linear-gradient(135deg,#94a3b8,#64748b)','🥈','2nd'],3=>['linear-gradient(135deg,#cd7c2f,#a0522d)','🥉','3rd']];
  ?>
  <div class="row g-4 justify-content-center mb-4">
  <?php foreach([2,1,3] as $pos): if(!$podium[$pos])continue; $r=$podium[$pos]; [$bg,$icon,$lbl]=$styles[$pos]; ?>
  <div class="col-md-4 col-lg-3">
    <div style="background:<?php echo $bg;?>;border-radius:20px;padding:30px 20px;text-align:center;color:#fff;box-shadow:0 15px 40px rgba(0,0,0,.2);transition:.4s;" onmouseover="this.style.transform='translateY(-10px)'" onmouseout="this.style.transform=''">
      <div style="font-size:3rem;"><?php echo $icon;?></div>
      <div style="font-size:.8rem;text-transform:uppercase;letter-spacing:1px;opacity:.85;margin:6px 0;"><?php echo $lbl;?> Position</div>
      <h4 style="font-weight:700;margin-bottom:8px;"><?php echo htmlspecialchars($r['student_name']);?></h4>
      <div style="font-size:1.5rem;font-weight:800;"><?php echo $r['percentage'];?>%
        <?php if($r['grade']):?><span class="badge bg-white text-dark ms-2"><?php echo $r['grade'];?></span><?php endif;?>
      </div>
      <?php if($r['roll_number']):?><small>Roll: <?php echo htmlspecialchars($r['roll_number']);?></small><?php endif;?>
    </div>
  </div>
  <?php endforeach;?>
  </div>
  <?php
  $rest = array_filter($top_results, function ($r) {
      return !$r['position'] || $r['position'] > 3;
  });
  if(!empty($rest)):?>
  <div class="col-lg-8 mx-auto">
    <table class="table table-hover bg-white rounded shadow-sm">
      <thead class="table-primary"><tr><th>Pos</th><th>Name</th><th>Marks</th><th>%</th><th>Grade</th></tr></thead>
      <tbody>
        <?php foreach(array_slice(array_values($rest),0,7) as $r):?>
        <tr><td><?php echo $r['position']?:'-';?></td><td><?php echo htmlspecialchars($r['student_name']);?></td><td><?php echo $r['obtained_marks'];?>/<?php echo $r['total_marks'];?></td><td><?php echo $r['percentage'];?>%</td><td><?php echo $r['grade']?:'-';?></td></tr>
        <?php endforeach;?>
      </tbody>
    </table>
  </div>
  <?php endif;?>
  <div class="text-center mt-3"><a href="results.php" class="btn btn-primary">View All Results</a></div>
</div>
</section>
<?php endif;?>

<!-- About -->
<section class="py-5 bg-white">
<div class="container">
  <div class="row align-items-center">
    <div class="col-lg-6">
      <h2 class="section-title">About Our School</h2>
      <p class="lead"><?php echo getSetting('home_about_text')?:'We provide quality education with modern facilities.';?></p>
      <div class="row g-3 mt-2">
        <?php foreach(['Quality Education','Expert Faculty','Modern Labs','Sports Facilities'] as $f):?>
        <div class="col-6"><div class="d-flex align-items-center"><i class="bi bi-check-circle-fill text-success fs-4 me-2"></i><span><?php echo $f;?></span></div></div>
        <?php endforeach;?>
      </div>
      <a href="about.php" class="btn btn-primary mt-4">Read More</a>
    </div>
    <div class="col-lg-6 mt-4 mt-lg-0">
      <div class="row g-3">
        <?php foreach([['primary','bi-book','Academic Excellence','Comprehensive curriculum.'],['success','bi-laptop','Smart Classes','Digital learning.'],['warning','bi-trophy','Sports & Games','Physical development.'],['info','bi-palette','Arts & Culture','Nurturing creativity.']] as [$bg,$ic,$t,$d]):?>
        <div class="col-6"><div class="feature-card bg-<?php echo $bg;?> text-white"><div class="feature-icon bg-white bg-opacity-20 text-white"><i class="bi <?php echo $ic;?>"></i></div><h5><?php echo $t;?></h5><p class="mb-0 small"><?php echo $d;?></p></div></div>
        <?php endforeach;?>
      </div>
    </div>
  </div>
</div>
</section>

<!-- Classes 3D -->
<section class="py-5">
<div class="container">
  <div class="text-center mb-4"><h2 class="section-title">Our Classes</h2><p class="text-muted">Class 1 to Class 12</p></div>
  <div class="row g-4">
  <?php
  $cc=['#6366f1','#10b981','#f59e0b','#ef4444','#0ea5e9','#8b5cf6','#ec4899','#14b8a6','#f97316','#84cc16','#06b6d4','#a855f7'];
  for($i=1;$i<=12;$i++){ $s=$i==1?'st':($i==2?'nd':($i==3?'rd':'th')); ?>
  <div class="col-6 col-md-4 col-lg-2">
    <div class="cls3d" style="--cc:<?php echo $cc[$i-1];?>">
      <div style="font-size:2.5rem;font-weight:900;line-height:1;"><?php echo $i;?></div>
      <div style="font-size:.85rem;margin-top:5px;opacity:.9;">Class <?php echo $i.$s;?></div>
    </div>
  </div>
  <?php }?>
  </div>
</div>
</section>

<!-- Notices -->
<?php if(!empty($notices)):?>
<section class="py-5 bg-white">
<div class="container">
  <div class="text-center mb-4"><h2 class="section-title">Latest Notices</h2></div>
  <div class="col-lg-8 mx-auto">
    <?php foreach($notices as $n):
      $cc2 = 'primary';
      if ($n['category'] === 'Urgent') {
          $cc2 = 'danger';
      } elseif ($n['category'] === 'Exam') {
          $cc2 = 'warning';
      } elseif ($n['category'] === 'Holiday') {
          $cc2 = 'success';
      } elseif ($n['category'] === 'Admission') {
          $cc2 = 'info';
      }
    ?>
    <div class="notice-card">
      <span class="badge bg-<?php echo $cc2;?> mb-2"><?php echo $n['category'];?></span>
      <h5><?php echo htmlspecialchars($n['title']);?></h5>
      <p class="mb-1 text-muted"><?php echo htmlspecialchars(substr($n['content'],0,180));?>...</p>
      <small class="text-muted"><i class="bi bi-calendar"></i> <?php echo formatDate($n['created_at']);?></small>
    </div>
    <?php endforeach;?>
    <div class="text-center mt-3"><a href="notices.php" class="btn btn-outline-primary">View All Notices</a></div>
  </div>
</div>
</section>
<?php endif;?>

<!-- Teachers -->
<?php if(!empty($teachers)):?>
<section class="py-5">
<div class="container">
  <div class="text-center mb-4"><h2 class="section-title">Our Expert Teachers</h2></div>
  <div class="row g-4">
    <?php foreach($teachers as $t):?>
    <div class="col-md-6 col-lg-3">
      <div class="teacher-card">
        <img src="<?php echo $t['photo']?:'assets/images/teacher-placeholder.jpg';?>" alt="<?php echo htmlspecialchars($t['name']);?>" class="teacher-img">
        <div class="p-3"><h5><?php echo htmlspecialchars($t['name']);?></h5><p class="text-primary mb-1"><?php echo htmlspecialchars($t['subjects']);?></p><p class="text-muted small mb-0"><i class="bi bi-mortarboard"></i> <?php echo htmlspecialchars($t['qualification']);?></p></div>
      </div>
    </div>
    <?php endforeach;?>
  </div>
  <div class="text-center mt-4"><a href="teachers.php" class="btn btn-primary">View All Teachers</a></div>
</div>
</section>
<?php endif;?>

<!-- CTA -->
<section class="py-5 bg-primary text-white text-center">
<div class="container">
  <h2 class="mb-3">Admissions Open for <?php echo date('Y').'-'.(date('Y')+1);?></h2>
  <p class="lead mb-4">Apply now for session <?php echo date('Y').'-'.(date('Y')+1);?>.</p>
  <a href="admissions.php" class="btn btn-warning btn-lg"><i class="bi bi-journal-plus"></i> Apply Now</a>
</div>
</section>

<style>
.stat3d{background:linear-gradient(135deg,var(--sc),color-mix(in srgb,var(--sc) 70%,#000));border-radius:20px;padding:35px 25px;text-align:center;color:#fff;transform:rotateX(5deg);transition:.4s;box-shadow:0 15px 35px rgba(0,0,0,.15);}
.stat3d:hover{transform:rotateX(0) translateY(-8px);box-shadow:0 25px 50px rgba(0,0,0,.2);}
.cls3d{background:linear-gradient(135deg,var(--cc),color-mix(in srgb,var(--cc) 60%,#000));border-radius:16px;padding:25px 15px;text-align:center;color:#fff;transition:.4s;box-shadow:0 8px 25px rgba(0,0,0,.15);cursor:pointer;}
.cls3d:hover{transform:rotateY(-15deg) scale(1.05);box-shadow:0 20px 40px rgba(0,0,0,.25);}
@media(max-width:768px){#bannerWrap{height:320px!important;}}
</style>

<?php require_once 'includes/footer.php'; ?>
