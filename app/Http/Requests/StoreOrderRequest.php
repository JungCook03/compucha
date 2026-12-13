<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreOrderRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:100'],
            'phone' => ['required', 'string', 'regex:/^[0-9+()\s.\-]{8,20}$/'],
            'flavor' => ['required', Rule::in(array_keys(config('koms.flavors')))],
            'quantity' => ['required', 'integer', 'min:1', 'max:99'],
            'note' => ['nullable', 'string', 'max:1000'],
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => 'Bạn cho KOMS biết tên nhé.',
            'name.max' => 'Tên tối đa 100 ký tự.',
            'phone.required' => 'Cần số điện thoại để KOMS liên hệ.',
            'phone.regex' => 'Số điện thoại chưa đúng định dạng.',
            'flavor.required' => 'Chọn một hương vị nhé.',
            'flavor.in' => 'Hương vị không hợp lệ.',
            'quantity.required' => 'Bạn muốn bao nhiêu lon?',
            'quantity.integer' => 'Số lượng phải là số.',
            'quantity.min' => 'Ít nhất 1 lon.',
            'quantity.max' => 'Tối đa 99 lon mỗi đơn.',
            'note.max' => 'Ghi chú tối đa 1000 ký tự.',
        ];
    }

    /**
     * Quay lại đúng vị trí form khi có lỗi.
     */
    protected function getRedirectUrl(): string
    {
        return url()->previous().'#order';
    }
}
