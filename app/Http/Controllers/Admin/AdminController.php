<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;

abstract class AdminController extends Controller
{
    // দুই ভাষায় ভুলের বার্তা
    protected function msgs(): array
    {
        return [
            'required' => __('messages.v_required'),
            'email' => __('messages.v_email'),
            'unique' => __('messages.v_unique'),
            'password.min' => __('messages.v_min'),
            'numeric' => __('admin.v_number'),
            'exists' => __('messages.v_required'),
            'in' => __('messages.v_required'),
            'max' => __('admin.v_max'),
            'min' => __('admin.v_number'),
        ];
    }
}
