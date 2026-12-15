<?php
class WhatsApp {
    // Ganti dengan token/API key WhatsApp Gateway yang kamu pakai
    private static string $token = '7FKEgNc9vi54z9iuwmsQ';
    private static string $apiUrl = 'https://api.fonnte.com/send';

    public static function formatNomor(string $noHp): string {
        $bersih = preg_replace('/[^0-9]/', '', $noHp);
        if (str_starts_with($bersih, '0')) {
            return '62' . substr($bersih, 1);
        }
        return $bersih;
    }

    public static function kirimPesan(string $noHp, string $pesan): array {
        $target = self::formatNomor($noHp);

        // Jika token belum diisi, kembalikan status simulasi agar aplikasi tidak error saat testing lokal
        if (self::$token === '') {
            return ['status' => false, 'message' => 'Token WhatsApp belum diatur'];
        }

        $curl = curl_init();
        curl_setopt_array($curl, [
            CURLOPT_URL => self::$apiUrl,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_POST => true,
            CURLOPT_POSTFIELDS => [
                'target' => $target,
                'message' => $pesan,
            ],
            CURLOPT_HTTPHEADER => [
                'Authorization: ' . self::$token,
            ],
            CURLOPT_TIMEOUT => 15,
        ]);

        $response = curl_exec($curl);
        $error = curl_error($curl);
        curl_close($curl);

        if ($error) {
            return ['status' => false, 'message' => $error];
        }

        return ['status' => true, 'response' => json_decode($response, true)];
    }
}