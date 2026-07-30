<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreSurveyResponseRequest extends FormRequest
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
     */
    public function rules(): array
    {
        return [
            // Step 1
            'gender'           => ['required', 'string', 'in:M,F'],
            'wilaya_id'        => ['required', 'integer', 'exists:wilayas,id'],
            'specialite_name' => ['required', 'string', 'max:150'],
            'age_group'        => ['required', 'string', 'in:15-18,19-25,26-35,36+'],
            'current_status'   => ['required', 'string', 'in:student,job_seeker,employed,freelancer'],
            'education_level'  => ['required', 'string', 'in:primary,secondary,university,none'],

            // Step 2
            'referral_source'  => ['required', 'string', 'in:family_friends,institution,social_media,media,other'],

            // Step 3 (Ratings 1 to 5)
            'ratings'                               => ['required', 'array'],
            'ratings.rating_content'                => ['required', 'integer', 'between:1,5'],
            'ratings.rating_instructor_tech'        => ['required', 'integer', 'between:1,5'],
            'ratings.rating_knowledge_transfer'    => ['required', 'integer', 'between:1,5'],
            'ratings.rating_time_punctuality'       => ['required', 'integer', 'between:1,5'],
            'ratings.rating_equipment_status'       => ['required', 'integer', 'between:1,5'],
            'ratings.rating_equipment_suitability'  => ['required', 'integer', 'between:1,5'],
            'ratings.rating_safety'                 => ['required', 'integer', 'between:1,5'],
            'ratings.rating_raw_materials'          => ['required', 'integer', 'between:1,5'],
            'ratings.rating_duration'               => ['required', 'integer', 'between:1,5'],

            // Step 4 (Impact)
            'impact_answers'                            => ['required', 'array'],
            'impact_answers.impact_benefit'             => ['required', 'string', 'in:high,medium,low'],
            'impact_answers.impact_sustainable_job'     => ['required', 'string', 'in:yes,maybe,no'],
            'impact_answers.impact_further_training'    => ['required', 'string', 'in:yes,maybe,no'],
            'impact_answers.impact_started_business'    => ['required', 'string', 'in:started,planning,not_yet'],

            // Step 5 (Overall Rating & Notes)
            'overall_score'     => ['required', 'integer', 'between:0,10'],
            'recommend'         => ['required', 'string', 'in:yes,maybe,no'],
            'suggested_period'  => ['nullable', 'string', 'max:100'],
            'positive_notes'    => ['nullable', 'string', 'max:1000'],
            'improvement_notes' => ['nullable', 'string', 'max:1000'],
            'difficulties_notes'=> ['nullable', 'string', 'max:1000'],

            // Telemetry
            'completion_time_seconds' => ['nullable', 'integer', 'min:0', 'max:7200'],
        ];
    }

    /**
     * Get custom Arabic validation messages.
     */
    public function messages(): array
    {
        return [
            'gender.required'           => 'يرجى تحديد الجنس.',
            'wilaya_id.required'        => 'يرجى اختيار ولاية الإقامة.',
            'specialite_name.required'  => 'يرجى تحديد التخصص.',
            'age_group.required'        => 'يرجى اختيار الفئة العمرية.',
            'current_status.required'   => 'يرجى تحديد الوضعية الحالية.',
            'education_level.required'  => 'يرجى تحديد المستوى الدراسي.',
            'referral_source.required'  => 'يرجى إجابة كيف تعرفت على برنامج صنعة.',
            'ratings.*.required'        => 'جميع تقييمات التكوين مطلوبة من 1 إلى 5.',
            'ratings.*.between'         => 'التقييم يجب أن يكون بين 1 و 5.',
            'impact_answers.*.required' => 'جميع أسئلة الأثر والنتائج مطلوبة.',
            'overall_score.required'    => 'يرجى إعطاء تقييم إجمالي من 0 إلى 10.',
            'overall_score.between'     => 'التقييم الإجمالي يجب أن يكون بين 0 و 10.',
            'recommend.required'        => 'يرجى إجابة هل توصي بالبرنامج.',
        ];
    }

    /**
     * Prepare data for validation (sanitize text inputs).
     */
    protected function prepareForValidation(): void
    {
        $this->merge([
            'specialite_name'  => strip_tags(trim((string)$this->specialite_name)),
            'positive_notes'    => strip_tags(trim((string)$this->positive_notes)),
            'improvement_notes' => strip_tags(trim((string)$this->improvement_notes)),
            'difficulties_notes'=> strip_tags(trim((string)$this->difficulties_notes)),
            'suggested_period'  => strip_tags(trim((string)$this->suggested_period)),
        ]);
    }
}
