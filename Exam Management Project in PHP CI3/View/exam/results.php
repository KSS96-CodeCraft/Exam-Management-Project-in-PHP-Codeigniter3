<div class="row">
    <div class="col-md-12">
        <h1>My Exam Results</h1>
        <p class="lead">View your previous exam results and performance.</p>
    </div>
</div>

<?php if (empty($results)): ?>
    <div class="row">
        <div class="col-md-12">
            <div class="alert alert-info">
                <p>You haven't taken any exams yet.</p>
                <a href="<?php echo base_url('exam/subjects'); ?>" class="btn btn-primary">Browse Subjects</a>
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
                            <th>Exam ID</th>
                            <th>Exam Name</th>
                            <th>Subject</th>
                            <th>Score</th>
                            <th>Correct Answers</th>
                            <th>Date Taken</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($results as $result): ?>
                            <tr>
                                <td><?php echo htmlspecialchars($result->exam_unique_id); ?></td>
                                <td><?php echo htmlspecialchars($result->exam_name); ?></td>
                                <td><?php echo htmlspecialchars($result->subject_name); ?></td>
                                <td><?php echo $result->score; ?>%</td>
                                <td><?php echo $result->correct_answers; ?>/<?php echo $result->total_questions; ?></td>
                                <td><?php echo date('M j, Y H:i', strtotime($result->completed_at)); ?></td>
                                <td>
                                    <?php if ($result->status == 'completed'): ?>
                                        <span class="badge bg-success">Completed</span>
                                    <?php elseif ($result->status == 'in_progress'): ?>
                                        <span class="badge bg-warning">In Progress</span>
                                    <?php else: ?>
                                        <span class="badge bg-secondary"><?php echo ucfirst($result->status); ?></span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <a href="<?php echo base_url('exam/results/' . $result->exam_unique_id); ?>" class="btn btn-sm btn-primary">View Details</a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
<?php endif; ?>