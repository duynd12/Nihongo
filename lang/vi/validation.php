<?php

/*
 * Vietnamese messages for the validation rules the app uses. Any rule not listed
 * here falls back to the English message (APP_FALLBACK_LOCALE).
 */
return [
    'accepted' => 'Bạn cần đồng ý với :attribute.',
    'array' => ':Attribute không hợp lệ.',
    'boolean' => ':Attribute phải là đúng hoặc sai.',
    'confirmed' => ':Attribute nhập lại không khớp.',
    'current_password' => 'Mật khẩu hiện tại không đúng.',
    'email' => ':Attribute phải là một địa chỉ email hợp lệ.',
    'exists' => ':Attribute đã chọn không tồn tại.',
    'image' => ':Attribute phải là một hình ảnh.',
    'in' => ':Attribute đã chọn không hợp lệ.',
    'integer' => ':Attribute phải là số nguyên.',
    'lowercase' => ':Attribute phải viết thường.',
    'max' => [
        'file' => ':Attribute không được lớn hơn :max KB.',
        'numeric' => ':Attribute không được lớn hơn :max.',
        'string' => ':Attribute không được dài quá :max ký tự.',
        'array' => ':Attribute không được có quá :max mục.',
    ],
    'mimes' => ':Attribute phải là tệp dạng: :values.',
    'min' => [
        'file' => ':Attribute phải lớn hơn :min KB.',
        'numeric' => ':Attribute phải từ :min trở lên.',
        'string' => ':Attribute phải có ít nhất :min ký tự.',
        'array' => ':Attribute phải có ít nhất :min mục.',
    ],
    'numeric' => ':Attribute phải là số.',
    'password' => [
        'letters' => ':Attribute phải có ít nhất một chữ cái.',
        'mixed' => ':Attribute phải có cả chữ hoa và chữ thường.',
        'numbers' => ':Attribute phải có ít nhất một chữ số.',
        'symbols' => ':Attribute phải có ít nhất một ký tự đặc biệt.',
        'uncompromised' => ':Attribute này đã từng bị lộ trong một vụ rò rỉ dữ liệu. Hãy chọn mật khẩu khác.',
    ],
    'required' => 'Vui lòng nhập :attribute.',
    'string' => ':Attribute phải là chuỗi ký tự.',
    'unique' => ':Attribute này đã được sử dụng.',
    'url' => ':Attribute phải là một đường dẫn hợp lệ.',

    'attributes' => [
        'name' => 'họ và tên',
        'email' => 'email',
        'password' => 'mật khẩu',
        'password_confirmation' => 'mật khẩu nhập lại',
        'current_password' => 'mật khẩu hiện tại',
        'code' => 'mã xác thực',
        'recovery_code' => 'mã khôi phục',
    ],
];
