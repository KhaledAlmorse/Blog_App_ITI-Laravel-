<?php

namespace App\Http\Requests;

use App\Rules\MaxPostsPerUser;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class StorePostRequest extends FormRequest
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
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'title' => 'required|string|min:3|unique:posts,title',
            'description' => 'required|string|min:10',
            'user_id' => ['required', 'exists:users,id', new MaxPostsPerUser], // ← add rule here
            'image' => 'nullable|image|mimes:jpg,png|max:2048',
        ];
    }

    public function messages(): array
    {
        return [
            'title.required' => 'The title is required',
            'title.string' => 'The title must be a string',
            'title.min' => 'The title must be at least 3 characters',
            'title.unique' => 'The title must be unique',
            'description.required' => 'The description is required',
            'description.string' => 'The description must be a string',
            'description.min' => 'The description must be at least 10 characters',
            'user_id.required' => 'The user id is required',
            'user_id.exists' => 'The user id must be exists',
        ];
    }
}
