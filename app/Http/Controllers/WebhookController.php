<?php

namespace App\Http\Controllers;

use App\Models\WebhookLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;


class WebhookController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
    }
    public function createSession()
    {
        $token = (string) Str::uuid();
        return redirect()->route('webhook.inspect', ['token' => $token]);
    }
    public function inspect($token)
    {
        $logs = WebhookLog::where('token', $token)
        ->latest()
        ->get();

        return view('playground', compact('token', 'logs'));
    }

    public function getLog($token, $id)
    {
        $log = WebhookLog::where('token', $token)
            ->where('id', $id)
            ->first();

        if (!$log) {
            return response()->json(['error' => 'Log not found'], 404);
        }

        return response()->json($log);
    }
    public function handle(Request $request, $token)
    {
        $log = WebhookLog::create([
            'token' => $token,
            'source' => $request->header('X-Source', 'unknow'),
            'event_type' => $request->input('event', 'generic.event'),
            'payload' => $request->all(),
            'status' => 'pending'
        ]);

        $discordUrl = env('DISCORD_WEBHOOK_URL');

        Http::post($discordUrl, [
            'content' => "**Novo webhook recebido na API**\n" .
                        "**Token:** {$token}\n" .
                        "**Origem:** {$log->source}\n" .
                         "**Evento:** {$log->event_type}\n" .
                         "**Log ID:** {$log->id}"
        ]);

        $log->update(['status' => 'processed']);

        return response()->json([
            'message' => 'Webhook recebido com sucesso!',
            'token' => $token,
            'log_id' => $log->id
        ], 202);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
