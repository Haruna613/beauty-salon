<?php

return [
    'required' => ':attribute を入力してください。',
    'email' => '正しいメールアドレスの形式で入力してください。',
    'attributes' => [
        'email' => 'メールアドレス',
        'password' => 'パスワード',
    ],
    'custom' => [
        'email' => [
            'required' => 'メールアドレスは必須項目です。',
        ],
    ],
];
