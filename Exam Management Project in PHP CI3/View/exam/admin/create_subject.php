<div class="row">
    <div class="col-md-12">
        <h1>Create New Subject</h1>
        <a href="<?php echo base_url('exam_admin/subjects'); ?>" class="btn btn-secondary mb-3">
            <i class="fas fa-arrow-left"></i> Back to Subjects
        </a>
    </div>
</div>

<div class="row">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header">
                <h5>Subject Details</h5>
            </div>
            <div class="card-body">
                <?php echo form_open('exam_admin/create_subject'); ?>
                    <div class="mb-3">
                        <label for="name" class="form-label">Subject Name *</label>
                        <input type="text" class="form-control" id="name" name="name" value="<?php echo set_value('name'); ?>" required>
                        <?php echo form_error('name', '<div class="text-danger">', '</div>'); ?>
                    </div>
                    
                    <div class="mb-3">
                        <label for="description" class="form-label">Description *</label>
                        <textarea class="form-control" id="description" name="description" rows="4" required><?php echo set_value('description'); ?></textarea>
                        <?php echo form_error('description', '<div class="text-danger">', '</div>'); ?>
                    </div>
                    
                    <div class="d-grid">
                        <button type="submit" class="btn btn-primary">Create Subject</button>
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
                    <li>Enter a unique name for the subject</li>
                    <li>Provide a detailed description of the subject</li>
                    <li>Subjects will be used to organize exams</li>
                    <li>You can edit subject details later if needed</li>
                </ul>
            </div>
        </div>
    </div>
</div>