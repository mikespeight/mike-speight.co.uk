<?php

// IP2Location country blocking configuration

const BLOCKED_COUNTRIES = [
    'BE', // Belgium
    'DE', // Germany
    'TR', // Turkey
    'US'  // United States
];

// Identify the country associated with an IP address

function getVisitorCountry(string $ip): ?string
{
    // Validate the IP address
    if (!filter_var($ip, FILTER_VALIDATE_IP)) {
        return null;
    }

    // Allow local and private network addresses
    if (!filter_var(
        $ip,
        FILTER_VALIDATE_IP,
        FILTER_FLAG_NO_PRIV_RANGE | FILTER_FLAG_NO_RES_RANGE
    )) {
        return null;
    }

    try {
        require_once __DIR__ . '/ip2location/src/Database.php';

        $db = new \IP2Location\Database(
            __DIR__ . '/ip2location/IP2LOCATION-LITE-DB1.IPV6.BIN',
            \IP2Location\Database::FILE_IO
        );

        $result = $db->lookup(
            $ip,
            \IP2Location\Database::ALL
        );

        $country = $result['countryCode'] ?? '';

        if (!preg_match('/^[A-Z]{2}$/', $country)) {
            error_log('IP2Location: Country lookup unsuccessful');
            return null;
        }

        return $country;

    } catch (\Throwable $e) {
        error_log('IP2Location error: ' . $e->getMessage());
        return null;
    }
}

// Determine whether an IP address should be blocked

function isCountryBlocked(string $ip): bool
{
    $country = getVisitorCountry($ip);

    if ($country === null) {
        return false;
    }

    return in_array($country, BLOCKED_COUNTRIES, true);
}
