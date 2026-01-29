<?php
declare(strict_types=1);

function is_valid_email(string $email): bool
{
    return filter_var($email, FILTER_VALIDATE_EMAIL) !== false;
}

function str_len_between(string $value, int $min, int $max): bool
{
    $len = mb_strlen(trim($value));
    return $len >= $min && $len <= $max;
}

function is_positive_int($value): bool
{
    if (!is_numeric($value)) {
        return false;
    }
    $v = (int)$value;
    return (string)$v === (string)$value && $v > 0;
}

function is_non_negative_int($value): bool
{
    if (!is_numeric($value)) {
        return false;
    }
    $v = (int)$value;
    return (string)$v === (string)$value && $v >= 0;
}

function is_valid_price($value): bool
{
    if (!is_numeric($value)) {
        return false;
    }
    return (float)$value >= 0;
}
