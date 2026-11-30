<?php

namespace App\Http\Requests;

use App\Models\Keahlian;

class UpdateKeahlianRequest extends StoreKeahlianRequest
{
    public function authorize(): bool
    {
        /** @var Keahlian|null $keahlian */
        $keahlian = $this->route('keahlian');

        return $keahlian !== null && ($this->user()?->can('update', $keahlian) ?? false);
    }
}
