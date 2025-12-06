<div class="row">
    <div class="col-md-12">
        <h1>Create New Exam</h1>
        <p class="lead">Creating exam for subject: <?php echo htmlspecialchars($subject->name); ?></p>
        <a href="<?php echo base_url('exam_admin/exams/' . $subject->id); ?>" class="btn btn-secondary mb-3">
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
                <?php echo form_open('exam_admin/create_exam/' . $subject->id); ?>
                    <div class="mb-3">
                        <label for="name" class="form-label">Exam Name *</label>
                        <input type="text" class="form-control" id="name" name="name" value="<?php echo set_value('name'); ?>" required>
                        <?php echo form_error('name', '<div class="text-danger">', '</div>'); ?>
                    </div>
                    
                    <div class="mb-3">
                        <label for="description" class="form-label">Description *</label>
                        <textarea class="form-control" id="description" name="description" rows="3" required><?php echo set_value('description'); ?></textarea>
                        <?php echo form_error('description', '<div class="text-danger">', '</div>'); ?>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="duration_minutes" class="form-label">Duration (minutes) *</label>
                                <input type="number" class="form-control" id="duration_minutes" name="duration_minutes" value="<?php echo set_value('duration_minutes', 60); ?>" min="1" required>
                                <?php echo form_error('duration_minutes', '<div class="text-danger">', '</div>'); ?>
                            </div>
                        </div>
                        
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="total_questions" class="form-label">Total Questions *</label>
                                <input type="number" class="form-control" id="total_questions" name="total_questions" value="<?php echo set_value('total_questions', 25); ?>" min="1" required>
                                <?php echo form_error('total_questions', '<div class="text-danger">', '</div>'); ?>
                            </div>
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="start_date" class="form-label">Start Date *</label>
                                <input type="datetime-local" class="form-control" id="start_date" name="start_date" value="<?php echo set_value('start_date', date('Y-m-d\TH:i', strtotime('-1 hour'))); ?>" required>
                                <?php echo form_error('start_date', '<div class="text-danger">', '</div>'); ?>
                            </div>
                        </div>
                        
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="end_date" class="form-label">End Date *</label>
                                <input type="datetime-local" class="form-control" id="end_date" name="end_date" value="<?php echo set_value('end_date', date('Y-m-d\TH:i', strtotime('+30 days'))); ?>" required>
                                <?php echo form_error('end_date', '<div class="text-danger">', '</div>'); ?>
                            </div>
                        </div>
                    </div>
                    
                    <div class="d-grid">
                        <button type="submit" class="btn btn-primary">Create Exam</button>
                    </div>
                <?php echo form_close(); ?>
            </div>
        </div>
    </div>
    
    <div class="col-md-4">
        <div class="card">
            <div class="card-header">
                <h5>Instructions</h5>
            </div>
            <div class="card-body">
                <ul>
                    <li>Enter a descriptive name for the exam</li>
                    <li>Set appropriate duration for the exam</li>
                    <li>Specify the total number of questions to display</li>
                    <li>Set start and end dates for exam availability</li>
                    <li>Users can only take the exam during the specified period</li>
                    <li>After creating the exam, you can add questions to it</li>
                </ul>
            </div>
        </div>
    </div>
</div>