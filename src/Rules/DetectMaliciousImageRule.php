<?php

namespace KeihartOnline\JouwHoesjeApi\Rules;

use Closure;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Http\UploadedFile;

class DetectMaliciousImageRule implements ValidationRule
{
    private array $maliciousKeywords = [
        '\\/bin\\/bash',
        '__HALT_COMPILER',
        'Guzzle',
        'Laravel',
        'Monolog',
        'PendingRequest',
        '\\<script',
        'ThinkPHP',
        // Niet los op "phar" zoeken: dat komt toevallig voor in gecomprimeerde beelddata
        'phar:\\/\\/',
        '\\.phar\\/',
        'phpinfo',
        '\\<\\?php',
        '\\$_GET',
        'whoami',
    ];

    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        if (! $value instanceof UploadedFile) {
            return;
        }

        if (preg_match('/('.implode('|', $this->maliciousKeywords).')/im', $value->get())) {
            $fail('Dit bestand lijkt onveilig en is daarom geblokkeerd.')->translate();
        }
    }
}
