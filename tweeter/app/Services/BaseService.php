<?php

namespace App\Services;

use Illuminate\Support\Arr;

class BaseService
{
    protected function buildMd5sum(array $data, array $md5_fields): string
    {
        // Returns: filtered array containing only the keys specified in $md5_fields
        $filtered = Arr::only($data, $md5_fields);
        return md5(strtolower(implode('', $filtered)));

        // $md5String = '';
        // foreach ($md5_fields as $field) {
        //     if (isset($data[$field])) {
        //         $md5String .= strtolower($data[$field]);
        //     }
        // }
        // return md5($md5String);
    }
}
