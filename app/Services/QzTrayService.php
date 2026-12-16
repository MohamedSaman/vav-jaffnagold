<?php

namespace App\Services;

use Illuminate\Support\Facades\File;
use RuntimeException;

class QzTrayService
{
    protected string $dir;

    protected string $certPath;

    protected string $keyPath;

    public function __construct()
    {
        $this->dir = storage_path('app/qz');
        $this->certPath = $this->dir.'/digital-certificate.pem';
        $this->keyPath = $this->dir.'/private-key.pem';
    }

    /**
     * Ensure an X.509 certificate and RSA-2048 private key exist for QZ Tray signing.
     */
    public function ensureKeysExist(): void
    {
        if (File::exists($this->certPath) && File::exists($this->keyPath)) {
            return;
        }

        if (! File::isDirectory($this->dir)) {
            File::makeDirectory($this->dir, 0755, true);
        }

        $dn = [
            'countryName' => 'LK',
            'stateOrProvinceName' => 'Northern Province',
            'localityName' => config('shop.city', 'Vavuniya'),
            'organizationName' => config('shop.legal_name', 'JaffnaGold (PVT) LTD'),
            'organizationalUnitName' => config('shop.branch', 'Vavuniya Branch'),
            'commonName' => 'JaffnaGold POS Direct Print',
            'emailAddress' => config('shop.email', 'info@jaffnagold.com'),
        ];

        $config = [
            'private_key_bits' => 2048,
            'private_key_type' => OPENSSL_KEYTYPE_RSA,
            'digest_alg' => 'sha512',
        ];

        $privateKey = openssl_pkey_new($config);
        if ($privateKey === false) {
            throw new RuntimeException('Failed to generate QZ Tray RSA private key.');
        }

        $csr = openssl_csr_new($dn, $privateKey, $config);
        if ($csr === false) {
            throw new RuntimeException('Failed to generate QZ Tray CSR.');
        }

        // Valid for 10 years (3650 days)
        $x509 = openssl_csr_sign($csr, null, $privateKey, 3650, $config, time());
        if ($x509 === false) {
            throw new RuntimeException('Failed to self-sign QZ Tray certificate.');
        }

        $certOut = '';
        $keyOut = '';
        openssl_x509_export($x509, $certOut);
        openssl_pkey_export($privateKey, $keyOut);

        if (empty($certOut) || empty($keyOut)) {
            throw new RuntimeException('Failed to export QZ Tray certificate or key.');
        }

        File::put($this->certPath, $certOut);
        File::put($this->keyPath, $keyOut);
        @chmod($this->keyPath, 0600);
    }

    public function getCertificate(): string
    {
        $this->ensureKeysExist();

        return trim((string) File::get($this->certPath));
    }

    public function sign(string $payload): string
    {
        $this->ensureKeysExist();

        $privateKeyPem = (string) File::get($this->keyPath);
        $keyResource = openssl_pkey_get_private($privateKeyPem);

        if ($keyResource === false) {
            throw new RuntimeException('Unable to load QZ Tray private key.');
        }

        $signature = '';
        $ok = openssl_sign($payload, $signature, $keyResource, OPENSSL_ALGO_SHA512);

        if (! $ok) {
            throw new RuntimeException('Failed to sign QZ Tray request.');
        }

        return base64_encode($signature);
    }
}
