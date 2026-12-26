<?php

declare(strict_types=1);

namespace SalernoLabs\Slzcrypt;

/**
 * Simple wrapper around OpenSSL encryption and decryption
 */
class Crypt
{
    private const IV_BYTE_SIZE = 16;
    private const CIPHER_METHOD = 'AES-128-CBC';
    private const KEY_LENGTH = 32;

    private readonly string $key;

    /**
     * @param string $key The key to use during encryption
     * @param callable|null $functionExists Overrides the check for whether a function exists, for testing
     * @throws \RuntimeException When openssl is not found
     */
    public function __construct(#[\SensitiveParameter] string $key, ?callable $functionExists = null)
    {
        $functionExists ??= \function_exists(...);

        if (!$functionExists('openssl_digest') || !$functionExists('openssl_encrypt')) {
            throw new \RuntimeException('OpenSSL library not found. Please add it to your php installation.');
        }

        // Changing how the key is derived would make existing data unreadable
        $this->key = substr(openssl_digest($key, 'sha256'), 0, self::KEY_LENGTH);
    }

    /**
     * Encrypt any serializable value
     *
     * @throws \RuntimeException When openssl fails to encrypt
     */
    public function encrypt(#[\SensitiveParameter] mixed $data): string
    {
        if (!is_object($data)) {
            $data = (object) ['_slzCryptData' => $data];
        }

        $iv = random_bytes(self::IV_BYTE_SIZE);

        $encrypted = openssl_encrypt(serialize($data), self::CIPHER_METHOD, $this->key, OPENSSL_RAW_DATA, $iv);

        if ($encrypted === false) {
            throw new \RuntimeException('OpenSSL failed to encrypt the data.');
        }

        return base64_encode($iv . $encrypted);
    }

    /**
     * Decrypt a value returned by encrypt()
     *
     * The return type is left undeclared in 1.x, as adding one would break classes that override this method.
     *
     * @return mixed The original value, or false if it can't be decrypted
     */
    public function decrypt(string $data)
    {
        $data = base64_decode($data);
        $iv = substr($data, 0, self::IV_BYTE_SIZE);
        $encrypted = substr($data, self::IV_BYTE_SIZE);

        $serialized = openssl_decrypt($encrypted, self::CIPHER_METHOD, $this->key, OPENSSL_RAW_DATA, $iv);

        if ($serialized === false) {
            return false;
        }

        $value = unserialize($serialized);

        if ($value instanceof \stdClass && property_exists($value, '_slzCryptData')) {
            return $value->_slzCryptData;
        }

        return $value;
    }
}
