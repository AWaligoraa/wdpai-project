<?php
$e = static function (string $key, array $replace = []) use ($translator): string {
    return htmlspecialchars($translator->get($key, $replace), ENT_QUOTES, 'UTF-8');
};
