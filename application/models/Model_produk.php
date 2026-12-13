<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Model_produk extends CI_Model
{
	public function dataProduk()
	{
		$sql = "SELECT produk.id_produk,produk.kode_barang,produk.nama_barang,produk.harga FROM `produk`;";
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
		$sql = "SELECT transaksi.id_pelanggan,SUM(produk.harga) as total_harga,transaksi.timestamp FROM `transaksi`
INNER join produk
ON produk.kode_barang=transaksi.kode_barang
GROUP BY transaksi.id_pelanggan
ORDER BY transaksi.timestamp ASC;";
		$query = $this->db->query($sql);
		return $query->result_array();
	}

	public function jumlahTransaksi()
	{
		$sql = "SELECT COUNT(*) as jumlah FROM `transaksi`;";
		$query = $this->db->query($sql);
		return $query->row_array();
	}

	public function detailTransaksi($id_pelanggan)
	{
		return $this->db
			->select('transaksi.id_transaksi, transaksi.id_pelanggan, transaksi.timestamp, produk.kode_barang, produk.nama_barang, produk.harga')
			->from('transaksi')
			->join('produk', 'produk.kode_barang = transaksi.kode_barang')
			->where('transaksi.id_pelanggan', $id_pelanggan)
			->order_by('transaksi.timestamp', 'ASC')
			->get()
			->result_array();
	}
}
