<?php
defined('BASEPATH') OR exit('No direct script access allowed');
class MY_Controller extends CI_Controller {
  protected $currentUser;
  public function __construct() {
    parent::__construct();
    if ($this->router->class !== 'auth' && !$this->session->userdata('logged_in')) {
      redirect('login');
    }
    if ($this->session->userdata('logged_in')) {
      $this->currentUser = (object)[
        'id'=>$this->session->userdata('uid'),
        'company_id'=>$this->session->userdata('cid'),
        'role'=>$this->session->userdata('role')
      ];
    }
  }
}