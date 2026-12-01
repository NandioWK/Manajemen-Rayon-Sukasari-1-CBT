<?php

namespace App\Http\Requests\Manage;

use Illuminate\Foundation\Http\FormRequest;

class MasterDataRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isAdmin() ?? false;
    }

    private function config(): array
    {
        $cfg = config('master.'.$this->route('entity'));
        abort_unless($cfg, 404);

        return $cfg;
    }

    public function rules(): array
    {
        $id = $this->route('id') ?? 'NULL';
        $rules = [];

        foreach ($this->config()['fields'] as $field) {
            $rules[$field['name']] = array_map(
                fn ($r) => is_string($r) ? str_replace('{id}', (string) $id, $r) : $r,
                $field['rules'],
            );
        }

        return $rules;
    }

    public function attributes(): array
    {
        return collect($this->config()['fields'])->pluck('label', 'name')->all();
    }
}
