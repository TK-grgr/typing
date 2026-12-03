<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Override;

class QuestionRequest extends FormRequest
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
            'level'      => ['required'],
            'text'      =>['required'],
        ];
    }

    public function withValidator($validator): void
    {
        $validator->after(function ($validator) {

            // ゲームタイピングのみ
            if ((int)$this->level !== 2) {
                return;
            }

            // 読み未入力
            if (blank($this->reading)) {
                $validator->errors()->add(
                    'reading',
                    '読みを入力してください。'
                );
                return;
            }

            $textLines = preg_split("/\r\n|\n|\r/", trim($this->text ?? ''));
            $readingLines = preg_split("/\r\n|\n|\r/", trim($this->reading ?? ''));
            if((int)$this->type !== 2){
                if (count($textLines) !== count($readingLines)) {
                    $validator->errors()->add(
                        'reading',
                        '問題文と読みの行数が一致していません。'
                    );
                }
            }
        });
    }

    #[Override]
    public function messages():array
    {
        return [
            
        'required' => ':attributeは必須です。',
        'max'      => ':attributeは:max文字以内である必要があります。',
        ];
    }
    #[Override]
    public function attributes():array
    {
        return ['title' => '名称','type'=>'問題種別','level'=>'モード','text'=>'問題文' ];
    }
}
