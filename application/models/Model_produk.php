<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Model_produk extends CI_Model
{
	public function dataProduk()
	{
		$sql = "SELECT produk.id_produk,produk.kode_barang,produk.nama_barang,produk.harga,produk.kuantitas FROM `produk`;";
		$query = $this->db->query($sql);
		return $query->result_array();
	}

	public function jumlahProduk()
	{
		$sql = "SELECT COUNT(*) as jumlah FROM `produk`;";
		$query = $this->db->query($sql);
		return $query->row_array();
	}

	public function dataTransaksi()
	{
		$sql = "SELECT transaksi.id_pelanggan,SUM(produk.harga * transaksi.kuantitas) as total_harga,MIN(transaksi.timestamp) as timestamp FROM `transaksi`
INNER join produk
ON produk.kode_barang=transaksi.kode_barang
GROUP BY transaksi.id_pelanggan
ORDER BY transaksi.timestamp DESC;";
		$query = $this->db->query($sql);
		return $query->result_array();
	}

	public function jumlahTransaksi()
	{
		$sql = "SELECT COALESCE(SUM(produk.harga * transaksi.kuantitas), 0) as jumlah FROM `transaksi`
INNER JOIN produk
ON produk.kode_barang=transaksi.kode_barang;";
		$query = $this->db->query($sql);
		return $query->row_array();
	}

	public function detailTransaksi($id_pelanggan)
	{
		return $this->db
			->select('transaksi.id_pelanggan, MIN(transaksi.timestamp) AS timestamp, produk.kode_barang, produk.nama_barang, produk.harga, SUM(transaksi.kuantitas) AS kuantitas')
			->from('transaksi')
			->join('produk', 'produk.kode_barang = transaksi.kode_barang')
			->where('transaksi.id_pelanggan', $id_pelanggan)
			->group_by('transaksi.id_pelanggan, produk.kode_barang, produk.nama_barang, produk.harga')
			->order_by('timestamp', 'ASC')
			->get()
			->result_array();
	}
}
