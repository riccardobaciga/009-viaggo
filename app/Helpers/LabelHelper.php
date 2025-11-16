<?php

use CodeIgniter\Model;

if (!function_exists('label')) {
    function label(string $code, string $lang = null): string
    {
        $lang ??= service('request')->getLocale(); // oppure session('lang') se preferisci

        /** @var Model $model */
        $model = model('DomainModel');

        $row = $model->where([
            'objext' => 'label',
            'code' => $code,
            'language' => $lang
        ])->first();

        return $row['label'] ?? $code;
    }
}
