<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Dashboard extends CI_Controller {

	/**
	 * Index Page for this controller.
	 *
	 * Maps to the following URL
	 * 		http://example.com/index.php/welcome
	 *	- or -
	 * 		http://example.com/index.php/welcome/index
	 *	- or -
	 * Since this controller is set as the default controller in
	 * config/routes.php, it's displayed at http://example.com/
	 *
	 * So any other public methods not prefixed with an underscore will
	 * map to /index.php/welcome/<method_name>
	 * @see https://codeigniter.com/userguide3/general/urls.html
	 */
	public function index()
	{
		$user_id = $this->session->userdata('user_id'); // or from token

		// get photo for this user
		$this->db->where('user_id', $user_id);
		$query = $this->db->get('photos');
		$photo = $query->row(); // single photo (because only 1 allowed)

		// pass $photo to view
		$data['photo'] = $photo;

		$this->load->view('dashboard', $data);
	}
}
