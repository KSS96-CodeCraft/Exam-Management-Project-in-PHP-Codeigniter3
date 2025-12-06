<div class="row">
    <div class="col-md-12">
        <h1>Edit Question</h1>
        <p class="lead">Editing question for exam: <?php echo htmlspecialchars($exam->name); ?></p>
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
                <?php echo form_open('exam_admin/edit_question/' . $question->id); ?>
                    <input type="hidden" name="question_id" value="<?php echo $question->id; ?>">
                    
                    <div class="mb-3">
                        <label for="question_type" class="form-label">Question Type *</label>
                        <select class="form-control" id="question_type" name="question_type" required>
                            <option value="text" <?php echo set_select('question_type', 'text', $question->question_type == 'text'); ?>>Text Question</option>
                            <option value="image" <?php echo set_select('question_type', 'image', $question->question_type == 'image'); ?>>Image Question</option>
                        </select>
                        <?php echo form_error('question_type', '<div class="text-danger">', '</div>'); ?>
                    </div>
                    
                    <div class="mb-3" id="text_question_field" style="<?php echo $question->question_type == 'image' ? 'display: none;' : ''; ?>">
                        <label for="question_text" class="form-label">Question Text *</label>
                        <textarea class="form-control" id="question_text" name="question_text" rows="3"><?php echo set_value('question_text', $question->question_text); ?></textarea>
                        <?php echo form_error('question_text', '<div class="text-danger">', '</div>'); ?>
                    </div>
                    
                    <div class="mb-3" id="image_question_field" style="<?php echo $question->question_type == 'text' ? 'display: none;' : ''; ?>">
                        <label for="question_image" class="form-label">Question Image URL *</label>
                        <input type="text" class="form-control" id="question_image" name="question_image" value="<?php echo set_value('question_image', $question->question_image); ?>">
                        <?php echo form_error('question_image', '<div class="text-danger">', '</div>'); ?>
                        <?php if (!empty($question->question_image)): ?>
                            <div class="mt-2">
                                <img src="<?php echo base_url($question->question_image); ?>" alt="Current Question Image" class="img-fluid" style="max-height: 200px;">
                            </div>
                        <?php endif; ?>
                        <small class="form-text text-muted">Enter the full URL to the question image</small>
                    </div>
                    
                    <div class="mb-3">
                        <label for="marks" class="form-label">Marks</label>
                        <input type="number" class="form-control" id="marks" name="marks" value="<?php echo set_value('marks', $question->marks); ?>" min="1">
                        <?php echo form_error('marks', '<div class="text-danger">', '</div>'); ?>
                    </div>
                    
                    <hr>
                    
                    <h5>Existing Options</h5>
                    <p>Edit the existing options below:</p>
                    
                    <div id="existing_options_container">
                        <?php foreach ($options as $index => $option): ?>
                            <div class="mb-3 option-row">
                                <div class="row">
                                    <div class="col-md-1">
                                        <div class="form-check mt-3">
                                            <input class="form-check-input" type="radio" name="is_correct" id="is_correct_<?php echo $option->id; ?>" value="<?php echo $option->id; ?>" <?php echo $option->is_correct ? 'checked' : ''; ?>>
                                            <label class="form-check-label" for="is_correct_<?php echo $option->id; ?>">Correct</label>
                                        </div>
                                    </div>
                                    <div class="col-md-11">
                                        <label for="options_<?php echo $option->id; ?>" class="form-label">Option <?php echo $index + 1; ?></label>
                                        <input type="hidden" name="option_id[<?php echo $index; ?>]" value="<?php echo $option->id; ?>">
                                        <div class="option-type-selector">
                                            <ul class="nav nav-tabs" id="optionTypeTab<?php echo $option->id; ?>" role="tablist">
                                                <li class="nav-item" role="presentation">
                                                    <button class="nav-link <?php echo empty($option->option_image) ? 'active' : ''; ?>" id="text-tab-<?php echo $option->id; ?>" data-bs-toggle="tab" data-bs-target="#text-option-<?php echo $option->id; ?>" type="button" role="tab">Text</button>
                                                </li>
                                                <li class="nav-item" role="presentation">
                                                    <button class="nav-link <?php echo !empty($option->option_image) ? 'active' : ''; ?>" id="image-tab-<?php echo $option->id; ?>" data-bs-toggle="tab" data-bs-target="#image-option-<?php echo $option->id; ?>" type="button" role="tab">Image</button>
                                                </li>
                                            </ul>
                                            <div class="tab-content mt-2">
                                                <div class="tab-pane fade <?php echo empty($option->option_image) ? 'show active' : ''; ?>" id="text-option-<?php echo $option->id; ?>" role="tabpanel">
                                                    <textarea class="form-control" id="options_<?php echo $option->id; ?>" name="options[<?php echo $option->id; ?>]" rows="2" placeholder="Enter option text"><?php echo set_value('options[' . $option->id . ']', $option->option_text); ?></textarea>
                                                </div>
                                                <div class="tab-pane fade <?php echo !empty($option->option_image) ? 'show active' : ''; ?>" id="image-option-<?php echo $option->id; ?>" role="tabpanel">
                                                    <input type="text" class="form-control" id="option_image_<?php echo $option->id; ?>" name="option_images[<?php echo $option->id; ?>]" placeholder="Enter image URL" value="<?php echo set_value('option_images[' . $option->id . ']', $option->option_image); ?>">
                                                    <?php if (!empty($option->option_image)): ?>
                                                        <div class="mt-2">
                                                            <img src="<?php echo base_url($option->option_image); ?>" alt="Current Option Image" class="img-fluid" style="max-height: 100px;">
                                                        </div>
                                                    <?php endif; ?>
                                                    <small class="form-text text-muted">Enter the full URL to the option image</small>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                    
                    <hr>
                    
                    <h5>Add New Options</h5>
                    <p>Add additional options if needed:</p>
                    
                    <div id="new_options_container">
                        <?php for ($i = 1; $i <= 2; $i++): ?>
                            <div class="mb-3 option-row">
                                <div class="row">
                                    <div class="col-md-1">
                                        <div class="form-check mt-3">
                                            <input class="form-check-input" type="radio" name="new_is_correct" id="new_is_correct_<?php echo $i; ?>" value="<?php echo $i; ?>" <?php echo set_radio('new_is_correct', $i); ?>>
                                            <label class="form-check-label" for="new_is_correct_<?php echo $i; ?>">Correct</label>
                                        </div>
                                    </div>
                                    <div class="col-md-11">
                                        <label for="new_options_<?php echo $i; ?>" class="form-label">New Option <?php echo $i; ?></label>
                                        <div class="option-type-selector">
                                            <ul class="nav nav-tabs" id="newOptionTypeTab<?php echo $i; ?>" role="tablist">
                                                <li class="nav-item" role="presentation">
                                                    <button class="nav-link active" id="new-text-tab-<?php echo $i; ?>" data-bs-toggle="tab" data-bs-target="#new-text-option-<?php echo $i; ?>" type="button" role="tab">Text</button>
                                                </li>
                                                <li class="nav-item" role="presentation">
                                                    <button class="nav-link" id="new-image-tab-<?php echo $i; ?>" data-bs-toggle="tab" data-bs-target="#new-image-option-<?php echo $i; ?>" type="button" role="tab">Image</button>
                                                </li>
                                            </ul>
                                            <div class="tab-content mt-2">
                                                <div class="tab-pane fade show active" id="new-text-option-<?php echo $i; ?>" role="tabpanel">
                                                    <textarea class="form-control" id="new_options_<?php echo $i; ?>" name="new_options[<?php echo $i; ?>]" rows="2" placeholder="Enter option text"></textarea>
                                                </div>
                                                <div class="tab-pane fade" id="new-image-option-<?php echo $i; ?>" role="tabpanel">
                                                    <input type="text" class="form-control" id="new_option_image_<?php echo $i; ?>" name="new_option_images[<?php echo $i; ?>]" placeholder="Enter image URL">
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
                        <button type="submit" class="btn btn-primary">Update Question</button>
                    </div>
                <?php echo form_close(); ?>
            </div>
        </div>
    </div>
    
    <div class="col-md-4">
        <div class="card">
            <div class="card-header">
                <h5>Question Information</h5>
            </div>
            <div class="card-body">
                <ul class="list-group list-group-flush">
                    <li class="list-group-item">
                        <strong>ID:</strong> <?php echo $question->id; ?>
                    </li>
                    <li class="list-group-item">
                        <strong>Created By:</strong> <?php echo htmlspecialchars($this->Exam_model->get_user($question->created_by)->full_name); ?>
                    </li>
                    <li class="list-group-item">
                        <strong>Created At:</strong> <?php echo date('M j, Y H:i', strtotime($question->created_at)); ?>
                    </li>
                    <li class="list-group-item">
                        <strong>Last Updated:</strong> <?php echo date('M j, Y H:i', strtotime($question->updated_at)); ?>
                    </li>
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
</script>