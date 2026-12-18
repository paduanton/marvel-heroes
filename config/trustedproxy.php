<?php

$configured = trim((string) env('TRUSTED_PROXIES', ''));

return [
    'proxies' => $configured === '' ? null : array_values(array_filter(
        array_map(trim(...), explode(',', $configured)),
        static function (string $proxy): bool {
            [$address, $prefix] = array_pad(explode('/', $proxy, 2), 2, null);

            if (filter_var($address, FILTER_VALIDATE_IP) === false) {
                return false;
            }

            return $prefix === null || (ctype_digit($prefix)
                && (int) $prefix >= 1
                && (int) $prefix <= (str_contains($address, ':') ? 128 : 32));
        },
    )),
];
