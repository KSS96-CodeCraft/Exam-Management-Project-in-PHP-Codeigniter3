<div class="row">
    <div class="col-md-12">
        <h1>Subjects</h1>
        <p class="lead">Browse through the available subjects and their exams.</p>
    </div>
</div>

<?php if (empty($subjects)): ?>
    <div class="row">
        <div class="col-md-12">
            <div class="alert alert-info">
                <p>No subjects available at the moment.</p>
            </div>
        </div>
    </div>
<?php else: ?>
    <div class="row">
        <?php foreach ($subjects as $subject): ?>
            <div class="col-md-4 mb-4">
                <div class="card exam-card h-100">
                    <div class="card-body d-flex flex-column">
                        <h5 class="card-title"><?php echo htmlspecialchars($subject->name); ?></h5>
                        <p class="card-text flex-grow-1"><?php echo htmlspecialchars($subject->description); ?></p>
                        <a href="<?php echo base_url('exam/subjects/' . $subject->id); ?>" class="btn btn-primary mt-auto">View Exams</a>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
<?php endif; ?>