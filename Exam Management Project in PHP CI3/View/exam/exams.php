<div class="row">
    <div class="col-md-12">
        <h1><?php echo htmlspecialchars($subject->name); ?> Exams</h1>
        <p class="lead"><?php echo htmlspecialchars($subject->description); ?></p>
        <a href="<?php echo base_url('exam/subjects'); ?>" class="btn btn-secondary mb-3"><i class="fas fa-arrow-left"></i> Back to Subjects</a>
    </div>
</div>

<?php if (empty($exams)): ?>
    <div class="row">
        <div class="col-md-12">
            <div class="alert alert-info">
                <p>No exams available for this subject at the moment.</p>
            </div>
        </div>
    </div>
<?php else: ?>
    <div class="row">
        <?php foreach ($exams as $exam): ?>
            <div class="col-md-6 mb-4">
                <div class="card exam-card h-100">
                    <div class="card-body d-flex flex-column">
                        <h5 class="card-title"><?php echo htmlspecialchars($exam->name); ?></h5>
                        <p class="card-text flex-grow-1"><?php echo htmlspecialchars($exam->description); ?></p>
                        <ul class="list-unstyled">
                            <li><strong>Duration:</strong> <?php echo $exam->duration_minutes; ?> minutes</li>
                            <li><strong>Total Questions:</strong> <?php echo $exam->total_questions; ?></li>
                            <li><strong>Date Range:</strong> <?php echo date('M j, Y', strtotime($exam->start_date)); ?> - <?php echo date('M j, Y', strtotime($exam->end_date)); ?></li>
                        </ul>
                        <a href="<?php echo base_url('exam/start_exam/' . $exam->id); ?>" class="btn btn-success mt-auto">Start Exam</a>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
<?php endif; ?>