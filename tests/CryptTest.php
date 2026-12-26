<?php

declare(strict_types=1);

namespace SalernoLabs\Tests\Slzcrypt;

use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;
use SalernoLabs\Slzcrypt\Crypt;

#[CoversClass(Crypt::class)]
final class CryptTest extends TestCase
{
    #[DataProvider('dataProviderForEncryption')]
    public function testEncryption(mixed $input, string $key): void
    {
        $crypt = new Crypt($key);

        $decrypted = $crypt->decrypt($crypt->encrypt($input));

        is_object($input) ? $this->assertEquals($input, $decrypted) : $this->assertSame($input, $decrypted);
    }

    public static function dataProviderForEncryption(): array
    {
        return [
            'Regular text test' => ['This IS asdf Some TEXT!', 'testSampPL3Key'],
            'Empty string test' => ['', 'testARRYAY kEy'],
            'Array test' => [['asdf1', 'asdf2'], 'sausages'],
            'Object test' => [(object) ['test' => 1], 'testObject'],
            'Integer test' => [4, 'testInteger'],
            'False test' => [false, 'testFalse'],
            'Null test' => [null, 'testNull'],
        ];
    }

    /**
     * Data encrypted by v1.0.0 has to stay readable in every 1.x release
     */
    #[DataProvider('dataProviderForVersionOneData')]
    public function testReadsVersionOneData(mixed $expected, string $encrypted): void
    {
        $decrypted = (new Crypt('fixture-key'))->decrypt($encrypted);

        is_object($expected) ? $this->assertEquals($expected, $decrypted) : $this->assertSame($expected, $decrypted);
    }

    public static function dataProviderForVersionOneData(): array
    {
        return [
            'string' => [
                'Husky "snow" ünï',
                '7rHHlYNMlRzyWHnNpOZulJukxL1qdmQ/ulp+xnRUcmBf8OW55kNIOa6l4PMleNU78wV5+jGuHG3eX5HTDMWkzRZFiohgdLZq2k0EyMZPBvWaNpkIHxIlVlfHov6ml8ma',
            ],
            'array' => [
                ['name' => 'Balto', 'dogs' => [1, 2]],
                'ZgencG/BuDFwrqsOOcSFegJzclmEe+a2HXEHfQd7/42o8ib1pWOPWKXgoRhlOH3WYObzNJYOa/TCZ6hyFV2z5PO1Z6wQmKqiAkXtfWMRUK4zdmO6luSi+/tJkCNq+3djTIeBmDQpOeNQIhaFQ0oqShcDoRFr0QULV6MICmQ8vuA=',
            ],
            'object' => [
                (object) ['test' => 1],
                'YmdEoL5d763s4nGg5JjOhLva+AZpjtmtVH2XRAk0FcePMOeXqkhwtJlNJT5TRgafto8F6OFKPtpxBkPbnG3GTg==',
            ],
            'integer' => [
                4,
                '5ezJ5+HiNZcNdzxBxp3gWLiRRkZcNazJgolHlL7JXZyl2vYGrRBdxpo+TWVqRqvptNG5xvmtG/vzyTT+3dWzXw==',
            ],
            'false' => [
                false,
                'oUvglfUZ4M+80lDe0Z7zgOiX8xfB8ccIWw4OxdaAI55I5gG3Ygkw8nPfsApkibl/20KWDw/R+jluZR5Mt9A+Kg==',
            ],
            'null' => [
                null,
                'XbmFHCSnuYvOXGeBtk7pRCBwH5/VDcwJOxdS1r1JH8VZVVLt6eWTq2aKP0cJIICW2V/fx6q4beW9lXDN2RnmEw==',
            ],
        ];
    }

    public function testSameInputEncryptsDifferently(): void
    {
        $crypt = new Crypt('key');

        $this->assertNotSame($crypt->encrypt('test'), $crypt->encrypt('test'));
    }

    public function testWrongKeyReturnsFalse(): void
    {
        // Fixed data, as a random IV would occasionally decrypt to garbage and raise a notice
        $encrypted = self::dataProviderForVersionOneData()['string'][1];

        $this->assertFalse((new Crypt('wrong-key'))->decrypt($encrypted));
    }

    public function testNoOpenSSL(): void
    {
        $this->expectException(\RuntimeException::class);

        new Crypt('asdf', fn (string $function): bool => false);
    }
}
