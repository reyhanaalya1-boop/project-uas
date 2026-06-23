<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Order_detail_model extends CI_Model
{
    protected $table = 'order_details';

    public function getByOrderId($order_id)
    {
        $this->db->select('order_details.*, produks.nama as produk_nama, produks.kode as produk_kode');
        $this->db->from($this->table);
        $this->db->join('produks', 'produks.id = order_details.produk_id', 'left');
        $this->db->where('order_details.order_id', $order_id);
        return $this->db->get()->result();
    }

    public function insert($data)
    {
        $this->db->insert($this->table, $data);
        return $this->db->insert_id();
    }

    public function insertBatch($data)
    {
        return $this->db->insert_batch($this->table, $data);
    }

    public function deleteByOrderId($order_id)
    {
        return $this->db->delete($this->table, ['order_id' => $order_id]);
    }

    public function getProductReport($filters = array())
    {
        $this->db->select('order_details.produk_id, sum(order_details.jumlah) as total_qty, sum(order_details.subtotal) as total_revenue');
        $this->db->from($this->table);
        $this->db->join('orders', 'orders.id = order_details.order_id');
        $this->db->where('orders.status', 'selesai');

        if (!empty($filters['tanggal_mulai'])) {
            $this->db->where('orders.tanggal >=', $filters['tanggal_mulai']);
        }
        if (!empty($filters['tanggal_selesai'])) {
            $this->db->where('orders.tanggal <=', $filters['tanggal_selesai']);
        }
        if (!empty($filters['produk_id'])) {
            $this->db->where('order_details.produk_id', $filters['produk_id']);
        }

        $this->db->group_by('order_details.produk_id');
        $result = $this->db->get()->result();

        foreach ($result as $row) {
            $produk = $this->db->get_where('produks', ['id' => $row->produk_id])->row();
            $row->produk = $produk;
        }

        return $result;
    }
}
