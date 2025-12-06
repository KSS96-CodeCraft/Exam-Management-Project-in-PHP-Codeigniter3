<div class="row">
    <div class="col-md-12">
        <h1>Edit Subject</h1>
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
                <?php echo form_open('exam_admin/edit_subject/' . $subject->id); ?>
                    <div class="mb-3">
                        <label for="name" class="form-label">Subject Name *</label>
                        <input type="text" class="form-control" id="name" name="name" value="<?php echo set_value('name', $subject->name); ?>" required>
                        <?php echo form_error('name', '<div class="text-danger">', '</div>'); ?>
                    </div>
                    
                    <div class="mb-3">
                        <label for="description" class="form-label">Description *</label>
                        <textarea class="form-control" id="description" name="description" rows="4" required><?php echo set_value('description', $subject->description); ?></textarea>
                        <?php echo form_error('description', '<div class="text-danger">', '</div>'); ?>
                    </div>
                    
                    <div class="d-grid">
                        <button type="submit" class="btn btn-primary">Update Subject</button>
                    </div>
                <?php echo form_close(); ?>
            </div>
        </div>
    </div>
    
    <div class="col-md-4">
        <div class="card">
            <div class="card-header">
                <h5>Subject Information</h5>
            </div>
            <div class="card-body">
                <ul class="list-group list-group-flush">
                    <li class="list-group-item">
                        <strong>ID:</strong> <?php echo $subject->id; ?>
                    </li>
                    <li class="list-group-item">
                        <strong>Created By:</strong> <?php echo isset($subject->creator_name) ? htmlspecialchars($subject->creator_name) : 'Unknown'; ?>
                    </li>
                    <li class="list-group-item">
                        <strong>Created At:</strong> <?php echo date('M j, Y H:i', strtotime($subject->created_at)); ?>
                    </li>
                    <li class="list-group-item">
                        <strong>Last Updated:</strong> <?php echo date('M j, Y H:i', strtotime($subject->updated_at)); ?>
                    </li>
                </ul>
            </div>
        </div>
    </div>
</div>