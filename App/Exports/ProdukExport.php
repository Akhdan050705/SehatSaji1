<?php

namespace App\Exports;

use App\Models\Produk;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class ProdukExport implements FromCollection, WithHeadings, WithMapping
{
    /**
    * @return \Illuminate\Support\Collection
    */
    public function collection()
    {
        return Produk::with('kategori')->get();
    }

    /**
     * @return array
     */
    public function headings(): array
    {
        return [
            'ID',
            'Nama Produk',
            'Kategori',
            'Deskripsi',
            'Lokasi',
            'Harga',
            'Tanggal Dibuat',
        ];
    }

    /**
     * @param mixed $produk
     * @return array
     */
    public function map($produk): array
    {
        return [
            $produk->id_produk,
            $produk->nama,
            $produk->kategori->nama_kategori ?? 'Tidak ada',
            $produk->deskripsi,
            $produk->lokasi,
            $produk->harga,
            $produk->created_at->format('d-m-Y H:i:s'), 
        ];
    }
}