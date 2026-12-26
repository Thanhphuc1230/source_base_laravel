<?php

namespace App\Http\Requests\Admin;

use App\Models\ContactChannel;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ContactChannelRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:120'],
            'type' => ['required', 'string', Rule::in(array_keys(ContactChannel::TYPES))],
            'value' => [
                'required',
                'string',
                'max:255',
                function (string $attribute, mixed $value, \Closure $fail) {
                    $normalized = strtolower(trim((string) $value));
                    if (str_starts_with($normalized, 'javascript:') || str_starts_with($normalized, 'data:') || str_starts_with($normalized, 'vbscript:')) {
                        $fail('Giá trị liên kết không hợp lệ vì lý do bảo mật.');
                    }
                },
            ],
            'avatar' => ['nullable', 'image', 'mimes:jpeg,png,jpg,webp,gif', 'max:2048'],
            'icon_class' => ['nullable', 'string', 'max:80', 'regex:/^[a-zA-Z0-9\s\-]+$/'],
            'bg_color' => ['nullable', 'string', 'max:20', 'regex:/^#[0-9a-fA-F]{3,8}$/'],
            'pulse' => ['nullable', 'boolean'],
            'open_new_tab' => ['nullable', 'boolean'],
            'status' => ['nullable', 'boolean'],
            'remove_avatar' => ['nullable', 'boolean'],
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => 'Vui lòng nhập tên hiển thị của kênh liên hệ.',
            'type.required' => 'Vui lòng chọn loại kênh liên hệ.',
            'value.required' => 'Vui lòng nhập số điện thoại, email hoặc đường dẫn.',
            'avatar.image' => 'Ảnh đại diện phải là tệp hình ảnh hợp lệ.',
            'avatar.mimes' => 'Chỉ hỗ trợ định dạng ảnh: jpeg, png, jpg, webp, gif.',
            'avatar.max' => 'Dung lượng ảnh không được vượt quá 2MB.',
            'icon_class.regex' => 'Class icon chỉ được chứa chữ cái, số, khoảng trắng và dấu gạch ngang.',
            'bg_color.regex' => 'Mã màu nền phải theo định dạng hex hợp lệ (VD: #dc2626).',
        ];
    }
}
