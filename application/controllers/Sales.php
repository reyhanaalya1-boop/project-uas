<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Sales extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        cek_login();
        cek_role(['admin']);
        $this->load->model('Sales_model');
    }

    public function index()
    {
        $data['sales'] = $this->Sales_model->getAll();
        $data['title'] = 'Data Sales Person';
        $this->load->view('layouts/main', $data);
        $this->load->view('sales/index', $data);
        $this->load->view('layouts/footer');
    }

    public function create()
    {
        $data['title'] = 'Tambah Sales';
        $this->load->view('layouts/main', $data);
        $this->load->view('sales/create', $data);
        $this->load->view('layouts/footer');
    }

    public function store()
    {
        $this->form_validation->set_rules('nama', 'Nama Sales', 'required');
        $this->form_validation->set_rules('no_telepon', 'No. Telepon', 'trim');

        if ($this->form_validation->run() == FALSE) {
            $data['title'] = 'Tambah Sales';
            $this->load->view('layouts/main', $data);
            $this->load->view('sales/create', $data);
            $this->load->view('layouts/footer');
            return;
        }

        $this->Sales_model->insert([
            'nama' => $this->input->post('nama'),
            'no_telepon' => $this->input->post('no_telepon'),
        ]);

        $this->session->set_flashdata('success', 'Sales berhasil ditambahkan');
        redirect('sales');
    }

    public function edit($id)
    {
        $data['sale'] = $this->Sales_model->getById($id);
        if (!$data['sale']) show_404();
        $data['title'] = 'Edit Sales';
        $this->load->view('layouts/main', $data);
        $this->load->view('sales/edit', $data);
        $this->load->view('layouts/footer');
    }

    public function update($id)
    {
        $sale = $this->Sales_model->getById($id);
        if (!$sale) show_404();

        $this->form_validation->set_rules('nama', 'Nama Sales', 'required');
        $this->form_validation->set_rules('no_telepon', 'No. Telepon', 'trim');

        if ($this->form_validation->run() == FALSE) {
            $data['sale'] = $sale;
            $data['title'] = 'Edit Sales';
            $this->load->view('layouts/main', $data);
            $this->load->view('sales/edit', $data);
            $this->load->view('layouts/footer');
            return;
        }

        $this->Sales_model->update($id, [
            'nama' => $this->input->post('nama'),
            'no_telepon' => $this->input->post('no_telepon'),
        ]);

        $this->session->set_flashdata('success', 'Sales berhasil diupdate');
        redirect('sales');
    }

    public function delete($id)
    {
        $this->Sales_model->delete($id);
        $this->session->set_flashdata('success', 'Sales berhasil dihapus');
        redirect('sales');
    }
}
