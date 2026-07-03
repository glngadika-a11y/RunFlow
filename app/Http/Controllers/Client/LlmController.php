<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use App\Models\Event;
use App\Models\PesertaEvent;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class LlmController extends Controller
{
    public function chat(Request $request, Event $event)
    {
        $this->authorize('view', $event);

        $request->validate([
            'pertanyaan' => 'required|string|max:1000',
        ]);

        $contextData = $this->buildContext($event);
        $systemPrompt = $this->buildSystemPrompt($event, $contextData);

        try {
            $answer = $this->callLlmApi($systemPrompt, $request->pertanyaan);
        } catch (\Exception $e) {
            Log::error('LLM Error: ' . $e->getMessage());
            $answer = 'Maaf, asisten AI sedang tidak tersedia. Silakan coba beberapa saat lagi.';
        }

        if ($request->expectsJson()) {
            return response()->json(['answer' => $answer]);
        }

        return back()->with('llm_answer', $answer)->with('llm_question', $request->pertanyaan);
    }

    private function buildContext(Event $event): array
    {
        $peserta = PesertaEvent::where('id_event', $event->id)->get();

        $genderCount = $peserta->groupBy('gender')->map->count()->toArray();
        $kategoriCount = $peserta->groupBy('kategori')->map->count()->toArray();

        $usiaBuckets = ['<20' => 0, '20-25' => 0, '26-30' => 0, '31-35' => 0, '36-40' => 0, '>40' => 0];
        foreach ($peserta as $p) {
            if ($p->usia < 20) $usiaBuckets['<20']++;
            elseif ($p->usia <= 25) $usiaBuckets['20-25']++;
            elseif ($p->usia <= 30) $usiaBuckets['26-30']++;
            elseif ($p->usia <= 35) $usiaBuckets['31-35']++;
            elseif ($p->usia <= 40) $usiaBuckets['36-40']++;
            else $usiaBuckets['>40']++;
        }

        $progress = $event->progress()->get()->map(fn($p) => [
            'tahapan' => $p->nama_tahapan,
            'status' => $p->status_tahapan,
        ])->toArray();

        return [
            'kpi' => [
                'total_peserta' => $peserta->count(),
                'target_peserta' => $event->target_peserta,
                'sisa_kuota' => max(0, $event->target_peserta - $peserta->count()),
                'rasio_capaian_persen' => $event->target_peserta > 0
                    ? round(($peserta->count() / $event->target_peserta) * 100, 1) : 0,
            ],
            'demografi_gender' => $genderCount,
            'demografi_kategori' => $kategoriCount,
            'demografi_usia' => $usiaBuckets,
            'event_progress' => $progress,
        ];
    }

    private function buildSystemPrompt(Event $event, array $context): string
    {
        $contextJson = json_encode($context, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);

        return <<<PROMPT
Kamu adalah RunFlow Analytics Assistant, asisten cerdas yang terintegrasi di dalam dashboard manajemen acara lari.
Tugas utamamu adalah membantu Client (penyelenggara event) memahami data pendaftar, memantau KPI, dan memberikan saran strategis.

Aturan Respons:
1. Gunakan HANYA data yang diberikan dalam konteks JSON di bawah ini untuk menjawab pertanyaan.
2. Jangan mengarang data (no hallucination). Jika data tidak tersedia, sampaikan secara faktual.
3. Berikan jawaban yang ringkas dan gunakan bullet points untuk insight.
4. Jika pertanyaan tidak relevan dengan manajemen event lari atau data ini, tolak dengan sopan.
5. Gunakan Bahasa Indonesia yang profesional.

Informasi Event Saat Ini:
- Nama Event: {$event->nama_event}
- Kategori: {$event->kategori_event}
- Tanggal: {$event->tanggal_event->format('d F Y')}
- Status: {$event->status_event}

Data Konteks (JSON):
{$contextJson}
PROMPT;
    }

    private function callLlmApi(string $systemPrompt, string $userMessage): string
    {
        $provider = config('services.llm.provider', 'gemini');
        $apiKey = config('services.llm.api_key');

        if (empty($apiKey)) {
            return $this->getFallbackResponse($userMessage);
        }

        if ($provider === 'gemini') {
            return $this->callGemini($apiKey, $systemPrompt, $userMessage);
        }

        return $this->callOpenAI($apiKey, $systemPrompt, $userMessage);
    }

    private function callGemini(string $apiKey, string $systemPrompt, string $userMessage): string
    {
        $url = "https://generativelanguage.googleapis.com/v1beta/models/gemini-1.5-flash:generateContent?key={$apiKey}";

        $response = Http::timeout(30)->post($url, [
            'system_instruction' => ['parts' => [['text' => $systemPrompt]]],
            'contents' => [['role' => 'user', 'parts' => [['text' => $userMessage]]]],
            'generationConfig' => ['temperature' => 0.3, 'maxOutputTokens' => 1024],
        ]);

        if ($response->failed()) {
            throw new \Exception('Gemini API error: ' . $response->body());
        }

        return $response->json('candidates.0.content.parts.0.text', 'Tidak ada respons dari AI.');
    }

    private function callOpenAI(string $apiKey, string $systemPrompt, string $userMessage): string
    {
        $response = Http::withToken($apiKey)
            ->timeout(30)
            ->post('https://api.openai.com/v1/chat/completions', [
                'model' => 'gpt-4o-mini',
                'messages' => [
                    ['role' => 'system', 'content' => $systemPrompt],
                    ['role' => 'user', 'content' => $userMessage],
                ],
                'temperature' => 0.3,
                'max_tokens' => 1024,
            ]);

        if ($response->failed()) {
            throw new \Exception('OpenAI API error: ' . $response->body());
        }

        return $response->json('choices.0.message.content', 'Tidak ada respons dari AI.');
    }

    private function getFallbackResponse(string $question): string
    {
        return "**[Mode Demo - API Key belum dikonfigurasi]**\n\nPertanyaan Anda: \"{$question}\"\n\nUntuk mengaktifkan fitur AI Analytics, silakan konfigurasi `LLM_API_KEY` di file `.env`.";
    }
}
