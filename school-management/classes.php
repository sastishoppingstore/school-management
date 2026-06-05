<?php
$page_title = 'Classes - Wafa Schools System';
$active_page = 'classes';
require_once 'includes/header.php';

$classes = getClasses();
?>

<section class="page-header">
    <div class="container">
        <div class="row">
            <div class="col-lg-8">
                <h1 class="fw-bold">Our Classes</h1>
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="index.php">Home</a></li>
                        <li class="breadcrumb-item active">Classes</li>
                    </ol>
                </nav>
            </div>
        </div>
    </div>
</section>

<section class="py-5">
    <div class="container">
        <div class="text-center mb-5">
            <h2 class="section-title">Classes 1 to 12</h2>
            <p class="text-muted">Comprehensive education for all grade levels</p>
        </div>

        <div class="row g-4">
            <?php foreach ($classes as $class): 
                $suffix = 'th';
                if ($class['class_name'] == '1') {
                    $suffix = 'st';
                } elseif ($class['class_name'] == '2') {
                    $suffix = 'nd';
                } elseif ($class['class_name'] == '3') {
                    $suffix = 'rd';
                }
                $colors = ['primary', 'success', 'warning', 'danger', 'info', 'secondary'];
                $color = $colors[intval($class['class_name']) % count($colors)];
                
                $student_count = getCount('students', 'class_id = ' . $class['id'] . ' AND status = 1');
            ?>
            <div class="col-md-6 col-lg-4">
                <div class="class-card h-100">
                    <div class="class-number text-<?php echo $color; ?>"><?php echo $class['class_name']; ?></div>
                    <h4>Class <?php echo $class['class_name'] . $suffix; ?></h4>
                    <p class="text-muted"><?php echo $class['description']; ?></p>
                    <div class="d-flex justify-content-center gap-4 mt-3">
                        <span class="badge bg-primary"><i class="bi bi-people"></i> <?php echo $student_count; ?> Students</span>
                        <span class="badge bg-info"><i class="bi bi-grid"></i> Section <?php echo $class['section']; ?></span>
                    </div>
                    <?php if ($class['teacher_name']): ?>
                    <p class="mt-3 mb-0"><small><i class="bi bi-person-badge text-primary"></i> Class Teacher: <?php echo $class['teacher_name']; ?></small></p>
                    <?php endif; ?>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<section class="py-5 bg-white">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-6">
                <h2 class="section-title">Curriculum Overview</h2>
                <p class="lead">Our curriculum is designed to meet national education standards while fostering critical thinking and creativity.</p>
                
                <div class="accordion mt-4" id="curriculumAccordion">
                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#primary">
                                Primary (Classes 1-5)
                            </button>
                        </h2>
                        <div id="primary" class="accordion-collapse collapse show" data-bs-parent="#curriculumAccordion">
                            <div class="accordion-body">
                                English, Mathematics, Environmental Science, Hindi, Computer Science, Art & Craft, Music, Physical Education
                            </div>
                        </div>
                    </div>
                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#middle">
                                Middle (Classes 6-8)
                            </button>
                        </h2>
                        <div id="middle" class="accordion-collapse collapse" data-bs-parent="#curriculumAccordion">
                            <div class="accordion-body">
                                English, Mathematics, Science, Social Science, Hindi, Sanskrit, Computer Science, Art Education, Physical Education
                            </div>
                        </div>
                    </div>
                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#secondary">
                                Secondary (Classes 9-10)
                            </button>
                        </h2>
                        <div id="secondary" class="accordion-collapse collapse" data-bs-parent="#curriculumAccordion">
                            <div class="accordion-body">
                                English, Mathematics, Science (Physics, Chemistry, Biology), Social Science, Hindi, Information Technology
                            </div>
                        </div>
                    </div>
                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#senior">
                                Senior Secondary (Classes 11-12)
                            </button>
                        </h2>
                        <div id="senior" class="accordion-collapse collapse" data-bs-parent="#curriculumAccordion">
                            <div class="accordion-body">
                                <strong>Science Stream:</strong> Physics, Chemistry, Mathematics/Biology, English, Optional Subject<br>
                                <strong>Commerce Stream:</strong> Accountancy, Business Studies, Economics, English, Optional Subject
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-6">
                <div class="card shadow-sm">
                    <div class="card-body p-4">
                        <h5><i class="bi bi-calendar-check text-primary"></i> Academic Calendar Highlights</h5>
                        <ul class="list-group list-group-flush mt-3">
                            <li class="list-group-item d-flex justify-content-between">
                                <span>Session Start</span>
                                <strong>April <?php echo date('Y'); ?></strong>
                            </li>
                            <li class="list-group-item d-flex justify-content-between">
                                <span>Summer Vacation</span>
                                <strong>May - June</strong>
                            </li>
                            <li class="list-group-item d-flex justify-content-between">
                                <span>Diwali Break</span>
                                <strong>October/November</strong>
                            </li>
                            <li class="list-group-item d-flex justify-content-between">
                                <span>Winter Break</span>
                                <strong>December - January</strong>
                            </li>
                            <li class="list-group-item d-flex justify-content-between">
                                <span>Annual Exams</span>
                                <strong>February - March</strong>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<?php require_once 'includes/footer.php'; ?>
