# salernolabs/slzcrypt

[![Latest Stable Version](https://poser.pugx.org/salernolabs/slzcrypt/v/stable)](https://packagist.org/packages/salernolabs/slzcrypt)
[![License](https://poser.pugx.org/salernolabs/slzcrypt/license)](https://packagist.org/packages/salernolabs/slzcrypt)
[![Tests](https://github.com/salernolabs/slzcrypt/actions/workflows/tests.yml/badge.svg)](https://github.com/salernolabs/slzcrypt/actions/workflows/tests.yml)

Wrapper around OpenSSL encryption in PHP. Another breakout from my custom framework.

## Install

Requires PHP 8.2 or newer with the OpenSSL extension. Use composer

    composer require salernolabs/slzcrypt

## Usage

Instantiate a class with a key and encrypt or decrypt data.

    $crypt = new \SalernoLabs\Slzcrypt\Crypt($key);

    $encrypted = $crypt->encrypt($input);

    $decrypted = $crypt->decrypt($encrypted);

Any serializable value can be encrypted. `decrypt()` returns `false` if the data can't be decrypted, for example
because the key is wrong.

## Security notes

- Data is encrypted with AES-128-CBC but not authenticated, so tampering isn't reliably detected.
- `decrypt()` unserializes its result. Only pass it data from a source you trust, such as your own database.

## Tests

    composer install
    composer test
