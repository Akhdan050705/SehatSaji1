<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Pemesanan;
use Midtrans\Config;
use Midtrans\Notification;

class WebhookController extends Controller
{
    /**
     * Handle notifikasi webhook dari Midtrans.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function handle(Request $request)
    {
        // 1. Set konfigurasi Midtrans
        Config::$serverKey = config('midtrans.server_key');
        Config::$isProduction = config('midtrans.is_production');

        try {
            // 2. Buat instance notifikasi
            $notif = new Notification();

            // 3. Ambil data notifikasi
            $transaction = $notif->transaction_status;
            $type = $notif->payment_type;
            $orderId = $notif->order_id; // Ini adalah kode_booking kita
            $fraud = $notif->fraud_status;

            // 4. Cari pemesanan di database Anda
            $pemesanan = Pemesanan::with('pembayaran')
                                ->where('kode_booking', $orderId)
                                ->first();

            // Jika pemesanan tidak ditemukan, abaikan
            if (!$pemesanan) {
                return response()->json(['message' => 'Order not found.'], 404);
            }

            // 5. Update status berdasarkan notifikasi
            
            // Jangan update jika status sudah 'Lunas' atau 'Sedang Diproses', dll.
            if ($pemesanan->pembayaran->status_pembayaran == 'Lunas') {
                 return response()->json(['message' => 'Payment already processed.']);
            }

            if ($transaction == 'capture' || $transaction == 'settlement') {
                // Jika pembayaran berhasil (baik capture atau settlement)
                if ($fraud == 'accept') {
                    // Pembayaran aman
                    $this->updateOrderStatus($pemesanan, 'Lunas', 'Sedang Diproses');
                }
            } else if ($transaction == 'pending') {
                // Pembayaran pending (misal: bayar di Indomaret, belum dibayar)
                $this->updateOrderStatus($pemesanan, 'Belum Lunas');
            } else if ($transaction == 'deny' || $transaction == 'expire' || $transaction == 'cancel') {
                // Pembayaran gagal, dibatalkan, atau kedaluwarsa
                $this->updateOrderStatus($pemesanan, 'Dibatalkan', 'Dibatalkan');
            }

            // 6. Kirim respons OK 200 ke Midtrans
            return response()->json(['message' => 'Notification processed.']);

        } catch (\Exception $e) {
            // Tangani jika ada error (misal: signature key tidak valid)
            \Illuminate\Support\Facades\Log::error("Midtrans Webhook Error: " . $e->getMessage());
            return response()->json(['message' => 'Error processing notification.'], 500);
        }
    }

    /**
     * Helper function untuk update status
     */
    protected function updateOrderStatus($pemesanan, $statusPembayaran, $statusPemesanan = null)
    {
        if ($pemesanan->pembayaran) {
            $pemesanan->pembayaran->update(['status_pembayaran' => $statusPembayaran]);
        }

        if ($statusPemesanan) {
            $pemesanan->update(['status_pemesanan' => $statusPemesanan]);
        }
    }
}