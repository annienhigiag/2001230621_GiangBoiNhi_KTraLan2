<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Validation Language Lines (Tiếng Việt)
    |--------------------------------------------------------------------------
    */

    'accepted'             => 'Trường :attribute phải được chấp nhận.',
    'active_url'           => 'Trường :attribute không phải là một URL hợp lệ.',
    'after'                => 'Trường :attribute phải là một ngày sau ngày :date.',
    'alpha'                => 'Trường :attribute chỉ có thể chứa các chữ cái.',
    'alpha_dash'           => 'Trường :attribute chỉ có thể chứa chữ cái, số và dấu gạch ngang.',
    'alpha_num'            => 'Trường :attribute chỉ có thể chứa chữ cái và số.',
    'array'                => 'Trường :attribute phải là một mảng.',
    'before'               => 'Trường :attribute phải là một ngày trước ngày :date.',
    'between'              => [
        'numeric' => 'Trường :attribute phải nằm trong khoảng :min đến :max.',
        'file'    => 'Dung lượng tệp :attribute phải từ :min đến :max KB.',
        'string'  => 'Trường :attribute phải chứa từ :min đến :max ký tự.',
        'array'   => 'Trường :attribute phải có từ :min đến :max phần tử.',
    ],
    'boolean'              => 'Trường :attribute phải là true hoặc false.',
    'confirmed'            => 'Giá trị xác nhận trường :attribute không khớp.',
    'date'                 => 'Trường :attribute không phải là định dạng ngày hợp lệ.',
    'email'                => 'Trường :attribute phải là một địa chỉ email hợp lệ.',
    'exists'               => 'Giá trị đã chọn trong trường :attribute không hợp lệ.',
    'image'                => 'Trường :attribute phải là định dạng hình ảnh.',
    'max'                  => [
        'numeric' => 'Trường :attribute không được lớn hơn :max.',
        'file'    => 'Dung lượng tệp :attribute không được vượt quá :max KB.',
        'string'  => 'Trường :attribute không được vượt quá :max ký tự.',
        'array'   => 'Trường :attribute không được có nhiều hơn :max phần tử.',
    ],
    'mimes'                => 'Trường :attribute phải là tệp có định dạng: :values.',
    'min'                  => [
        'numeric' => 'Trường :attribute phải tối thiểu là :min.',
        'file'    => 'Dung lượng tệp :attribute phải tối thiểu là :min KB.',
        'string'  => 'Trường :attribute phải có tối thiểu :min ký tự.',
        'array'   => 'Trường :attribute phải có tối thiểu :min phần tử.',
    ],
    'numeric'              => 'Trường :attribute phải là một số.',
    'required'             => 'Trường :attribute không được để trống.',
    'string'               => 'Trường :attribute phải là một chuỗi ký tự.',
    'unique'               => 'Giá trị trường :attribute đã tồn tại trong hệ thống.',

    'attributes' => [
        'name'                  => 'Họ tên',
        'email'                 => 'Địa chỉ Email',
        'password'              => 'Mật khẩu',
        'password_confirmation' => 'Xác nhận mật khẩu',
        'title'                 => 'Tiêu đề',
        'body'                  => 'Nội dung',
        'image'                 => 'Hình ảnh',
    ],
];
