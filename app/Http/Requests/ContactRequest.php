<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Override;

class ContactRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'title'      => ['required','max:255'],
            'type'     => ['required'],
            'opinion'      =>['required','max:300'],
        ];
    }
    #[Override]
    public function messages():array
    {
        return [
        'required' => ':attributeは必須です。',
        'integer'  => ':attributeは数値である必要があります。',
        'max'      => ':attributeは:max文字以内である必要があります。',
        ];
    }
    #[Override]
    public function attributes():array
    {
        return ['title' => 'タイトル','type'=>'タイプ','opinion'=>'詳細'];
    }
}
