<div class="row">
    <div class="col-md-8">
        <h1><?php echo htmlspecialchars($exam->name); ?></h1>
        <div class="alert-info p-3">
            <p>
                <strong>Your Exam ID:</strong> <?php echo $result->exam_unique_id; ?> &nbsp;&nbsp; <b>|</b> &nbsp;&nbsp;

                <strong>Total Questions:</strong> <?php echo $exam->total_questions; ?>
            </p>
        </div>
    </div>

    <div class="col-md-4 p-3 d-flex align-items-center justify-content-end">
        <div class="alert-warning p-3" id="timerAlert">
            Time Remaining:
            <span id="timer" data-seconds="<?php echo $exam->duration_minutes; ?>">--:--</span>
        </div>
    </div>
</div>


<?php echo form_open('exam/submit_exam', array('id' => 'examForm')); ?>
<input type="hidden" name="result_id" value="<?php echo $result->id; ?>">

<div class="row">
    <div class="col-md-12">
        <?php $question_number = 1; ?>
        <?php foreach ($questions as $question): ?>
            <div class="card mb-4">
                <div class="card-header">
                    <h5>Question <?php echo $question_number++; ?></h5>
                </div>
                <div class="card-body">
                    <?php if ($question->question_type == 'image' && !empty($question->question_image)): ?>
                        <img src="<?php echo base_url($question->question_image); ?>" alt="Question Image" class="img-fluid mb-3">
                    <?php else: ?>
                        <p><?php echo htmlspecialchars($question->question_text); ?></p>
                    <?php endif; ?>

                    <input type="hidden" name="answers[<?php echo $question->id; ?>]" value="" id="answer_<?php echo $question->id; ?>">

                    <?php $options = $this->Exam_model->get_options($question->id); ?>
                    <?php if (!empty($options)): ?>
                        <div class="options-container">
                            <?php foreach ($options as $option): ?>
                                <div class="form-check mb-2">
                                    <input class="form-check-input option-radio" type="radio" name="option_<?php echo $question->id; ?>"
                                        id="option_<?php echo $question->id; ?>_<?php echo $option->id; ?>"
                                        data-question="<?php echo $question->id; ?>"
                                        data-option="<?php echo $option->id; ?>">
                                    <label class="form-check-label" for="option_<?php echo $question->id; ?>_<?php echo $option->id; ?>">
                                        <?php if (!empty($option->option_image)): ?>
                                            <img src="<?php echo base_url($option->option_image); ?>" alt="Option Image" class="img-fluid mb-2">
                                        <?php else: ?>
                                            <?php echo htmlspecialchars($option->option_text); ?>
                                        <?php endif; ?>
                                    </label>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</div>

<div class="row">
    <div class="col-md-12">
        <div class="d-grid gap-2">
            <button type="submit" class="btn btn-success btn-lg" id="submitBtn">Submit Exam</button>
        </div>
    </div>
</div>
<?php echo form_close(); ?>

<script>
    // Handle option selection
    $(document).ready(function() {
        $('.option-radio').on('change', function() {
            var questionId = $(this).data('question');
            var optionId = $(this).data('option');
            $('#answer_' + questionId).val(optionId);
        });

        // Handle form submission
        $('#examForm').on('submit', function(e) {
            if (!confirm('Are you sure you want to submit your exam?')) {
                e.preventDefault();
            }
        });
    });
</script>
<script>
    document.addEventListener("DOMContentLoaded", function() {

        // Load seconds from PHP (60 minutes → 3600 seconds)
        let totalSeconds = <?php echo intval($exam->duration_minutes * 60); ?>;

        let timerEl = document.getElementById("timer");
        let formEl = document.getElementById("examForm");

        // Show initial time immediately
        function renderTime(seconds) {
            let m = Math.floor(seconds / 60);
            let s = seconds % 60;

            timerEl.textContent =
                (m < 10 ? "0" : "") + m + ":" +
                (s < 10 ? "0" : "") + s;
        }

        renderTime(totalSeconds); // show starting time

        // Countdown function
        let countdown = setInterval(function() {
            totalSeconds--;

            renderTime(totalSeconds);

            // When time ends
            if (totalSeconds <= 0) {
                clearInterval(countdown);

                // Disable confirm() on auto-submit
                if (formEl) {
                    formEl.onsubmit = null;
                }

                alert("Time is up! Submitting your exam...");

                formEl.submit(); // auto-submit
            }
        }, 1000);

    });

    setInterval(() => {
        console.log("Alert exists:", document.getElementById("timerAlert"));
    }, 1000);
</script>