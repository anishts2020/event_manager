<?php
class Photo_model extends CI_Model {

    public function insertPhoto($user_id, $file_name) {
        return $this->db->insert('photos', [
            'user_id'   => $user_id,
            'file_name' => $file_name
        ]);
    }

    public function updatePhoto($user_id, $file_name) {
        return $this->db->where('user_id', $user_id)
                        ->update('photos', ['file_name' => $file_name, 'uploaded_at' => date('Y-m-d H:i:s')]);
    }

    public function checkPhotoExists($user_id) {
        return $this->db->where('user_id', $user_id)->count_all_results('photos') > 0;
    }

    public function getPhotoByUser($user_id) {
        return $this->db->where('user_id', $user_id)->get('photos')->row();
    }
}