<?php

namespace App\Services;

use App\Models\ChatLog;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;

class AiService
{
    /** @var array<int, array{q: string, a: string}> */
    protected array $faq = [
        [
            'q' => 'pelvic floor therapy clinic nashville',
            'a' => 'CoreHarbor provides postpartum recovery, bladder coaching, and pelvic rehab across Nashville.',
        ],
        [
            'q' => 'postpartum recovery pelvic therapy',
            'a' => 'Postpartum jobs publish scar or mobility notes, lifting guidance, and next-stage goals.',
        ],
        [
            'q' => 'bladder and bowel coaching clinic',
            'a' => 'Coaching visits tie tracking tools and home strategies to practical daily routines.',
        ],
        [
            'q' => 'pelvic pain therapy support',
            'a' => 'Pain support plans attach symptom-response notes and tolerance progressions.',
        ],
        [
            'q' => 'nashville franklin brentwood middle tennessee',
            'a' => 'We serve Nashville, Franklin, Brentwood, and Middle Tennessee.',
        ],
        [
            'q' => 'cost price pelvic floor therapy estimate',
            'a' => 'Fees depend on visit type and plan length. CoreHarbor quotes after evaluation.',
        ],
        [
            'q' => 'whatsapp pelvic therapy appointment',
            'a' => 'Message CoreHarbor on WhatsApp or call (615) 555-0963 for appointment status.',
        ],
    ];

    public function chat(string $message, ?string $sessionId = null): array
    {
        $reply = null;
        $source = 'demo';

        if ($key = config('services.openai.key')) {
            try {
                $reply = $this->callOpenAi($message, $key);
                $source = 'openai';
            } catch (\Throwable) {
                $reply = null;
            }
        }

        if (! $reply && ($gemini = config('services.gemini.key'))) {
            try {
                $reply = $this->callGemini($message, $gemini);
                $source = 'gemini';
            } catch (\Throwable) {
                $reply = null;
            }
        }

        if (! $reply) {
            $reply = $this->demoReply($message);
            $source = 'demo';
        }

        ChatLog::query()->create([
            'session_id' => $sessionId,
            'message' => $message,
            'reply' => $reply,
            'source' => $source,
        ]);

        return ['reply' => $reply, 'source' => $source];
    }

    public function generate(string $type, string $prompt): string
    {
        $message = match ($type) {
            'blog' => "Write a concise blog post outline and intro for a pelvic floor therapy clinic about: {$prompt}",
            'description' => "Write a compelling service description for a pelvic floor therapy clinic: {$prompt}",
            'automation' => "Suggest 5 practical AI automations for a pelvic floor therapy clinic ERP related to: {$prompt}",
            'troubleshoot' => "Troubleshoot this pelvic floor therapy clinic operations issue with clear steps: {$prompt}",
            default => $prompt,
        };

        $result = $this->chat($message);

        return $result['reply'];
    }

    protected function demoReply(string $message): string
    {
        $hay = Str::lower($message);
        $best = null;
        $bestScore = 0;

        foreach ($this->faq as $item) {
            $score = 0;
            foreach (explode(' ', $item['q']) as $word) {
                if ($word !== '' && str_contains($hay, $word)) {
                    $score++;
                }
            }
            if ($score > $bestScore) {
                $bestScore = $score;
                $best = $item['a'];
            }
        }

        if ($best && $bestScore > 0) {
            return $best;
        }

        return 'Thanks for reaching CoreHarbor Pelvic Floor Therapy. We run Nashville pelvic rehab, postpartum recovery, and bladder coaching plans. Ask about evaluations - or call (615) 555-0963.';
    }

    protected function callOpenAi(string $message, string $key): string
    {
        $response = Http::withToken($key)
            ->timeout(30)
            ->post('https://api.openai.com/v1/chat/completions', [
                'model' => config('services.openai.model', 'gpt-4o-mini'),
                'messages' => [
                    [
                        'role' => 'system',
                        'content' => 'You are the CoreHarbor Pelvic Floor Therapy assistant for a Nashville, TN pelvic floor therapy clinic. Be concise about postpartum recovery, bladder coaching, and return-to-function care. Never invent diagnoses or prescribe treatment.',
                    ],
                    ['role' => 'user', 'content' => $message],
                ],
                'temperature' => 0.4,
            ]);

        $response->throw();

        return (string) data_get($response->json(), 'choices.0.message.content', 'Unable to generate a response.');
    }

    protected function callGemini(string $message, string $key): string
    {
        $model = config('services.gemini.model', 'gemini-1.5-flash');
        $response = Http::timeout(30)
            ->post("https://generativelanguage.googleapis.com/v1beta/models/{$model}:generateContent?key={$key}", [
                'contents' => [
                    [
                        'parts' => [
                            ['text' => "You are the CoreHarbor Pelvic Floor Therapy assistant for a Nashville, TN pelvic floor therapy clinic. Be concise about postpartum recovery, bladder coaching, and return-to-function care. Never invent diagnoses or prescribe treatment.
{$message}"],
                        ],
                    ],
                ],
            ]);

        $response->throw();

        return (string) data_get($response->json(), 'candidates.0.content.parts.0.text', 'Unable to generate a response.');
    }
}
