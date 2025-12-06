<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Exam_admin extends CI_Controller
{

    public function __construct()
    {
        parent::__construct();
        $this->load->model('Exam_model');
        $this->load->helper(array('form', 'url'));
        $this->load->library('session');
        $this->load->library('form_validation');
    }

    private function check_admin_access()
    {
        // Check if user is logged in and is admin
        if (!$this->session->userdata('user_id') || $this->session->userdata('role') != 'admin') {
            redirect('exam/login');
        }
    }

    public function adminpanel()
    {
        $this->check_admin_access();

        // $data['subjects'] = $this->Exam_model->get_subjects();
        $columns = 'exam_subjects.*, exam_users.full_name as creator_name';

        $joins = [
            [
                'table' => 'exam_users',
                'condition' => 'exam_users.id = exam_subjects.created_by',
                'type' => '' // INNER JOIN by default
            ]
        ];

        $where = ['exam_subjects.is_active' => 1];

        $order_by = ['column' => 'exam_subjects.name', 'direction' => 'ASC'];

        $data['subjects'] = $this->Exam_model->get_records('exam_subjects', $columns, $joins, $where, $order_by);

        $data['pagetitle'] = 'Admin Dashboard';
        $this->load->view('exam/admin/templates/header', $data);
        $this->load->view('exam/admin/dashboard', $data);
        $this->load->view('exam/admin/templates/footer');
    }

    // Subject management
    public function subjects()
    {
        $this->check_admin_access();
        log_message('info', 'Admin accessed subjects management page.');

        // Fetch subjects
        // $data['subjects'] = $this->Exam_model->get_subjects();
        $columns = 'exam_subjects.*, exam_users.full_name as creator_name';

        $joins = [
            [
                'table' => 'exam_users',
                'condition' => 'exam_users.id = exam_subjects.created_by',
                'type' => '' // INNER JOIN by default
            ]
        ];

        $where = ['exam_subjects.is_active' => 1];

        $order_by = ['column' => 'exam_subjects.name', 'direction' => 'ASC'];

        $data['subjects'] = $this->Exam_model->get_records('exam_subjects', $columns, $joins, $where, $order_by);


        // Log number of subjects & preview data
        log_message('debug', 'Fetched subjects count: ' . count($data['subjects']));
        log_message('debug', 'Subjects data: ' . json_encode($data['subjects']));

        $data['pagetitle'] = 'Manage Subjects';

        // Log before loading views
        log_message('debug', 'Loading subjects management views.');

        $this->load->view('exam/admin/templates/header', $data);
        $this->load->view('exam/admin/subjects', $data);
        $this->load->view('exam/admin/templates/footer');

        log_message('info', 'Subjects management page rendered successfully.');
    }

    public function create_subject()
    {
        $this->check_admin_access();

        $this->form_validation->set_rules('name', 'Subject Name', 'required');
        $this->form_validation->set_rules('description', 'Description', 'required');

        if ($this->form_validation->run() === FALSE) {
            $data['pagetitle'] = 'Create Subject';
            $this->load->view('exam/admin/templates/header', $data);
            $this->load->view('exam/admin/create_subject', $data);
            $this->load->view('exam/admin/templates/footer');
        } else {
            $data = array(
                'name'        => $this->input->post('name'),
                'description' => $this->input->post('description'),
                'created_by'  => $this->session->userdata('user_id')
            );
            $sub_id = $this->Exam_model->insert_data('exam_subjects', $data);
            if ($sub_id) {
                $this->session->set_flashdata('success', 'Subject created successfully.');
                redirect('exam_admin/subjects');
            } else {
                $this->session->set_flashdata('error', 'Failed to create subject.');
                redirect('exam_admin/create_subject');
            }
        }
    }


    public function edit_subject($id)
    {
        $this->check_admin_access();

        $data['subject'] = $this->Exam_model->get_row('exam_subjects', ['id' => $id]);
        if (!$data['subject']) {
            show_404();
        }

        $this->form_validation->set_rules('name', 'Subject Name', 'required');
        $this->form_validation->set_rules('description', 'Description', 'required');

        if ($this->form_validation->run() === FALSE) {
            $data['pagetitle'] = 'Edit Subject';
            $this->load->view('exam/admin/templates/header', $data);
            $this->load->view('exam/admin/edit_subject', $data);
            $this->load->view('exam/admin/templates/footer');
        } else {
            $update_data = array(
                'name' => $this->input->post('name'),
                'description' => $this->input->post('description')
            );

            if ($this->Exam_model->update_subject($id, $update_data)) {
                $this->session->set_flashdata('success', 'Subject updated successfully.');
                redirect('exam_admin/subjects');
            } else {
                $this->session->set_flashdata('error', 'Failed to update subject.');
                redirect('exam_admin/edit_subject/' . $id);
            }
        }
    }

    public function delete_subject($id)
    {
        $this->check_admin_access();

        if ($this->Exam_model->delete_subject($id)) {
            $this->session->set_flashdata('success', 'Subject deleted successfully.');
        } else {
            $this->session->set_flashdata('error', 'Failed to delete subject.');
        }

        redirect('exam_admin/subjects');
    }

    // Exam management
    public function exams($subject_id = null)
    {
        $this->check_admin_access();

        if ($subject_id) {
            $data['subject'] = $this->Exam_model->get_row('exam_subjects', ['id' => $subject_id]);
            $columns = 'exam_exams.*, exam_subjects.name as subject_name, exam_users.full_name as creator_name';

            $joins = [
                ['table' => 'exam_subjects', 'condition' => 'exam_subjects.id = exam_exams.subject_id'],
                ['table' => 'exam_users', 'condition' => 'exam_users.id = exam_exams.created_by']
            ];

            $where = ['exam_exams.is_active' => 1];

            $optional_where = [];
            if ($subject_id) {
                $optional_where = ['exam_exams.subject_id' => $subject_id];
            }

            $order_by = ['column' => 'exam_exams.name', 'direction' => 'ASC'];

            $data['exams'] = $this->Exam_model->get_records_advanced(
                'exam_exams',
                $columns,
                $joins,
                $where,
                $optional_where,
                false, // ❌ date filter OFF (admin sees all)
                $order_by
            );
            // Use get_all_exams for admin
            $data['pagetitle'] = 'Exams for ' . $data['subject']->name;
            $this->load->view('exam/admin/templates/header', $data);
            $this->load->view('exam/admin/exams', $data);
            $this->load->view('exam/admin/templates/footer');
        } else {
            // Show all exams grouped by subject
            // $subjects = $this->Exam_model->get_subjects();
            $columns = 'exam_subjects.*, exam_users.full_name as creator_name';

            $joins = [
                [
                    'table' => 'exam_users',
                    'condition' => 'exam_users.id = exam_subjects.created_by',
                    'type' => '' // INNER JOIN by default
                ]
            ];

            $where = ['exam_subjects.is_active' => 1];

            $order_by = ['column' => 'exam_subjects.name', 'direction' => 'ASC'];

            $subjects = $this->Exam_model->get_records('exam_subjects', $columns, $joins, $where, $order_by);

            $data['subjects_exams'] = array();

            foreach ($subjects as $subject) {
                $exams = $this->Exam_model->get_all_exams($subject->id); // Use get_all_exams for admin
                $data['subjects_exams'][] = array(
                    'subject' => $subject,
                    'exams' => $exams
                );
            }

            $data['pagetitle'] = 'Manage Exams';
            $this->load->view('exam/admin/templates/header', $data);
            $this->load->view('exam/admin/all_exams', $data);
            $this->load->view('exam/admin/templates/footer');
        }
    }

    public function create_exam($subject_id)
    {
        $this->check_admin_access();

        $data['subject'] = $this->Exam_model->get_row('exam_subjects', ['id' => $subject_id]);
        if (!$data['subject']) {
            show_404();
        }

        $this->form_validation->set_rules('name', 'Exam Name', 'required');
        $this->form_validation->set_rules('description', 'Description', 'required');
        $this->form_validation->set_rules('duration_minutes', 'Duration', 'required|numeric');
        $this->form_validation->set_rules('total_questions', 'Total Questions', 'required|numeric');
        $this->form_validation->set_rules('start_date', 'Start Date', 'required');
        $this->form_validation->set_rules('end_date', 'End Date', 'required');

        if ($this->form_validation->run() === FALSE) {
            $data['pagetitle'] = 'Create Exam';
            $this->load->view('exam/admin/templates/header', $data);
            $this->load->view('exam/admin/create_exam', $data);
            $this->load->view('exam/admin/templates/footer');
        } else {
            $data = array(
                'subject_id' => $subject_id,
                'name' => $this->input->post('name'),
                'description' => $this->input->post('description'),
                'duration_minutes' => $this->input->post('duration_minutes'),
                'total_questions' => $this->input->post('total_questions'),
                'start_date' => $this->input->post('start_date'),
                'end_date' => $this->input->post('end_date'),
                'created_by' => $this->session->userdata('user_id')
            );
            $exam_id = $this->Exam_model->insert_data('exam_exams', $data);
            if ($exam_id) {
                $this->session->set_flashdata('success', 'Exam created successfully.');
                redirect('exam_admin/exams/' . $subject_id);
            } else {
                $this->session->set_flashdata('error', 'Failed to create exam.');
                redirect('exam_admin/create_exam/' . $subject_id);
            }
        }
    }

    public function edit_exam($id)
    {
        $this->check_admin_access();

        $select = 'exam_exams.*, exam_subjects.name as subject_name, exam_users.full_name as creator_name';

        $from = 'exam_exams';

        $joins = [
            ['exam_subjects', 'exam_subjects.id = exam_exams.subject_id', 'inner'],
            ['exam_users', 'exam_users.id = exam_exams.created_by', 'inner'],
        ];

        $where = ['exam_exams.id' => $id];

        $data['exam'] = $this->Exam_model->get_record_result($from, $select, $where, $joins, null, 'row');

        if (!$data['exam']) {
            show_404();
        }

        $data['subject'] = $this->Exam_model->get_row('exam_subjects', [$data['exam']->subject_id]);

        $this->form_validation->set_rules('name', 'Exam Name', 'required');
        $this->form_validation->set_rules('description', 'Description', 'required');
        $this->form_validation->set_rules('duration_minutes', 'Duration', 'required|numeric');
        $this->form_validation->set_rules('total_questions', 'Total Questions', 'required|numeric');
        $this->form_validation->set_rules('start_date', 'Start Date', 'required');
        $this->form_validation->set_rules('end_date', 'End Date', 'required');

        if ($this->form_validation->run() === FALSE) {
            $data['pagetitle'] = 'Edit Exam';
            $this->load->view('exam/admin/templates/header', $data);
            $this->load->view('exam/admin/edit_exam', $data);
            $this->load->view('exam/admin/templates/footer');
        } else {
            $update_data = array(
                'name' => $this->input->post('name'),
                'description' => $this->input->post('description'),
                'duration_minutes' => $this->input->post('duration_minutes'),
                'total_questions' => $this->input->post('total_questions'),
                'start_date' => $this->input->post('start_date'),
                'end_date' => $this->input->post('end_date')
            );

            if ($this->Exam_model->update_exam($id, $update_data)) {
                $this->session->set_flashdata('success', 'Exam updated successfully.');
                redirect('exam_admin/exams/' . $data['exam']->subject_id);
            } else {
                $this->session->set_flashdata('error', 'Failed to update exam.');
                redirect('exam_admin/edit_exam/' . $id);
            }
        }
    }

    public function delete_exam($id)
    {
        $this->check_admin_access();

        $exam = $this->Exam_model->get_exam($id);
        if (!$exam) {
            show_404();
        }

        if ($this->Exam_model->delete_exam($id)) {
            $this->session->set_flashdata('success', 'Exam deleted successfully.');
        } else {
            $this->session->set_flashdata('error', 'Failed to delete exam.');
        }

        redirect('exam_admin/exams/' . $exam->subject_id);
    }

    // Question management
    public function questions($exam_id)
    {
        $this->check_admin_access();

        $data['exam'] = $this->Exam_model->get_exam($exam_id);
        if (!$data['exam']) {
            show_404();
        }

        $data['questions'] = $this->Exam_model->get_questions($exam_id);
        $question_id = $data['questions'][0]->id;
        $data['correct_option'] = $this->Exam_model->get_row('exam_options', ['question_id' => $question_id, 'is_correct' => 1]);
        $data['pagetitle'] = 'Questions for ' . $data['exam']->name;
        $this->load->view('exam/admin/templates/header', $data);
        $this->load->view('exam/admin/questions', $data);
        $this->load->view('exam/admin/templates/footer');
    }

    public function create_question($exam_id)
    {
        $this->check_admin_access();

        $data['exam'] = $this->Exam_model->get_exam($exam_id);
        if (!$data['exam']) {
            show_404();
        }

        $this->form_validation->set_rules('question_text', 'Question Text', 'required');
        $this->form_validation->set_rules('question_type', 'Question Type', 'required');

        if ($this->form_validation->run() === FALSE) {
            $data['pagetitle'] = 'Create Question';
            $this->load->view('exam/admin/templates/header', $data);
            $this->load->view('exam/admin/create_question', $data);
            $this->load->view('exam/admin/templates/footer');
        } else {
            $question_data = array(
                'exam_id' => $exam_id,
                'question_text' => $this->input->post('question_text'),
                'question_type' => $this->input->post('question_type'),
                'question_image' => $this->input->post('question_image'),
                'marks' => $this->input->post('marks') ? $this->input->post('marks') : 1,
                'created_by' => $this->session->userdata('user_id')
            );

            $question_id = $this->Exam_model->insert_data('exam_questions', $question_data);

            if ($question_id) {
                // Process options
                $options = $this->input->post('options');
                if ($options) {
                    // Get the correct option index from the radio button
                    $correct_option_index = $this->input->post('is_correct');

                    foreach ($options as $index => $option_text) {
                        if (!empty($option_text)) {
                            $option_data = array(
                                'question_id' => $question_id,
                                'option_text' => $option_text,
                                'is_correct' => ($correct_option_index == $index) ? 1 : 0
                            );
                            $this->Exam_model->insert_data('exam_options', $option_data);
                        }
                    }
                }

                $this->session->set_flashdata('success', 'Question created successfully.');
                redirect('exam_admin/questions/' . $exam_id);
            } else {
                $this->session->set_flashdata('error', 'Failed to create question. Please try again.');
                redirect('exam_admin/create_question/' . $exam_id);
            }
        }
    }

    public function edit_question($id)
    {
        $this->check_admin_access();

        $data['question'] = $this->Exam_model->get_row('exam_questions', ['id' => $id]);
        if (!$data['question']) {
            show_404();
        }

        $data['exam'] = $this->Exam_model->get_exam($data['question']->exam_id);
        $data['options'] = $this->Exam_model->get_options($id);

        $this->form_validation->set_rules('question_text', 'Question Text', 'required');
        $this->form_validation->set_rules('question_type', 'Question Type', 'required');

        if ($this->form_validation->run() === FALSE) {
            $data['pagetitle'] = 'Edit Question';
            $this->load->view('exam/admin/templates/header', $data);
            $this->load->view('exam/admin/edit_question', $data);
            $this->load->view('exam/admin/templates/footer');
        } else {
            $question_data = array(
                'question_text' => $this->input->post('question_text'),
                'question_type' => $this->input->post('question_type'),
                'question_image' => $this->input->post('question_image'),
                'marks' => $this->input->post('marks') ? $this->input->post('marks') : 1
            );

            if ($this->Exam_model->update_question($id, $question_data)) {
                // Update existing options
                $option_ids = $this->input->post('option_id');
                $options = $this->input->post('options');

                if ($option_ids && $options) {
                    // Get the correct option ID from the radio button
                    $correct_option_id = $this->input->post('is_correct');

                    foreach ($option_ids as $index => $option_id) {
                        if (isset($options[$option_id]) && !empty($options[$option_id])) {
                            $option_data = array(
                                'option_text' => $options[$option_id],
                                'is_correct' => ($correct_option_id == $option_id) ? 1 : 0
                            );
                            $this->Exam_model->update_option($option_id, $option_data);
                        }
                    }
                }

                // Add new options
                $new_options = $this->input->post('new_options');
                $new_is_correct = $this->input->post('new_is_correct');

                if ($new_options) {
                    foreach ($new_options as $index => $option_text) {
                        if (!empty($option_text)) {
                            $option_data = array(
                                'question_id' => $id,
                                'option_text' => $option_text,
                                'is_correct' => ($new_is_correct == $index) ? 1 : 0
                            );
                            $this->Exam_model->insert_data('exam_options', $option_data);
                        }
                    }
                }

                $this->session->set_flashdata('success', 'Question updated successfully.');
                redirect('exam_admin/questions/' . $data['question']->exam_id);
            } else {
                $this->session->set_flashdata('error', 'Failed to update question.');
                redirect('exam_admin/edit_question/' . $id);
            }
        }
    }

    public function delete_question($id)
    {
        $this->check_admin_access();

        $question = $this->Exam_model->get_row('exam_questions', ['id' => $id]);
        if (!$question) {
            show_404();
        }

        if ($this->Exam_model->delete_question($id)) {
            $this->session->set_flashdata('success', 'Question deleted successfully.');
        } else {
            $this->session->set_flashdata('error', 'Failed to delete question.');
        }

        redirect('exam_admin/questions/' . $question->exam_id);
    }
}
