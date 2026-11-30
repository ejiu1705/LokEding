<?php

namespace App\Http\Requests;

use App\Models\ProgramStudi;
use Illuminate\Validation\Rule;

class UpdateProgramStudiRequest extends StoreProgramStudiRequest
{
    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        /** @var ProgramStudi $prodi */
        $prodi = $this->route('prodi');

        return [
            'kode_prodi' => ['required', 'string', 'max:20', Rule::unique('program_studis', 'kode_prodi')->ignore($prodi->id)],
            'nama' => ['required', 'string', 'max:120'],
            'fakultas' => ['required', 'string', 'max:120'],
            'jenjang' => ['required', 'string', Rule::in(['D3', 'D4', 'S1', 'S2'])],
        ];
    }
}
