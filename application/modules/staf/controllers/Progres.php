<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Progres extends CI_Controller
{

    public function tambah()
    {
        $data['title'] = 'Tambah Progres';

        $this->load->view('../../templates/header', $data);
        $this->load->view('../../templates/sidebar', $data);
        $this->load->view('v_progres_tambah');
        $this->load->view('../../templates/footer');
    }
    
    //DELETE
    //EDIT
}
