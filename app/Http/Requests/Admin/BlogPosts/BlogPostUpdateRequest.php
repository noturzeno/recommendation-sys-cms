<?php

namespace App\Http\Requests\Admin\BlogPosts;

use Illuminate\Foundation\Http\FormRequest;

class BlogPostUpdateRequest extends FormRequest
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
            'title_en' => 'sometimes|required|string|max:255',
            'title_tc' => 'sometimes|required|string|max:255',
            'content_en' => 'sometimes|required|string',
            'content_tc' => 'sometimes|required|string',
            'excerpt' => 'nullable|string|max:500',
            'featured_image' => 'nullable|string|max:255',
            'meta_title_en' => 'nullable|string|max:255',
            'meta_title_tc' => 'nullable|string|max:255',
            'meta_description_en' => 'nullable|string|max:500',
            'meta_description_tc' => 'nullable|string|max:500',
            'status' => 'sometimes|required|string|in:draft,published,archived',
            'published_at' => 'nullable|date',
        ];
    }

    /**
     * Get custom error messages for validation rules.
     */
    public function messages(): array
    {
        return [
            'title_en.required' => 'English title is required',
            'title_tc.required' => 'Traditional Chinese title is required',
            'content_en.required' => 'English content is required',
            'content_tc.required' => 'Traditional Chinese content is required',
            'status.in' => 'Status must be draft, published, or archived',
        ];
    }
}
