<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class ReviewAgreementRequest extends FormRequest
{
    public function authorize(): bool
    {
        $agreement = $this->route('agreement');
        $user = $this->user();
        
        if (!$agreement) return false;
        
        if ($user->role === 'Admin') return true;
        
        return $agreement->branch_id === $user->branch_id;
    }

    public function rules(): array
    {
        return [];
    }
}
