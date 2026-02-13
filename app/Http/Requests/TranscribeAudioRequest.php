<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class TranscribeAudioRequest extends FormRequest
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
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'audio' => [
                'required',
                'file',
                'mimes:mp3,mp4,mpeg,mpga,m4a,wav,webm',
                'max:25600', // 25MB max
            ],
        ];
    }

    /**
     * Get custom error messages for validator errors.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'audio.required' => 'Please select an audio file to transcribe.',
            'audio.file' => 'The uploaded file is not valid.',
            'audio.mimes' => 'The audio file must be in one of the following formats: MP3, MP4, MPEG, MPGA, M4A, WAV, or WEBM.',
            'audio.max' => 'The audio file must not exceed 25MB.',
        ];
    }
}
