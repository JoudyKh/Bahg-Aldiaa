<?php

namespace App\Constants;

class Constants
{
    const ADMIN_ROLE = 'admin';
    const USER_ROLE = 'user';
    const TEACHER_ROLE = 'teacher';
    const MALE_GENDER = 'MALE';
    const FEMALE_GENDER = 'FEMALE';

    const SECTIONS_TYPES = [
        'sections' => [
            'attributes' => [
                'name',
                'image',
            ],
            'rules' => [
                'create' => [
                    'ar_name' => 'required',
                    'en_name' => 'required',
                    'is_special' => 'required|boolean',
                    'image' => 'required|mimes:jpeg,png,jpg,bmp',
                ],
                'update' => [
                    'ar_name' => 'nullable',
                    'en_name' => 'nullable',
                    'is_special' => 'boolean',
                    'image' => 'mimes:jpeg,png,jpg,bmp',
                ],
            ],
        ],

        'sub_sections' => [
            'attributes' => [
                'name',
                'image',
            ],
            'rules' => [
                'create' => [
                    'ar_name' => 'required',
                    'en_name' => 'required',
                    'is_special' => 'nullable|boolean',
                    'image' => 'required|mimes:jpeg,png,jpg,bmp',
                ],
                'update' => [
                    'ar_name' => 'nullable',
                    'en_name' => 'nullable',
                    'is_special' => 'boolean',
                    'image' => 'mimes:jpeg,png,jpg,bmp',
                ],
            ],
        ],
        //sub sub sections
        'ss_sections' => [
            'attributes' => [
                'name',
                'image',
            ],
            'rules' => [
                'create' => [
                    'ar_name' => 'required',
                    'en_name' => 'required',
                    'is_special' => 'nullable|boolean',
                    'image' => 'required|mimes:jpeg,png,jpg,bmp',
                ],
                'update' => [
                    'ar_name' => 'nullable',
                    'en_name' => 'nullable',
                    'is_special' => 'boolean',
                    'image' => 'mimes:jpeg,png,jpg,bmp',
                ],
            ],
        ],

    ];
    const ORDER_STATUSES = [
        'pending' => [
            'ar' => 'معلق',
            'en' => 'pending',
        ],
        'rejected' => [
            'ar' => 'مرفوض',
            'en' => 'rejected',
        ],
        'preparing' => [
            'ar' => 'قيد التحضير',
            'en' => 'preparing',
        ],
        'completed' => [
            'ar' => 'مكتمل',
            'en' => 'completed',
        ],
    ];

    const IMAGE_SLIDER_TYPES = ['home', 'about'];
    const CHAT_STATUSES = ['1', '2'];
    const NEW_MESSAGE_NOTIFICATION_TYPE = 'NEW_MESSAGE';
    const NEW_MESSAGE_NOTIFICATION_STATE = '1';
}
