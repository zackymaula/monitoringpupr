<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Proyek extends CI_Controller
{

    public function detail()
    {
        $data['title'] = 'Detail Proyek';

        $this->load->view('../../templates/header', $data);
        $this->load->view('../../templates/sidebar', $data);
        $this->load->view('v_proyek_detail');
        $this->load->view('../../templates/footer');
    }
    
    public function tambah()
    {
        $data['title'] = 'Tambah Proyek';

        $this->load->view('../../templates/header', $data);
        $this->load->view('../../templates/sidebar', $data);
        $this->load->view('v_proyek_tambah');
        $this->load->view('../../templates/footer');
    }
    
    public function edit()
    {
        $data['title'] = 'Edit Proyek';

        $this->load->view('../../templates/header', $data);
        $this->load->view('../../templates/sidebar', $data);
        $this->load->view('v_proyek_edit');
        $this->load->view('../../templates/footer');
    }

    //DELETE
}
