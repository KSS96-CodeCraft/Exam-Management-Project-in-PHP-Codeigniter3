<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Exam_model extends CI_Model
{

    public function __construct()
    {
        parent::__construct();
        $this->load->database();
    }

    public function insert_data($table, $data)
    {
        $this->db->insert($table, $data);
        $insert_id = $this->db->insert_id();
        return $insert_id;
    }
    public function get_specific_columns($table_name, $columns, $where_condition = null)
    {
        $this->db->select($columns);
        $this->db->from($table_name);

        if ($where_condition) {
            $this->db->where($where_condition);
        }

        $query = $this->db->get();
        return $query->result_array();
    }
    // User functions
    public function get_specific_row($table_name, $columns, $where_condition = null)
    {
        $this->db->select($columns);
        $this->db->from($table_name);

        if ($where_condition) {
            $this->db->where($where_condition);
        }

        $query = $this->db->get();
        return $query->row_array(); // return only one row
    }
    public function get_row($table, $where, $columns = '*')
    {
        $this->db->select($columns);
        $this->db->from($table);
        $this->db->where($where);
        $query = $this->db->get();
        return $query->row(); // returns a single row as an object
    }
    public function get_records($table, $columns = '*', $joins = [], $where = [], $order_by = [])
    {
        $this->db->select($columns);
        $this->db->from($table);

        // Apply joins
        if (!empty($joins)) {
            foreach ($joins as $join) {
                // $join = ['table' => 'other_table', 'condition' => 'table.id = other_table.table_id', 'type' => 'left']
                $type = isset($join['type']) ? $join['type'] : ''; // optional join type
                $this->db->join($join['table'], $join['condition'], $type);
            }
        }

        // Apply where condition
        if (!empty($where)) {
            $this->db->where($where);
        }

        // Apply order by
        if (!empty($order_by)) {
            $this->db->order_by($order_by['column'], $order_by['direction']);
        }

        return $this->db->get()->result(); // always return multiple rows as objects
    }
    public function get_records_advanced($table, $columns = '*', $joins = [], $where = [], $optional_where = [], $date_filter = false, $order_by = [])
    {
        $this->db->select($columns);
        $this->db->from($table);

        // JOINS
        if (!empty($joins)) {
            foreach ($joins as $join) {
                $type = isset($join['type']) ? $join['type'] : '';
                $this->db->join($join['table'], $join['condition'], $type);
            }
        }

        // REQUIRED WHERE CONDITIONS
        if (!empty($where)) {
            $this->db->where($where);
        }

        // OPTIONAL WHERE (like subject_id)
        if (!empty($optional_where)) {
            $this->db->where($optional_where);
        }

        // DATE FILTER (for regular users)
        if ($date_filter) {
            $current_time = date('Y-m-d H:i:s');
            $this->db->where("{$table}.start_date <=", $current_time);
            $this->db->where("{$table}.end_date >=", $current_time);
        }

        // ORDER BY
        if (!empty($order_by)) {
            $this->db->order_by($order_by['column'], $order_by['direction']);
        }

        return $this->db->get()->result();
    }
    public function get_record_result($table, $select = '*', $where = [], $joins = [], $order = null, $single = false)
    {
        $this->db->select($select);
        $this->db->from($table);

        if (!empty($joins)) {
            foreach ($joins as $join) {
                $this->db->join($join[0], $join[1], isset($join[2]) ? $join[2] : 'inner');
            }
        }

        if (!empty($where)) {
            $this->db->where($where);
        }

        if (!empty($order)) {
            $this->db->order_by($order[0], $order[1]);
        }

        return $single ? $this->db->get()->row() : $this->db->get()->result();
    }

    public function get_user($user_id)
    {
        return $this->db->get_where('exam_users', array('id' => $user_id))->row();
    }

    public function get_user_by_email($email)
    {
        return $this->db->get_where('exam_users', array('email' => $email))->row();
    }

    public function get_user_by_username($username)
    {
        return $this->db->get_where('exam_users', array('username' => $username))->row();
    }

    public function authenticate_user($username, $password)
    {
        $user = $this->get_user_by_username($username);
        if ($user && password_verify($password, $user->password)) {
            return $user;
        }
        return false;
    }

    public function update_subject($id, $data)
    {
        $this->db->where('id', $id);
        return $this->db->update('exam_subjects', $data);
    }

    public function delete_subject($id)
    {
        $this->db->where('id', $id);
        return $this->db->delete('exam_subjects');
    }

    public function update_exam($id, $data)
    {
        $this->db->where('id', $id);
        return $this->db->update('exam_exams', $data);
    }

    public function delete_exam($id)
    {
        $this->db->where('id', $id);
        return $this->db->delete('exam_exams');
    }
    public function get_questions($exam_id)
    {
        $this->db->select('*');
        $this->db->from('exam_questions');
        $this->db->where('exam_id', $exam_id);
        $this->db->where('is_active', 1);
        $this->db->order_by('id', 'ASC');
        return $this->db->get()->result();
    }

    public function get_random_questions($exam_id, $limit)
    {
        $this->db->select('*');
        $this->db->from('exam_questions');
        $this->db->where('exam_id', $exam_id);
        $this->db->where('is_active', 1);
        $this->db->order_by('RAND()');
        $this->db->limit($limit);
        return $this->db->get()->result();
    }
    public function update_question($id, $data)
    {
        $this->db->where('id', $id);
        return $this->db->update('exam_questions', $data);
    }

    public function delete_question($id)
    {
        $this->db->where('id', $id);
        return $this->db->delete('exam_questions');
    }



    public function get_options($question_id)
    {
        $this->db->select('*');
        $this->db->from('exam_options');
        $this->db->where('question_id', $question_id);
        $this->db->order_by('id', 'ASC');
        return $this->db->get()->result();
    }

    public function update_option($id, $data)
    {
        $this->db->where('id', $id);
        return $this->db->update('exam_options', $data);
    }

    public function delete_option($id)
    {
        $this->db->where('id', $id);
        return $this->db->delete('exam_options');
    }


    public function get_result_by_unique_id($unique_id)
    {
        return $this->db->get_where('exam_results', array('exam_unique_id' => $unique_id))->row();
    }

    public function update_result($id, $data)
    {
        $this->db->where('id', $id);
        return $this->db->update('exam_results', $data);
    }

    public function get_user_results($user_id)
    {
        $this->db->select('exam_results.*, exam_exams.name as exam_name, exam_subjects.name as subject_name');
        $this->db->from('exam_results');
        $this->db->join('exam_exams', 'exam_exams.id = exam_results.exam_id');
        $this->db->join('exam_subjects', 'exam_subjects.id = exam_exams.subject_id');
        $this->db->where('exam_results.user_id', $user_id);
        $this->db->order_by('exam_results.created_at', 'DESC');
        return $this->db->get()->result();
    }

    public function get_answers($result_id)
    {
        $this->db->select('exam_answers.*, exam_questions.question_text, exam_options.option_text');
        $this->db->from('exam_answers');
        $this->db->join('exam_questions', 'exam_questions.id = exam_answers.question_id');
        $this->db->join('exam_options', 'exam_options.id = exam_answers.selected_option_id', 'left');
        $this->db->where('exam_answers.result_id', $result_id);
        return $this->db->get()->result();
    }

    public function get_correct_option($question_id)
    {
        return $this->db->get_where('exam_options', array('question_id' => $question_id, 'is_correct' => 1))->row();
    }
}
