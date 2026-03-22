<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class UpdateTravelRequestStatusRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        $travelRequest = $this->route('travelRequest');
        
        if (!$travelRequest) {
            return false;
        }

        // Simplificando autorização. As regras rígidas já estão no Service.
        // Permitimos passar pela request se ele for dono ou admin. O Service barra o resto.
        return $this->user()->isAdmin() || $this->user()->id === $travelRequest->user_id;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'status' => [
                'required', 
                \Illuminate\Validation\Rule::enum(\App\Enums\TravelRequestStatus::class)
            ],
        ];
    }

    /**
     * Get the error messages for the defined validation rules.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'status.required' => 'The status field is required.',
            'status.Illuminate\Validation\Rules\Enum' => 'The selected status is invalid. Valid options are: requested, approved, canceled.',
        ];
    }
}
