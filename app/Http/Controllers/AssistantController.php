<?php

namespace App\Http\Controllers;

use App\Services\BookActionExecutor;
use App\Services\GroqAssistant;
use Illuminate\Contracts\View\View;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
use Throwable;

class AssistantController extends Controller
{
    public function __construct(
        private readonly GroqAssistant $assistant,
        private readonly BookActionExecutor $executor,
    ) {
        // L'accesso e' protetto dal gruppo di rotte con middleware 'auth'.
    }

    public function form(): View
    {
        return view('assistant.chat', [
            'question' => '',
            'answer' => null,
            'error' => null,
            'action' => false,
            'confirmPending' => false,
        ]);
    }

    public function ask(Request $request): View|JsonResponse
    {
        $data = $request->validate([
            'question' => ['required', 'string', 'max:500'],
        ], [
            'question.required' => 'Scrivi una domanda.',
            'question.max' => 'La domanda deve essere piu corta (massimo 500 caratteri).',
        ]);

        $userId = (int) $request->user()->id;
        $answer = null;
        $error = null;
        $action = false;

        // Una nuova domanda annulla un'eventuale conferma rimasta in sospeso.
        $request->session()->forget('assistant.pending');

        try {
            $result = $this->assistant->ask($data['question'], $userId);

            if ($result['type'] === 'action') {
                $tool = (string) ($result['tool'] ?? '');
                $arguments = (array) ($result['arguments'] ?? []);

                // L'eliminazione richiede conferma esplicita dell'utente.
                if ($tool === 'delete_book') {
                    $message = $this->executor->previewDelete($arguments, $userId);
                    $request->session()->put('assistant.pending', [
                        'tool' => $tool,
                        'arguments' => $arguments,
                        'user_id' => $userId,
                    ]);

                    return $this->respond($request, [
                        'type' => 'confirm',
                        'text' => $message,
                    ], $data['question'], $message, null, true, true);
                }

                $action = true;
                $answer = $this->executor->execute($tool, $arguments, $userId);

                return $this->respond($request, [
                    'type' => 'action',
                    'text' => $answer,
                ], $data['question'], $answer, null, true);
            }

            $answer = (string) $result['text'];

            return $this->respond($request, [
                'type' => 'answer',
                'text' => $answer,
            ], $data['question'], $answer, null, false);
        } catch (ValidationException $e) {
            $error = 'Dati non validi: '.collect($e->errors())->flatten()->first();
        } catch (\RuntimeException $e) {
            $error = $e->getMessage();
        } catch (Throwable $e) {
            report($e);                         // il dettaglio resta nei log, non nella pagina
            $error = 'Si e\' verificato un errore. Riprova piu tardi.';
        }

        return $this->respond($request, [
            'type' => 'error',
            'text' => $error,
        ], $data['question'], null, $error, $action);
    }

    public function confirm(Request $request): View|JsonResponse
    {
        $data = $request->validate([
            'confirm' => ['required', 'boolean'],
        ]);

        $pending = $request->session()->pull('assistant.pending');

        if (! is_array($pending) || (int) ($pending['user_id'] ?? 0) !== (int) $request->user()->id) {
            $payload = ['type' => 'error', 'text' => 'Nessuna operazione in attesa di conferma.'];

            return $request->expectsJson()
                ? response()->json($payload, 409)
                : view('assistant.chat', ['question' => '', 'answer' => null, 'error' => $payload['text'], 'action' => false, 'confirmPending' => false]);
        }

        if (! $data['confirm']) {
            $payload = ['type' => 'answer', 'text' => 'Operazione annullata.'];

            return $request->expectsJson()
                ? response()->json($payload)
                : view('assistant.chat', ['question' => '', 'answer' => $payload['text'], 'error' => null, 'action' => false, 'confirmPending' => false]);
        }

        try {
            $message = $this->executor->execute(
                (string) ($pending['tool'] ?? ''),
                (array) ($pending['arguments'] ?? []),
                (int) $request->user()->id
            );

            $payload = ['type' => 'action', 'text' => $message];

            return $request->expectsJson()
                ? response()->json($payload)
                : view('assistant.chat', ['question' => '', 'answer' => $message, 'error' => null, 'action' => true, 'confirmPending' => false]);
        } catch (ValidationException $e) {
            $message = 'Dati non validi: '.collect($e->errors())->flatten()->first();
        } catch (\RuntimeException $e) {
            $message = $e->getMessage();
        } catch (Throwable $e) {
            report($e);
            $message = 'Si e\' verificato un errore. Riprova piu tardi.';
        }

        $payload = ['type' => 'error', 'text' => $message];

        return $request->expectsJson()
            ? response()->json($payload)
            : view('assistant.chat', ['question' => '', 'answer' => null, 'error' => $message, 'action' => false, 'confirmPending' => false]);
    }

    private function respond(Request $request, array $payload, string $question, ?string $answer, ?string $error, bool $action, bool $confirmPending = false): View|JsonResponse
    {
        if ($request->expectsJson()) {
            return response()->json($payload);
        }

        return view('assistant.chat', [
            'question' => $question,
            'answer' => $answer,
            'error' => $error,
            'action' => $action,
            'confirmPending' => $confirmPending,
        ]);
    }
}

