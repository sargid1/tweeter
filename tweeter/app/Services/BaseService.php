<?php

namespace App\Services;

use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Auth;

class BaseService
{
    protected function buildMd5sum(array $data, array $md5_fields): string
    {
        // Returns: filtered array containing only the keys specified in $md5_fields
        $filtered = Arr::only($data, $md5_fields);
        return md5(strtolower(implode('', $filtered)));
    }

    protected function getAuthDetails(): array
    {
        return [
            'user_id'     => Auth::id(),
            'email'       => Auth::user()->email,
            'firstname'   => Auth::user()->firstname,
            'lastname'    => Auth::user()->lastname,
            'profile'     => Auth::user()->profile,
            'profile_url' => Auth::user()->profile_url,
        ];
    }
}
