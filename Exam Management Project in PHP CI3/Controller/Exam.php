<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Exam extends CI_Controller
{


    public function __construct()
    {
        parent::__construct();
        $this->load->model('Exam_model');
        $this->load->helper(array('form', 'url'));
        $this->load->library('session');
        $this->load->library('form_validation');
    }

    public function dashboard()
    {
        // Check if user is logged in
        if (!$this->session->userdata('user_id')) {
            redirect('exam/login');
        }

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

        $data['pagetitle'] = 'Exam Dashboard';
        $this->load->view('exam/templates/header', $data);
        $this->load->view('exam/dashboard', $data);
        $this->load->view('exam/templates/footer');
    }

    public function login()
    {
        // If user is already logged in, redirect to dashboard
        if ($this->session->userdata('user_id')) {
            redirect('exam/dashboard');
        }

        $this->form_validation->set_rules('username', 'Username', 'required');
        $this->form_validation->set_rules('password', 'Password', 'required');

        if ($this->form_validation->run() === FALSE) {
            $data['pagetitle'] = 'Login';
            $this->load->view('exam/templates/header', $data);
            $this->load->view('exam/login');
            $this->load->view('exam/templates/footer');
        } else {
            $username = $this->input->post('username');
            $password = $this->input->post('password');

            $user = $this->Exam_model->authenticate_user($username, $password);

            if ($user) {
                // Set session data
                $session_data = array(
                    'user_id' => $user->id,
                    'username' => $user->username,
                    'full_name' => $user->full_name,
                    'role' => $user->role,
                    'logged_in' => TRUE
                );

                $this->session->set_userdata($session_data);
                redirect('exam/dashboard');
            } else {
                $this->session->set_flashdata('error', 'Invalid username or password');
                redirect('exam/login');
            }
        }
    }

    public function register()
    {
        // If user is already logged in, redirect to dashboard
        if ($this->session->userdata('user_id')) {
            redirect('exam/dashboard');
        }

        $this->form_validation->set_rules('full_name', 'Full Name', 'required');
        $this->form_validation->set_rules('username', 'Username', 'required|is_unique[exam_users.username]');
        $this->form_validation->set_rules('email', 'Email', 'required|valid_email|is_unique[exam_users.email]');
        $this->form_validation->set_rules('password', 'Password', 'required|min_length[6]');
        $this->form_validation->set_rules('confirm_password', 'Confirm Password', 'required|matches[password]');

        if ($this->form_validation->run() === FALSE) {
            $data['pagetitle'] = 'Register';
            $this->load->view('exam/templates/header', $data);
            $this->load->view('exam/register');
            $this->load->view('exam/templates/footer');
        } else {
            $data = array(
                'full_name' => $this->input->post('full_name'),
                'username' => $this->input->post('username'),
                'email' => $this->input->post('email'),
                'password' => password_hash($this->input->post('password'), PASSWORD_DEFAULT),
                'role' => 'user'
            );
            $user_id = $this->Exam_model->insert_data('exam_users', $data);
            if ($user_id) {
                $this->session->set_flashdata('success', 'Registration successful. Please login.');
                redirect('exam/login');
            } else {
                $this->session->set_flashdata('error', 'Registration failed. Please try again.');
                redirect('exam/register');
            }
        }
    }

    public function logout()
    {
        $this->session->unset_userdata('user_id');
        $this->session->unset_userdata('username');
        $this->session->unset_userdata('full_name');
        $this->session->unset_userdata('role');
        $this->session->unset_userdata('logged_in');
        $this->session->sess_destroy();
        redirect('exam/login');
    }

    public function subjects($subject_id = null)
    {
        // Check if user is logged in
        if (!$this->session->userdata('user_id')) {
            redirect('exam/login');
        }

        if ($subject_id) {
            // Show exams for a specific subject
            $data['subject'] = $this->Exam_model->get_row('exam_subjects', ['id' => $subject_id]);
            if (!$data['subject']) {
                show_404();
            }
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
                true, // date filter ON (same as get_exams)
                $order_by
            );

            $data['pagetitle'] = $data['subject']->name . ' Exams';
            $this->load->view('exam/templates/header', $data);
            $this->load->view('exam/exams', $data);
            $this->load->view('exam/templates/footer');
        } else {
            // Show all subjects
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

            $data['pagetitle'] = 'Subjects';
            $this->load->view('exam/templates/header', $data);
            $this->load->view('exam/subjects', $data);
            $this->load->view('exam/templates/footer');
        }
    }

    public function start_exam($exam_id)
    {
        // Check if user is logged in
        if (!$this->session->userdata('user_id')) {
            redirect('exam/login');
        }

        $exam = $this->Exam_model->get_exam($exam_id);
        if (!$exam) {
            show_404();
        }

        // Check if exam is active
        $current_time = date('Y-m-d H:i:s');
        if ($current_time < $exam->start_date || $current_time > $exam->end_date) {
            $this->session->set_flashdata('error', 'This exam is not currently available.');
            redirect('exam/subjects/' . $exam->subject_id);
        }

        // Get questions for the exam (limited to total_questions)
        $questions = $this->Exam_model->get_random_questions($exam_id, $exam->total_questions);

        // Create a new exam result record
        $unique_id = uniqid('EXAM_');
        $result_data = array(
            'exam_id' => $exam_id,
            'user_id' => $this->session->userdata('user_id'),
            'exam_unique_id' => $unique_id,
            'total_questions' => count($questions),
            'answered_questions' => 0,
            'correct_answers' => 0,
            'score' => 0,
            'time_taken' => 0,
            'started_at' => date('Y-m-d H:i:s'),
            'completed_at' => null,
            'status' => 'in_progress'
        );

        $result_id = $this->Exam_model->insert_data('exam_results', $result_data);

        if (!$result_id) {
            $this->session->set_flashdata('error', 'Failed to start exam. Please try again.');
            redirect('exam/subjects/' . $exam->subject_id);
        }

        // Get the created result
        $result = $this->Exam_model->get_row('exam_results', ['id' => $result_id]);

        $data['exam'] = $exam;
        $data['questions'] = $questions;
        $data['result'] = $result;
        $data['pagetitle'] = 'Exam: ' . $exam->name;

        $this->load->view('exam/templates/header', $data);
        $this->load->view('exam/exam_start', $data);
        $this->load->view('exam/templates/footer');
    }

    public function submit_exam()
    {
        // Check if user is logged in
        if (!$this->session->userdata('user_id')) {
            redirect('exam/login');
        }

        $result_id = $this->input->post('result_id');
        $result = $this->Exam_model->get_row('exam_results', ['id' => $result_id]);

        if (!$result || $result->user_id != $this->session->userdata('user_id')) {
            show_404();
        }

        // Update result with completion time
        $completed_at = date('Y-m-d H:i:s');
        $started_at = new DateTime($result->started_at);
        $completed_at_obj = new DateTime($completed_at);
        $time_taken = $completed_at_obj->getTimestamp() - $started_at->getTimestamp();

        // Calculate score
        $total_questions = $result->total_questions;
        $correct_answers = 0;

        // Process each question answer
        $answers = $this->input->post('answers');
        if ($answers) {
            foreach ($answers as $question_id => $option_id) {
                // Skip empty answers
                if (empty($option_id)) {
                    continue;
                }

                // Get the correct option for this question
                $correct_option = $this->Exam_model->get_row('exam_options', ['question_id' => $question_id, 'is_correct' => 1]);

                $is_correct = 0;
                if ($correct_option && $correct_option->id === (int)$option_id) {
                    $correct_answers++;
                    $is_correct = 1;
                }

                // Save the answer
                $answer_data = array(
                    'result_id' => $result_id,
                    'question_id' => $question_id,
                    'selected_option_id' => $option_id,
                    'is_correct' => $is_correct
                );
                $this->Exam_model->insert_data('exam_answers', $answer_data);
            }
        }

        // Calculate score percentage
        $score = ($total_questions > 0) ? round(($correct_answers / $total_questions) * 100, 2) : 0;

        // Update result
        $update_data = array(
            'answered_questions' => count($answers ?? []),
            'correct_answers' => $correct_answers,
            'score' => $score,
            'time_taken' => $time_taken,
            'completed_at' => $completed_at,
            'status' => 'completed'
        );

        $this->Exam_model->update_result($result_id, $update_data);

        // Redirect to results page
        redirect('exam/results/' . $result->exam_unique_id);
    }

    public function results($unique_id = null)
    {
        // Check if user is logged in
        if (!$this->session->userdata('user_id')) {
            redirect('exam/login');
        }

        if ($unique_id) {
            // Show specific result
            $result = $this->Exam_model->get_result_by_unique_id($unique_id);
            if (!$result || $result->user_id != $this->session->userdata('user_id')) {
                show_404();
            }

            $exam = $this->Exam_model->get_exam($result->exam_id);
            $answers = $this->Exam_model->get_answers($result->id);

            $data['result'] = $result;
            $data['exam'] = $exam;
            $data['answers'] = $answers;
            $data['pagetitle'] = 'Exam Results';

            $this->load->view('exam/templates/header', $data);
            $this->load->view('exam/result_detail', $data);
            $this->load->view('exam/templates/footer');
        } else {
            // Show user's results
            $user_id = $this->session->userdata('user_id');
            $data['results'] = $this->Exam_model->get_user_results($user_id);
            $data['pagetitle'] = 'My Exam Results';

            $this->load->view('exam/templates/header', $data);
            $this->load->view('exam/results', $data);
            $this->load->view('exam/templates/footer');
        }
    }

    public function search_result()
    {
        $unique_id = $this->input->post('exam_id');

        if (!$unique_id) {
            $this->session->set_flashdata('error', 'Please enter an exam ID.');
            redirect('exam/dashboard');
        }

        $result = $this->Exam_model->get_result_by_unique_id($unique_id);

        if (!$result) {
            $this->session->set_flashdata('error', 'No exam found with that ID.');
            redirect('exam/dashboard');
        }

        // If user is not the owner of the result and is not admin, deny access
        if ($result->user_id != $this->session->userdata('user_id') && $this->session->userdata('role') != 'admin') {
            $this->session->set_flashdata('error', 'You do not have permission to view this result.');
            redirect('exam/dashboard');
        }

        redirect('exam/results/' . $unique_id);
    }
}
