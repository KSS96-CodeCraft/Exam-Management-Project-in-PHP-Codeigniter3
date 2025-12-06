<div class="row">
    <div class="col-md-12">
        <h1>Add New Question</h1>
        <p class="lead">Adding question to exam: <?php echo htmlspecialchars($exam->name); ?></p>
        <a href="<?php echo base_url('exam_admin/questions/' . $exam->id); ?>" class="btn btn-secondary mb-3">
            <i class="fas fa-arrow-left"></i> Back to Questions
        </a>
    </div>
</div>

<div class="row">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header">
                <h5>Question Details</h5>
            </div>
            <div class="card-body">
                <?php echo form_open('exam_admin/create_question/' . $exam->id); ?>
                    <div class="mb-3">
                        <label for="question_type" class="form-label">Question Type *</label>
                        <select class="form-control" id="question_type" name="question_type" required>
                            <option value="text" <?php echo set_select('question_type', 'text', TRUE); ?>>Text Question</option>
                            <option value="image" <?php echo set_select('question_type', 'image'); ?>>Image Question</option>
                        </select>
                        <?php echo form_error('question_type', '<div class="text-danger">', '</div>'); ?>
                    </div>
                    
                    <div class="mb-3" id="text_question_field">
                        <label for="question_text" class="form-label">Question Text *</label>
                        <textarea class="form-control" id="question_text" name="question_text" rows="3"><?php echo set_value('question_text'); ?></textarea>
                        <?php echo form_error('question_text', '<div class="text-danger">', '</div>'); ?>
                    </div>
                    
                    <div class="mb-3" id="image_question_field" style="display: none;">
                        <label for="question_image" class="form-label">Question Image URL *</label>
                        <input type="text" class="form-control" id="question_image" name="question_image" value="<?php echo set_value('question_image'); ?>">
                        <?php echo form_error('question_image', '<div class="text-danger">', '</div>'); ?>
                        <small class="form-text text-muted">Enter the full URL to the question image</small>
                    </div>
                    
                    <div class="mb-3">
                        <label for="marks" class="form-label">Marks</label>
                        <input type="number" class="form-control" id="marks" name="marks" value="<?php echo set_value('marks', 1); ?>" min="1">
                        <?php echo form_error('marks', '<div class="text-danger">', '</div>'); ?>
                    </div>
                    
                    <hr>
                    
                    <h5>Options</h5>
                    <p>Add at least two options and mark the correct one.</p>
                    
                    <div id="options_container">
                        <?php for ($i = 1; $i <= 4; $i++): ?>
                            <div class="mb-3 option-row">
                                <div class="row">
                                    <div class="col-md-1">
                                        <div class="form-check mt-3">
                                            <input class="form-check-input" type="radio" name="is_correct" id="is_correct_<?php echo $i; ?>" value="<?php echo $i; ?>" <?php echo set_radio('is_correct', $i); ?>>
                                            <label class="form-check-label" for="is_correct_<?php echo $i; ?>">Correct</label>
                                        </div>
                                    </div>
                                    <div class="col-md-11">
                                        <label for="options_<?php echo $i; ?>" class="form-label">Option <?php echo $i; ?></label>
                                        <div class="option-type-selector">
                                            <ul class="nav nav-tabs" id="optionTypeTab<?php echo $i; ?>" role="tablist">
                                                <li class="nav-item" role="presentation">
                                                    <button class="nav-link active" id="text-tab-<?php echo $i; ?>" data-bs-toggle="tab" data-bs-target="#text-option-<?php echo $i; ?>" type="button" role="tab">Text</button>
                                                </li>
                                                <li class="nav-item" role="presentation">
                                                    <button class="nav-link" id="image-tab-<?php echo $i; ?>" data-bs-toggle="tab" data-bs-target="#image-option-<?php echo $i; ?>" type="button" role="tab">Image</button>
                                                </li>
                                            </ul>
                                            <div class="tab-content mt-2">
                                                <div class="tab-pane fade show active" id="text-option-<?php echo $i; ?>" role="tabpanel">
                                                    <textarea class="form-control" id="options_<?php echo $i; ?>" name="options[<?php echo $i; ?>]" rows="2" placeholder="Enter option text"><?php echo set_value('options[' . $i . ']'); ?></textarea>
                                                </div>
                                                <div class="tab-pane fade" id="image-option-<?php echo $i; ?>" role="tabpanel">
                                                    <input type="text" class="form-control" id="option_image_<?php echo $i; ?>" name="option_images[<?php echo $i; ?>]" placeholder="Enter image URL" value="<?php echo set_value('option_images[' . $i . ']'); ?>">
                                                    <small class="form-text text-muted">Enter the full URL to the option image</small>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        <?php endfor; ?>
                    </div>
                    
                    <div class="d-grid">
                        <button type="submit" class="btn btn-primary">Add Question</button>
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
                    <li>Select the question type (text or image)</li>
                    <li>For text questions, enter the question text</li>
                    <li>For image questions, enter the image URL</li>
                    <li>Add at least two options</li>
                    <li>Mark one option as correct</li>
                    <li>Options can be text or images</li>
                    <li>Each question carries the specified marks</li>
                </ul>
            </div>
        </div>
    </div>
</div>

<script>
    // Toggle between text and image question fields
    document.getElementById('question_type').addEventListener('change', function() {
        if (this.value === 'text') {
            document.getElementById('text_question_field').style.display = 'block';
            document.getElementById('image_question_field').style.display = 'none';
        } else {
            document.getElementById('text_question_field').style.display = 'none';
            document.getElementById('image_question_field').style.display = 'block';
        }
    });
    
    // Initialize based on default selection
    window.addEventListener('DOMContentLoaded', function() {
        if (document.getElementById('question_type').value === 'image') {
            document.getElementById('text_question_field').style.display = 'none';
            document.getElementById('image_question_field').style.display = 'block';
        }
    });
</script>