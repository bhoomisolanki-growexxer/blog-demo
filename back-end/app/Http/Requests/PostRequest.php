<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class PostRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize()
    {
        return true; // Authorization is handled by policies
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        $rules = [
            'title' => 'required|string|max:255',
            'slug' => 'required|string|max:255',
            'content' => 'required|string',
            'user_id' => 'required|integer|exists:users,id',
            'category_id' => 'nullable|integer|exists:categories,id',
            'status' => 'required|string|in:draft,published,archived',
            'published_at' => 'nullable|date',
            'featured_image' => 'nullable|string|max:255',
            'views' => 'nullable|integer|min:0',
            'likes' => 'nullable|integer|min:0',
            'comments_count' => 'nullable|integer|min:0'
        ];

        // If updating, make some fields optional
        if ($this->isMethod('PUT') || $this->isMethod('PATCH')) {
            $rules['title'] = 'sometimes|required|string|max:255';
            $rules['content'] = 'sometimes|required|string';
            $rules['slug'] = 'sometimes|required|string|max:255';
            $rules['user_id'] = 'sometimes|required|integer|exists:users,id';
            $rules['status'] = 'sometimes|required|string|in:draft,published,archived';
        }

        return $rules;
    }
}
