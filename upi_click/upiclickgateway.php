<?php

function generate_hash(array $data, string $key_id, string $key_secret): string
{
    $values = flatten_and_sort($data);
    $values[] = $key_id;
    $payload = implode("|", $values);

    $digest = hash_hmac(
        'sha256',
        $payload,
        $key_secret
    );

    return $digest;
}

function flatten_and_sort(array $data): array
{
    $result = [];

    $flatten_recursive = function ($value) use (&$result, &$flatten_recursive) {
        if ($value === null) {
            return;
        }
        if (is_array($value)) {
            // Check if it's an associative array (dict) or a numerically indexed array (list)
            if (array_keys($value) !== range(0, count($value) - 1)) { // Associative array
                ksort($value); // Sort by key
                foreach ($value as $k => $v) {
                    $flatten_recursive($v);
                }
            } else { // Numerically indexed array (list)
                foreach ($value as $item) {
                    $flatten_recursive($item);
                }
            }
        } else {
            $result[] = (string)$value;
        }
    };

    ksort($data); // Sort the top-level dictionary keys
    foreach ($data as $key => $value) {
        $flatten_recursive($value);
    }

    return $result;
}
?>