<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Pelanggan extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        cek_login();
        cek_role(['admin']);
        $this->load->model('Pelanggan_model');
    }

    public function index()
    {
        $data['pelanggans'] = $this->Pelanggan_model->getAll();
        $data['title'] = 'Data Pelanggan';
        $this->load->view('layouts/main', $data);
        $this->load->view('pelanggan/index', $data);
        $this->load->view('layouts/footer');
    }

    public function create()
    {
        $data['title'] = 'Tambah Pelanggan';
        $this->load->view('layouts/main', $data);
        $this->load->view('pelanggan/create', $data);
        $this->load->view('layouts/footer');
    }

    public function store()
    {
        $this->form_validation->set_rules('nama', 'Nama Pelanggan', 'required');
        $this->form_validation->set_rules('alamat', 'Alamat', 'trim');
        $this->form_validation->set_rules('telepon', 'Telepon', 'trim');

        if ($this->form_validation->run() == FALSE) {
            $data['title'] = 'Tambah Pelanggan';
            $this->load->view('layouts/main', $data);
            $this->load->view('pelanggan/create', $data);
            $this->load->view('layouts/footer');
            return;
        }

        $this->Pelanggan_model->insert([
            'nama' => $this->input->post('nama'),
            'alamat' => $this->input->post('alamat'),
            'telepon' => $this->input->post('telepon'),
        ]);

        $this->session->set_flashdata('success', 'Pelanggan berhasil ditambahkan');
        redirect('pelanggan');
    }

    public function edit($id)
    {
        $data['pelanggan'] = $this->Pelanggan_model->getById($id);
        if (!$data['pelanggan']) show_404();
        $data['title'] = 'Edit Pelanggan';
        $this->load->view('layouts/main', $data);
        $this->load->view('pelanggan/edit', $data);
        $this->load->view('layouts/footer');
    }

    public function update($id)
    {
        $pelanggan = $this->Pelanggan_model->getById($id);
        if (!$pelanggan) show_404();

        $this->form_validation->set_rules('nama', 'Nama Pelanggan', 'required');
        $this->form_validation->set_rules('alamat', 'Alamat', 'trim');
        $this->form_validation->set_rules('telepon', 'Telepon', 'trim');

        if ($this->form_validation->run() == FALSE) {
            $data['pelanggan'] = $pelanggan;
            $data['title'] = 'Edit Pelanggan';
            $this->load->view('layouts/main', $data);
            $this->load->view('pelanggan/edit', $data);
            $this->load->view('layouts/footer');
            return;
        }

        $this->Pelanggan_model->update($id, [
            'nama' => $this->input->post('nama'),
            'alamat' => $this->input->post('alamat'),
            'telepon' => $this->input->post('telepon'),
        ]);

        $this->session->set_flashdata('success', 'Pelanggan berhasil diupdate');
        redirect('pelanggan');
    }

    public function delete($id)
    {
        $this->Pelanggan_model->delete($id);
        $this->session->set_flashdata('success', 'Pelanggan berhasil dihapus');
        redirect('pelanggan');
    }
}
