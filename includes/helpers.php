<?php
declare(strict_types=1);

/**
 * Escapa conteúdo destinado a HTML sem permitir que entidades já existentes
 * sejam interpretadas novamente.
 */
function e(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function postText(string $key): string
{
    $value = $_POST[$key] ?? '';

    return is_string($value) ? trim($value) : '';
}

function utf8Length(string $value): ?int
{
    $matched = preg_match_all('/./us', $value, $characters);

    return $matched === false ? null : $matched;
}

function decimalToFloat(string $value): ?float
{
    if ($value === '' || preg_match('/^[+-]?((\d+[.,]\d*)|([.,]\d+)|(\d+))(e[+-]?\d+)?$/i', $value) !== 1) {
        return null;
    }

    $normalized = str_replace(',', '.', $value);
    $number = (float) $normalized;

    return is_finite($number) ? $number : null;
}
