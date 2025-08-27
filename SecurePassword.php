<?php
/**
 * Secure Password Encryption & Decryption in PHP
 * Author: DigitalEforce
 * GitHub: https://github.com/DigitalEforce/php-secure-password
 */

class SecurePassword
{
    private $cipher = "AES-256-CBC"; // Strong encryption algorithm
    private $key;  // Secret encryption key

    public function __construct($encryptionKey)
    {
        // Hash the key to always make it 32 bytes for AES-256
        $this->key = hash('sha256', $encryptionKey, true);
    }

    // Encrypt the password
    public function encrypt($password)
    {
        $ivLength = openssl_cipher_iv_length($this->cipher);
        $iv = openssl_random_pseudo_bytes($ivLength);

        $encrypted = openssl_encrypt($password, $this->cipher, $this->key, 0, $iv);

        // Store encrypted data + IV together (Base64 encoded)
        return base64_encode($iv . $encrypted);
    }

    // Decrypt the password
    public function decrypt($encryptedData)
    {
        $data = base64_decode($encryptedData);
        $ivLength = openssl_cipher_iv_length($this->cipher);

        // Extract IV + encrypted string
        $iv = substr($data, 0, $ivLength);
        $encrypted = substr($data, $ivLength);

        return openssl_decrypt($encrypted, $this->cipher, $this->key, 0, $iv);
    }
}
?>
