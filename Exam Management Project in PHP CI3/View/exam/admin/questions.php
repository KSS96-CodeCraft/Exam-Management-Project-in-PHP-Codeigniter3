<div class="row">
    <div class="col-md-12">
        <div class="d-flex justify-content-between align-items-center">
            <h1>Questions for <?php echo htmlspecialchars($exam->name); ?></h1>
            <a href="<?php echo base_url('exam_admin/create_question/' . $exam->id); ?>" class="btn btn-primary">
                <i class="fas fa-plus"></i> Add New Question
            </a>
        </div>
        <p class="lead">Manage questions for this exam.</p>
        <a href="<?php echo base_url('exam_admin/exams/' . $exam->subject_id); ?>" class="btn btn-secondary mb-3">
            <i class="fas fa-arrow-left"></i> Back to Exams
        </a>
    </div>
</div>

<?php if (empty($questions)): ?>
    <div class="row">
        <div class="col-md-12">
            <div class="alert alert-info">
                <p>No questions have been created for this exam yet.</p>
                <a href="<?php echo base_url('exam_admin/create_question/' . $exam->id); ?>" class="btn btn-primary">Create Your First Question</a>
            </div>
        </div>
    </div>
<?php else: ?>
    <div class="row">
        <div class="col-md-12">
            <div class="alert alert-info">
                <p>This exam has <?php echo count($questions); ?> questions. The exam is configured to display <?php echo $exam->total_questions; ?> questions to users.</p>
            </div>
            
            <div class="table-responsive">
                <table class="table table-striped table-hover">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Question</th>
                            <th>Type</th>
                            <th>Marks</th>
                            <th>Options</th>
                            <th>Correct Answer</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $counter = 1; ?>
                        <?php foreach ($questions as $question): ?>
                            <tr>
                                <td><?php echo $counter++; ?></td>
                                <td>
                                    <?php if ($question->question_type == 'image' && !empty($question->question_image)): ?>
                                        <img src="<?php echo base_url($question->question_image); ?>" alt="Question Image" class="img-fluid" style="max-height: 100px;">
                                    <?php else: ?>
                                        <?php echo htmlspecialchars(substr($question->question_text, 0, 100)); ?><?php echo strlen($question->question_text) > 100 ? '...' : ''; ?>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <?php if ($question->question_type == 'image'): ?>
                                        <span class="badge bg-info">Image</span>
                                    <?php else: ?>
                                        <span class="badge bg-primary">Text</span>
                                    <?php endif; ?>
                                </td>
                                <td><?php echo $question->marks; ?></td>
                                <td><?php echo count($this->Exam_model->get_options($question->id)); ?></td>
                                <td>
                                    <?php 
                                    $correct_option;
                                    if ($correct_option):
                                        if (!empty($correct_option->option_image)):
                                            echo '<span class="badge bg-success">Image Option</span>';
                                        else:
                                            echo '<span class="badge bg-success">' . htmlspecialchars(substr($correct_option->option_text, 0, 30)) . (strlen($correct_option->option_text) > 30 ? '...' : '') . '</span>';
                                        endif;
                                    else:
                                        echo '<span class="badge bg-danger">Not Set</span>';
                                    endif;
                                    ?>
                                </td>
                                <td>
                                    <a href="<?php echo base_url('exam_admin/edit_question/' . $question->id); ?>" class="btn btn-sm btn-primary">
                                        <i class="fas fa-edit"></i> Edit
                                    </a>
                                    <a href="<?php echo base_url('exam_admin/delete_question/' . $question->id); ?>" 
                                       class="btn btn-sm btn-danger confirm-delete">
                                        <i class="fas fa-trash"></i> Delete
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