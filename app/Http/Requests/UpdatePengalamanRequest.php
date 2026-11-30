<?php

namespace App\Http\Requests;

use App\Models\Pengalaman;

class UpdatePengalamanRequest extends StorePengalamanRequest
{
    public function authorize(): bool
    {
        /** @var Pengalaman|null $pengalaman */
        $pengalaman = $this->route('pengalaman');

        return $pengalaman !== null && ($this->user()?->can('update', $pengalaman) ?? false);
    }
}
