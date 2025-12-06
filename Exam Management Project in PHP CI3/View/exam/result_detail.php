<div class="row">
    <div class="col-md-12">
        <h1>Exam Result Details</h1>
        <a href="<?php echo base_url('exam/results'); ?>" class="btn btn-secondary mb-3"><i class="fas fa-arrow-left"></i> Back to Results</a>
    </div>
</div>

<div class="row">
    <div class="col-md-12">
        <div class="card">
            <div class="card-header">
                <h3><?php echo htmlspecialchars($exam->name); ?></h3>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6">
                        <p><strong>Exam ID:</strong> <?php echo htmlspecialchars($result->exam_unique_id); ?></p>
                        <p><strong>Subject:</strong> <?php echo htmlspecialchars($exam->subject_name); ?></p>
                        <p><strong>Date Taken:</strong> <?php echo date('M j, Y H:i', strtotime($result->completed_at)); ?></p>
                    </div>
                    <div class="col-md-6">
                        <p><strong>Total Questions:</strong> <?php echo $result->total_questions; ?></p>
                        <p><strong>Answered Questions:</strong> <?php echo $result->answered_questions; ?></p>
                        <p><strong>Time Taken:</strong> <?php echo gmdate('H:i:s', $result->time_taken); ?></p>
                    </div>
                </div>
                
                <div class="row mt-3">
                    <div class="col-md-12">
                        <div class="progress">
                            <div class="progress-bar bg-success" role="progressbar" style="width: <?php echo $result->score; ?>%" aria-valuenow="<?php echo $result->score; ?>" aria-valuemin="0" aria-valuemax="100">
                                <?php echo $result->score; ?>%
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="row mt-3">
                    <div class="col-md-12">
                        <h4>Performance Summary</h4>
                        <table class="table table-bordered">
                            <tr>
                                <td><strong>Correct Answers</strong></td>
                                <td class="text-success"><?php echo $result->correct_answers; ?></td>
                            </tr>
                            <tr>
                                <td><strong>Incorrect Answers</strong></td>
                                <td class="text-danger"><?php echo $result->answered_questions - $result->correct_answers; ?></td>
                            </tr>
                            <tr>
                                <td><strong>Unanswered Questions</strong></td>
                                <td class="text-warning"><?php echo $result->total_questions - $result->answered_questions; ?></td>
                            </tr>
                            <tr>
                                <td><strong>Final Score</strong></td>
                                <td><strong><?php echo $result->score; ?>%</strong></td>
                            </tr>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php if (!empty($answers)): ?>
    <div class="row mt-4">
        <div class="col-md-12">
            <h3>Detailed Answers</h3>
            <?php foreach ($answers as $answer): ?>
                <div class="card mb-3">
                    <div class="card-header">
                        <h5>Question: <?php echo htmlspecialchars($answer->question_text); ?></h5>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-6">
                                <p><strong>Your Answer:</strong></p>
                                <p class="<?php echo $answer->is_correct ? 'text-success' : 'text-danger'; ?>">
                                    <?php echo !empty($answer->option_text) ? htmlspecialchars($answer->option_text) : 'Not answered'; ?>
                                </p>
                            </div>
                            <div class="col-md-6">
                                <p><strong>Result:</strong></p>
                                <?php if ($answer->is_correct): ?>
                                    <p class="text-success"><i class="fas fa-check-circle"></i> Correct</p>
                                <?php else: ?>
                                    <p class="text-danger"><i class="fas fa-times-circle"></i> Incorrect</p>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
<?php endif; ?>