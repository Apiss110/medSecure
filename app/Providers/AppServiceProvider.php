<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Log\Events\MessageLogged;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Auth\Events\Login;
use Illuminate\Auth\Events\Failed;
use Illuminate\Auth\Events\Logout;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // =========================================================================
        // 🔐 PANDUAN UAS POIN 10: OTOMATISASI MONITORING AUTENTIKASI (Poin 3)
        // =========================================================================

        // A. Log Sukses Login
        Event::listen(Login::class, function (Login $event) {
            Log::info('🔓 Pengguna Berhasil Login Utama', [
                'nama_dokter' => $event->user->name,
                'email'       => $event->user->email,
                'ip_address'  => request()->ip(),
            ]);
        });

        // B. Log Salah Password
        Event::listen(Failed::class, function (Failed $event) {
            Log::warning('❌ Gagal Login: Salah Password', [
                'email_dicoba' => $event->credentials['email'] ?? 'Tidak diketahui',
                'ip_address'   => request()->ip(),
            ]);
        });

        // C. Log Logout
        Event::listen(Logout::class, function (Logout $event) {
            if ($event->user) {
                Log::info('🔒 Pengguna Berhasil Logout', [
                    'nama_dokter' => $event->user->name,
                    'ip_address'  => request()->ip(),
                ]);
            }
        });

        // =========================================================================
        // 🚀 ENGINE SENTRALISASI LOG KE TELEGRAM (Mendukung Semua Tingkat Bahaya)
        // =========================================================================
        Event::listen(MessageLogged::class, function (MessageLogged $log) {
            $botToken = env('TELEGRAM_BOT_TOKEN');
            $chatId = env('TELEGRAM_CHAT_ID');

            if ($botToken && $chatId) {
                // Pemetaan Emoji & Header dinamis berdasarkan level log
                switch ($log->level) {
                    case 'critical':
                        $header = "🔥 *[CRITICAL MALICIOUS ATTEMPT]*";
                        break;
                    case 'alert':
                        $header = "🚨 *[SECURITY ALERT - LAYER 7]*";
                        break;
                    case 'warning':
                        $header = "⚠️ *[WARNING ANOMALY]*";
                        break;
                    case 'info':
                    default:
                        $header = "ℹ️ *[SYSTEM INFO LOG]*";
                        break;
                }

                // Menyusun struktur pesan Markdown untuk Telegram
                $message = "{$header}\n";
                $message .= "====================================\n";
                $message .= "📝 *Aktivitas:* " . $log->message . "\n\n";
                
                if (!empty($log->context)) {
                    $message .= "*Detail Konteks Keamanan:*\n";
                    foreach ($log->context as $key => $value) {
                        $formattedKey = ucwords(str_replace('_', ' ', $key));
                        $message .= "• *{$formattedKey}:* `{$value}`\n";
                    }
                }
                
                $message .= "====================================\n";
                $message .= "⏱️ *Timestamp:* " . now()->format('Y-m-d H:i:s') . " WIB\n";
                $message .= "🌐 *Engine:* MedSecure SIEM Log-Collector\n";

                try {
                    Http::timeout(3)->post("https://api.telegram.org/bot{$botToken}/sendMessage", [
                        'chat_id' => $chatId,
                        'text' => $message,
                        'parse_mode' => 'Markdown',
                    ]);
                } catch (\Exception $e) {
                    // Fail-safe jika koneksi internet terputus
                }
            }
        });
    }
}