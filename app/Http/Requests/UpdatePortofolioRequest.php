<?php

namespace App\Http\Requests;

use App\Models\Portofolio;

class UpdatePortofolioRequest extends StorePortofolioRequest
{
    public function authorize(): bool
    {
        $portofolio = $this->route('portofolio');

        return $portofolio !== null && ($this->user()?->can('update', $portofolio) ?? false);
    }
}
