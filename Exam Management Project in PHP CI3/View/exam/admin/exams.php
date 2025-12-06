<div class="row">
    <div class="col-md-12">
        <div class="d-flex justify-content-between align-items-center">
            <h1>Exams for <?php echo htmlspecialchars($subject->name); ?></h1>
            <a href="<?php echo base_url('exam_admin/create_exam/' . $subject->id); ?>" class="btn btn-primary">
                <i class="fas fa-plus"></i> Create New Exam
            </a>
        </div>
        <p class="lead"><?php echo htmlspecialchars($subject->description); ?></p>
        <a href="<?php echo base_url('exam_admin/exams'); ?>" class="btn btn-secondary mb-3">
            <i class="fas fa-arrow-left"></i> Back to All Exams
        </a>
    </div>
</div>

<?php if (empty($exams)): ?>
    <div class="row">
        <div class="col-md-12">
            <div class="alert alert-info">
                <p>No exams have been created for this subject yet.</p>
                <a href="<?php echo base_url('exam_admin/create_exam/' . $subject->id); ?>" class="btn btn-primary">Create Your First Exam</a>
            </div>
        </div>
    </div>
<?php else: ?>
    <div class="row">
        <div class="col-md-12">
            <div class="table-responsive">
                <table class="table table-striped table-hover">
                    <thead>
                        <tr>
                            <th>Name</th>
                            <th>Description</th>
                            <th>Duration</th>
                            <th>Questions</th>
                            <th>Date Range</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($exams as $exam): ?>
                            <tr>
                                <td><?php echo htmlspecialchars($exam->name); ?></td>
                                <td><?php echo htmlspecialchars($exam->description); ?></td>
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
                                    <a href="<?php echo base_url('exam_admin/delete_exam/' . $exam->id); ?>" 
                                       class="btn btn-sm btn-danger confirm-delete">
                                        <i class="fas fa-trash"></i> Delete
                                    </a>
                                    <a href="<?php echo base_url('exam_admin/questions/' . $exam->id); ?>" class="btn btn-sm btn-info">
                                        <i class="fas fa-question-circle"></i> Manage Questions
                                    </a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
<?php endif; ?>