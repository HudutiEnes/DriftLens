<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ResourceRequest extends FormRequest
{
    // Ownership is checked in the controller, where the model is loaded.
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:1000'],
            'provider' => ['required', 'string', Rule::in(['aws', 'gcp', 'azure', 'oracle', 'ibm'])],
            'region' => ['required', 'string', 'max:64'],
            'os' => ['required', 'string', 'max:64'],
            'cpu_cores' => ['required', 'integer', 'min:1', 'max:128'],
            'memory_mb' => ['required', 'integer', 'min:1', 'max:1048576'],
            'storage_gb' => ['required', 'integer', 'min:1', 'max:65536'],
            'type' => ['required', 'string', Rule::in(['vm', 'database', 'storage'])],
            'status' => ['required', 'string', Rule::in(['running', 'stopped', 'terminated'])],
        ];
    }
}
