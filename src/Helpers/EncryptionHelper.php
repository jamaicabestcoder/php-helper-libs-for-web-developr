<?php
declare(strict_types=1);

namespace Modular\Helpers;


/**
 * Class EncryptionHelper
 *
 * Provides utilities for encrypting and decrypting sensitive data using AES-256 encryption.
 */
class EncryptionHelper
{
    private string $encryptionKey;

    /**
     * EncryptionHelper constructor.
     *
     * @param string $encryptionKey The encryption key (should be kept secret).
     */
    public function __construct(string $encryptionKey)
    {
        $this->encryptionKey = $encryptionKey;
    }

    /**
     * Encrypts data using AES-256 encryption.
     *
     * @param string $data The data to encrypt.
     * @return string The encrypted data.
     * @throws \Exception If encryption fails.
     */
    public function encrypt(string $data): string
    {
        $iv = random_bytes(16); // Generate a random initialization vector (IV)
        $encryptedData = openssl_encrypt($data, 'AES-256-CBC', $this->encryptionKey, 0, $iv);
        if ($encryptedData === false) {
            throw new \Exception("Encryption failed.");
        }

        return base64_encode($iv . $encryptedData); // Concatenate IV and encrypted data
    }

    /**
     * Decrypts data using AES-256 encryption.
     *
     * @param string $encryptedData The encrypted data to decrypt.
     * @return string The decrypted data.
     * @throws \Exception If decryption fails.
     */
    public function decrypt(string $encryptedData): string
    {
        $data = base64_decode($encryptedData);
        $iv = substr($data, 0, 16); // Extract the IV from the beginning of the data
        $encryptedData = substr($data, 16); // Extract the encrypted data

        $decryptedData = openssl_decrypt($encryptedData, 'AES-256-CBC', $this->encryptionKey, 0, $iv);
        if ($decryptedData === false) {
            throw new \Exception("Decryption failed.");
        }

        return $decryptedData;
    }
}
