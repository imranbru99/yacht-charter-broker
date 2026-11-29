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
            'q' => 'yacht charter broker fort lauderdale marina crew',
            'a' => 'Azurekeel runs charter briefs, marina desks, crew stacks, Bahamas-Keys itineraries, provisioning routing, and charter-week support for Fort Lauderdale and South Florida clients.',
        ],
        [
            'q' => 'charter brief vessel season party',
            'a' => 'Azurekeel stores marina windows and the first crew hold with the brief.',
        ],
        [
            'q' => 'marina desk slip loa notes',
            'a' => 'Marina jobs publish call times and dock contacts.',
        ],
        [
            'q' => 'charter itinerary weather marina windows',
            'a' => 'Itinerary jobs attach meal windows and marina checks.',
        ],
        [
            'q' => 'fort lauderdale south florida yacht service area',
            'a' => 'We serve Fort Lauderdale, South Florida yacht clients, and US charter clubs.',
        ],
        [
            'q' => 'cost price yacht charter brief estimate',
            'a' => 'Fees depend on vessel class and season. Azurekeel quotes after the brief.',
        ],
        [
            'q' => 'whatsapp yacht charter status',
            'a' => 'Message Azurekeel on WhatsApp or call (954) 555-1404 for charter status.',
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
            'blog' => "Write a concise blog post outline and intro for a yacht charter broker about: {$prompt}",
            'description' => "Write a compelling service description for a yacht charter broker: {$prompt}",
            'automation' => "Suggest 5 practical AI automations for a yacht charter broker ERP related to: {$prompt}",
            'troubleshoot' => "Troubleshoot this yacht charter broker operations issue with clear steps: {$prompt}",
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

        return 'Thanks for reaching Azurekeel Yacht Brokers. We run Fort Lauderdale marina and crew boards. Ask about planning - or call (954) 555-1404.';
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
                        'content' => 'You are the Azurekeel Yacht Brokers assistant for a Fort Lauderdale, FL yacht charter broker. Be concise about marinas, crews, and provisioning. Never invent vessel availability or weather guarantees.',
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
                            ['text' => "You are the Azurekeel Yacht Brokers assistant for a Fort Lauderdale, FL yacht charter broker. Be concise about marinas, crews, and provisioning. Never invent vessel availability or weather guarantees.
{$message}"],
                        ],
                    ],
                ],
            ]);

        $response->throw();

        return (string) data_get($response->json(), 'candidates.0.content.parts.0.text', 'Unable to generate a response.');
    }
}
