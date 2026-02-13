<?php

namespace App\Http\Controllers;

use App\Http\Requests\TranscribeAudioRequest;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Http;
use Illuminate\View\View;

class TranscriptionController extends Controller
{
    /**
     * Show the audio upload form.
     */
    public function create(): View
    {
        return view('transcription.create');
    }

    /**
     * Handle the audio file upload and transcription.
     */
    public function store(TranscribeAudioRequest $request): JsonResponse|RedirectResponse
    {
        $audioFile = $request->file('audio');

        try {
            $response = Http::withToken(config('services.openai.api_key'))
                ->attach('file', file_get_contents($audioFile->getRealPath()), $audioFile->getClientOriginalName())
                ->post('https://api.openai.com/v1/audio/transcriptions', [
                    'model' => 'whisper-1',
                ]);

            if ($response->failed()) {
                return $this->handleError($request, $response->json('error.message', 'Transcription failed'));
            }

            $transcription = $response->json('text');

            if ($request->expectsJson()) {
                return response()->json([
                    'success' => true,
                    'transcription' => $transcription,
                ]);
            }

            return redirect()
                ->route('transcription.create')
                ->with('transcription', $transcription)
                ->with('success', 'Audio transcribed successfully!');
        } catch (\Exception $e) {
            return $this->handleError($request, $e->getMessage());
        }
    }

    /**
     * Handle error responses.
     */
    protected function handleError(TranscribeAudioRequest $request, string $message): JsonResponse|RedirectResponse
    {
        if ($request->expectsJson()) {
            return response()->json([
                'success' => false,
                'message' => $message,
            ], 422);
        }

        return redirect()
            ->route('transcription.create')
            ->withErrors(['audio' => $message])
            ->withInput();
    }
}
