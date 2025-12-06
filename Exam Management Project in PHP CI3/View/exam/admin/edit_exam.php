<div class="row">
    <div class="col-md-12">
        <h1>Edit Exam</h1>
        <p class="lead">Editing exam: <?php echo htmlspecialchars($exam->name); ?></p>
        <p>Subject: <?php echo htmlspecialchars($exam->subject_name); ?></p>
        <a href="<?php echo base_url('exam_admin/exams/' . $exam->subject_id); ?>" class="btn btn-secondary mb-3">
            <i class="fas fa-arrow-left"></i> Back to Exams
        </a>
    </div>
</div>

<div class="row">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header">
                <h5>Exam Details</h5>
            </div>
            <div class="card-body">
                <?php echo form_open('exam_admin/edit_exam/' . $exam->id); ?>
                    <div class="mb-3">
                        <label for="name" class="form-label">Exam Name *</label>
                        <input type="text" class="form-control" id="name" name="name" value="<?php echo set_value('name', $exam->name); ?>" required>
                        <?php echo form_error('name', '<div class="text-danger">', '</div>'); ?>
                    </div>
                    
                    <div class="mb-3">
                        <label for="description" class="form-label">Description *</label>
                        <textarea class="form-control" id="description" name="description" rows="3" required><?php echo set_value('description', $exam->description); ?></textarea>
                        <?php echo form_error('description', '<div class="text-danger">', '</div>'); ?>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="duration_minutes" class="form-label">Duration (minutes) *</label>
                                <input type="number" class="form-control" id="duration_minutes" name="duration_minutes" value="<?php echo set_value('duration_minutes', $exam->duration_minutes); ?>" min="1" required>
                                <?php echo form_error('duration_minutes', '<div class="text-danger">', '</div>'); ?>
                            </div>
                        </div>
                        
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="total_questions" class="form-label">Total Questions *</label>
                                <input type="number" class="form-control" id="total_questions" name="total_questions" value="<?php echo set_value('total_questions', $exam->total_questions); ?>" min="1" required>
                                <?php echo form_error('total_questions', '<div class="text-danger">', '</div>'); ?>
                            </div>
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="start_date" class="form-label">Start Date *</label>
                                <input type="datetime-local" class="form-control" id="start_date" name="start_date" value="<?php echo set_value('start_date', date('Y-m-d\TH:i', strtotime($exam->start_date))); ?>" required>
                                <?php echo form_error('start_date', '<div class="text-danger">', '</div>'); ?>
                            </div>
                        </div>
                        
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="end_date" class="form-label">End Date *</label>
                                <input type="datetime-local" class="form-control" id="end_date" name="end_date" value="<?php echo set_value('end_date', date('Y-m-d\TH:i', strtotime($exam->end_date))); ?>" required>
                                <?php echo form_error('end_date', '<div class="text-danger">', '</div>'); ?>
                            </div>
                        </div>
                    </div>
                    
                    <div class="d-grid">
                        <button type="submit" class="btn btn-primary">Update Exam</button>
                    </div>
                <?php echo form_close(); ?>
            </div>
        </div>
    </div>
    
    <div class="col-md-4">
        <div class="card">
            <div class="card-header">
                <h5>Exam Information</h5>
            </div>
            <div class="card-body">
                <ul class="list-group list-group-flush">
                    <li class="list-group-item">
                        <strong>ID:</strong> <?php echo $exam->id; ?>
                    </li>
                    <li class="list-group-item">
                        <strong>Created By:</strong> <?php echo isset($exam->creator_name) ? htmlspecialchars($exam->creator_name) : 'Unknown'; ?>
                    </li>
                    <li class="list-group-item">
                        <strong>Created At:</strong> <?php echo date('M j, Y H:i', strtotime($exam->created_at)); ?>
                    </li>
                    <li class="list-group-item">
                        <strong>Last Updated:</strong> <?php echo date('M j, Y H:i', strtotime($exam->updated_at)); ?>
                    </li>
                    <li class="list-group-item">
                        <strong>Current Status:</strong> 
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
                    </li>
                </ul>
                
                <div class="mt-3">
                    <a href="<?php echo base_url('exam_admin/questions/' . $exam->id); ?>" class="btn btn-info w-100">
                        <i class="fas fa-question-circle"></i> Manage Questions (<?php echo count($this->Exam_model->get_questions($exam->id)); ?>)
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>