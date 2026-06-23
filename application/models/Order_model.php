<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Order_model extends CI_Model
{
    protected $table = 'orders';

    public function getAll()
    {
        $this->db->select('orders.*, sales.nama as sales_nama, pelanggans.nama as pelanggan_nama');
        $this->db->from($this->table);
        $this->db->join('sales', 'sales.id = orders.sales_id', 'left');
        $this->db->join('pelanggans', 'pelanggans.id = orders.pelanggan_id', 'left');
        $this->db->order_by('orders.created_at', 'DESC');
        return $this->db->get()->result();
    }

    public function getBySales($sales_id)
    {
        $this->db->select('orders.*, sales.nama as sales_nama, pelanggans.nama as pelanggan_nama');
        $this->db->from($this->table);
        $this->db->join('sales', 'sales.id = orders.sales_id', 'left');
        $this->db->join('pelanggans', 'pelanggans.id = orders.pelanggan_id', 'left');
        $this->db->where('orders.sales_id', $sales_id);
        $this->db->order_by('orders.created_at', 'DESC');
        return $this->db->get()->result();
    }

    public function getById($id)
    {
        $this->db->select('orders.*, sales.nama as sales_nama, pelanggans.nama as pelanggan_nama');
        $this->db->from($this->table);
        $this->db->join('sales', 'sales.id = orders.sales_id', 'left');
        $this->db->join('pelanggans', 'pelanggans.id = orders.pelanggan_id', 'left');
        $this->db->where('orders.id', $id);
        return $this->db->get()->row();
    }

    public function insert($data)
    {
        $this->db->insert($this->table, $data);
        return $this->db->insert_id();
    }

    public function update($id, $data)
    {
        $this->db->where('id', $id);
        return $this->db->update($this->table, $data);
    }

    public function getWithDetails($id)
    {
        $order = $this->getById($id);
        if ($order) {
            $this->db->select('order_details.*, produks.nama as produk_nama, produks.kode as produk_kode');
            $this->db->from('order_details');
            $this->db->join('produks', 'produks.id = order_details.produk_id', 'left');
            $this->db->where('order_details.order_id', $id);
            $order->details = $this->db->get()->result();
        }
        return $order;
    }

    public function getFiltered($filters = array())
    {
        $this->db->select('orders.*, sales.nama as sales_nama, pelanggans.nama as pelanggan_nama');
        $this->db->from($this->table);
        $this->db->join('sales', 'sales.id = orders.sales_id', 'left');
        $this->db->join('pelanggans', 'pelanggans.id = orders.pelanggan_id', 'left');

        if (!empty($filters['tanggal_mulai'])) {
            $this->db->where('orders.tanggal >=', $filters['tanggal_mulai']);
        }
        if (!empty($filters['tanggal_selesai'])) {
            $this->db->where('orders.tanggal <=', $filters['tanggal_selesai']);
        }
        if (!empty($filters['sales_id'])) {
            $this->db->where('orders.sales_id', $filters['sales_id']);
        }

        $this->db->order_by('orders.created_at', 'DESC');
        return $this->db->get()->result();
    }

    public function getSalesReport($filters = array())
    {
        $this->db->select('sales_id, count(*) as total_order, sum(total) as total_amount');
        $this->db->from($this->table);
        $this->db->where('status', 'selesai');

        if (!empty($filters['tanggal_mulai'])) {
            $this->db->where('tanggal >=', $filters['tanggal_mulai']);
        }
        if (!empty($filters['tanggal_selesai'])) {
            $this->db->where('tanggal <=', $filters['tanggal_selesai']);
        }
        if (!empty($filters['sales_id'])) {
            $this->db->where('sales_id', $filters['sales_id']);
        }

        $this->db->group_by('sales_id');
        $result = $this->db->get()->result();

        foreach ($result as $row) {
            $sales = $this->db->get_where('sales', ['id' => $row->sales_id])->row();
            $row->sales = $sales;
        }

        return $result;
    }
}
