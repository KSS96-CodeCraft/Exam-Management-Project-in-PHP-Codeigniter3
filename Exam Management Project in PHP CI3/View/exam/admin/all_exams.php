<div class="row">
    <div class="col-md-12">
        <div class="d-flex justify-content-between align-items-center">
            <h1>Manage Exams</h1>
            <a href="<?php echo base_url('exam_admin/subjects'); ?>" class="btn btn-primary">
                <i class="fas fa-book"></i> Manage Subjects
            </a>
        </div>
        <p class="lead">View and manage all exams organized by subject.</p>
    </div>
</div>

<?php if (empty($subjects_exams)): ?>
    <div class="row">
        <div class="col-md-12">
            <div class="alert alert-info">
                <p>No subjects or exams have been created yet.</p>
                <a href="<?php echo base_url('exam_admin/subjects'); ?>" class="btn btn-primary">Create Subjects First</a>
            </div>
        </div>
    </div>
<?php else: ?>
    <?php foreach ($subjects_exams as $subject_exam): ?>
        <div class="row mb-4">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h5 class="mb-0"><?php echo htmlspecialchars($subject_exam['subject']->name); ?></h5>
                        <a href="<?php echo base_url('exam_admin/exams/' . $subject_exam['subject']->id); ?>" class="btn btn-sm btn-primary">
                            View All Exams (<?php echo count($subject_exam['exams']); ?>)
                        </a>
                    </div>
                    <div class="card-body">
                        <p><?php echo htmlspecialchars($subject_exam['subject']->description); ?></p>
                        
                        <?php if (empty($subject_exam['exams'])): ?>
                            <div class="alert alert-light">
                                <p class="mb-0">No exams created for this subject yet.</p>
                                <a href="<?php echo base_url('exam_admin/create_exam/' . $subject_exam['subject']->id); ?>" class="btn btn-sm btn-outline-primary mt-2">
                                    <i class="fas fa-plus"></i> Create Exam
                                </a>
                            </div>
                        <?php else: ?>
                            <div class="table-responsive">
                                <table class="table table-striped table-hover">
                                    <thead>
                                        <tr>
                                            <th>Name</th>
                                            <th>Duration</th>
                                            <th>Questions</th>
                                            <th>Date Range</th>
                                            <th>Status</th>
                                            <th>Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach (array_slice($subject_exam['exams'], 0, 3) as $exam): ?>
                                            <tr>
                                                <td><?php echo htmlspecialchars($exam->name); ?></td>
                                                <td><?php echo $exam->duration_minutes; ?> minutes</td>
                                                <td><?php echo $exam->total_questions; ?></td>
                                                <td>
                                                    <?php echo date('M j, Y', strtotime($exam->start_date)); ?> - 
                                                    <?php echo date('M j, Y', strtotime($exam->end_date)); ?>
                                                </td>
                                                <td>
                                                    <?php 
                                                    $current_time = date('Y-m-d H:i:s');
                                                    if ($current_time < $exam->start_date) {
                                                        echo '<span class="badge bg-warning">Upcoming</span>';
                                                    } elseif ($current_time > $exam->end_date) {
                                                        echo '<span class="badge bg-secondary">Expired</span>';
                                                    } else {
                                                        echo '<span class="badge bg-success">Active</span>';
                                                    }
                                                    ?>
                                                </td>
                                                <td>
                                                    <a href="<?php echo base_url('exam_admin/edit_exam/' . $exam->id); ?>" class="btn btn-sm btn-primary">
                                                        <i class="fas fa-edit"></i> Edit
                                                    </a>
                                                    <a href="<?php echo base_url('exam_admin/questions/' . $exam->id); ?>" class="btn btn-sm btn-info">
                                                        <i class="fas fa-question-circle"></i> Questions
                                                    </a>
                                                </td>
                                            </tr>
                                        <?php endforeach; ?>
                                        
                                        <?php if (count($subject_exam['exams']) > 3): ?>
                                            <tr>
                                                <td colspan="6" class="text-center">
                                                    <a href="<?php echo base_url('exam_admin/exams/' . $subject_exam['subject']->id); ?>">
                                                        View all <?php echo count($subject_exam['exams']); ?> exams for this subject
                                                    </a>
                                                </td>
                                            </tr>
                                        <?php endif; ?>
                                    </tbody>
                                </table>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    <?php endforeach; ?>
<?php endif; ?>