<?php
defined('BASEPATH') OR exit('No direct script access allowed');

defined('BASEPATH') OR exit('No direct script access allowed');

class Photo extends CI_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->model('Photo_model');
        $this->load->helper(array('form', 'url'));
    }

    public function upload() {
        $user_id = $this->session->userdata('user_id'); // from login session

        if (empty($_FILES['file']['name'])) {
            show_error('No file uploaded');
        }

        $config['upload_path']   = './uploads/';
        $config['allowed_types'] = 'jpg|jpeg|png';
        $config['max_size']      = 2048; // 2MB
        $config['file_name']     = 'user_' . $user_id; // overwrite file with same name

        $this->load->library('upload', $config);

        if (!$this->upload->do_upload('file')) {
            echo json_encode(['status' => 'error', 'msg' => $this->upload->display_errors()]);
        } else {
            $uploadData = $this->upload->data();
            $file_name = $uploadData['file_name'];

            // check if user already uploaded photo
            if ($this->Photo_model->checkPhotoExists($user_id)) {
                $this->Photo_model->updatePhoto($user_id, $file_name);
            } else {
                $this->Photo_model->insertPhoto($user_id, $file_name);
            }

            echo json_encode(['status' => 'success', 'file' => $file_name]);
        }
    }

    public function view() {
        $user_id = $this->session->userdata('user_id');
        $photo = $this->Photo_model->getPhotoByUser($user_id);
        $this->load->view('photo_view', ['photo' => $photo]);
    }
}