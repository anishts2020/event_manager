<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Auth extends CI_Controller {
  public function google() {
		$token = $this->input->post('credential'); // ID token posted by Google
		if ($token) {
			$client = new Google_Client(['client_id' => '306373115623-75chfovj98pntqir5almugres9qddv7j.apps.googleusercontent.com']);
			$payload = $client->verifyIdToken($token);
			if ($payload) {
				
				    $this->db->where('email', $payload['email']);
					$q = $this->db->get('users');
					$row = $q->row();
    				$user_id = $row->id;
				    $this->session->set_userdata([
					'user_id'=>$user_id,'email'=>$payload['email'],'name'=>$payload['email'],'logged_in'=>true
					]);
					
					redirect('dashboard');
			} else {
				echo "Invalid ID token";
			}
		} else {
			echo "No token received";
		}
	}

  public function logout() {
    $this->session->sess_destroy();
    redirect('login');
  }
}
