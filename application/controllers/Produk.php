<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Produk extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        cek_login();
        cek_role(['admin']);
        $this->load->model('Produk_model');
    }

    public function index()
    {
        $data['produks'] = $this->Produk_model->getAll();
        $data['title'] = 'Data Produk';
        $this->load->view('layouts/main', $data);
        $this->load->view('produk/index', $data);
        $this->load->view('layouts/footer');
    }

    public function create()
    {
        $data['title'] = 'Tambah Produk';
        $this->load->view('layouts/main', $data);
        $this->load->view('produk/create', $data);
        $this->load->view('layouts/footer');
    }

    public function store()
    {
        $this->form_validation->set_rules('kode', 'Kode Produk', 'required|is_unique[produks.kode]');
        $this->form_validation->set_rules('nama', 'Nama Produk', 'required');
        $this->form_validation->set_rules('harga', 'Harga', 'required|numeric');
        $this->form_validation->set_rules('stok', 'Stok', 'required|numeric');

        if ($this->form_validation->run() == FALSE) {
            $data['title'] = 'Tambah Produk';
            $this->load->view('layouts/main', $data);
            $this->load->view('produk/create', $data);
            $this->load->view('layouts/footer');
            return;
        }

        $this->Produk_model->insert([
            'kode' => $this->input->post('kode'),
            'nama' => $this->input->post('nama'),
            'harga' => $this->input->post('harga'),
            'stok' => $this->input->post('stok'),
        ]);

        $this->session->set_flashdata('success', 'Produk berhasil ditambahkan');
        redirect('produk');
    }

    public function edit($id)
    {
        $data['produk'] = $this->Produk_model->getById($id);
        if (!$data['produk']) show_404();
        $data['title'] = 'Edit Produk';
        $this->load->view('layouts/main', $data);
        $this->load->view('produk/edit', $data);
        $this->load->view('layouts/footer');
    }

    public function update($id)
    {
        $produk = $this->Produk_model->getById($id);
        if (!$produk) show_404();

        $this->form_validation->set_rules('kode', 'Kode Produk', 'required|is_unique[produks.kode.' . $id . ']');
        $this->form_validation->set_rules('nama', 'Nama Produk', 'required');
        $this->form_validation->set_rules('harga', 'Harga', 'required|numeric');
        $this->form_validation->set_rules('stok', 'Stok', 'required|numeric');

        if ($this->form_validation->run() == FALSE) {
            $data['produk'] = $produk;
            $data['title'] = 'Edit Produk';
            $this->load->view('layouts/main', $data);
            $this->load->view('produk/edit', $data);
            $this->load->view('layouts/footer');
            return;
        }

        $this->Produk_model->update($id, [
            'kode' => $this->input->post('kode'),
            'nama' => $this->input->post('nama'),
            'harga' => $this->input->post('harga'),
            'stok' => $this->input->post('stok'),
        ]);

        $this->session->set_flashdata('success', 'Produk berhasil diupdate');
        redirect('produk');
    }

    public function delete($id)
    {
        $this->Produk_model->delete($id);
        $this->session->set_flashdata('success', 'Produk berhasil dihapus');
        redirect('produk');
    }
}
