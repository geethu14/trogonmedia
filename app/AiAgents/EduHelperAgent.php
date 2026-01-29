<?php

namespace App\AiAgents;

use Illuminate\Support\Facades\Session;

class EduHelperAgent
{
    public function chat(string $message): string
    {
        $history = Session::get('chat_history', []);
        $history[] = $message;
        Session::put('chat_history', $history);

        $msg = strtolower($message);

        if (str_contains($msg, 'solar')) {
            return $this->limit(
                "Hello! The solar system includes the Sun and planets like Earth, Mars, and Jupiter that orbit it due to gravity."
            );
        }

        if (str_contains($msg, 'fraction')) {
            return $this->limit(
                "Hello! Fractions represent parts of a whole. For example, one-half means one part out of two equal parts."
            );
        }

        if (str_contains($msg, 'water')) {
            return $this->limit(
                "Hello! The water cycle explains evaporation, condensation, rainfall, and collection of water back into rivers and oceans."
            );
        }

        return "I can only help with Solar System, Fractions, or Water Cycle for now 😊";
    }

    private function limit(string $text): string
    {
        return implode(' ', array_slice(explode(' ', $text), 0, 60));
    }
}
