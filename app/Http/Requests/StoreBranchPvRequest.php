<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreBranchPvRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth()->check();
    }

    public function rules(): array
    {
        return [
            'branch_id' => 'required|exists:branches,id',
            'pv_number' => 'required|string|max:50',
            'pv_date' => 'required|date',
            'qualification_level' => 'required|string|max:100',
            'training_start_date' => 'required|date',
            'training_end_date' => 'required|date|after_or_equal:training_start_date',
            'training_organization_mode' => 'nullable|string|max:150',
            'management_mode' => 'nullable|string|max:150',
            'branch_manager' => 'nullable|string|max:150',
            'foreign_trainees_count' => 'nullable|integer|min:0',
            'special_needs_count' => 'nullable|integer|min:0',
        ];
    }

    public function messages(): array
    {
        return [
            'branch_id.required' => 'يرجى تحديد الفوج/الفرع المعني.',
            'branch_id.exists' => 'الفوج المحدد غير موجود في قاعدة البيانات.',
            'pv_number.required' => 'يرجى إدخال رقم المحضر الرسمي.',
            'pv_date.required' => 'يرجى إدخال تاريخ المحضر.',
            'training_start_date.required' => 'يرجى تحديد تاريخ بداية التكوين.',
            'training_end_date.required' => 'يرجى تحديد تاريخ نهاية التكوين.',
            'training_end_date.after_or_equal' => 'تاريخ نهاية التكوين يجب أن يكون متأخراً عن تاريخ البداية.',
        ];
    }
}
