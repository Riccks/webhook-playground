<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Webhook Playground</title>
    <!-- Tailwind CSS via CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-900 text-slate-100 font-sans antialiased h-screen flex flex-col">

    <!-- Header Topo -->
    <header class="bg-slate-800 border-b border-slate-700 p-4 flex justify-between items-center">
        <div class="flex items-center gap-2">
            <span class="text-xl">⚡</span>
            <h1 class="font-bold text-lg text-indigo-400">Webhook Playground</h1>
        </div>
        <div class="flex items-center gap-2 bg-slate-950 px-3 py-1.5 rounded-lg border border-slate-700">
            <span class="text-xs font-semibold text-slate-400">SEU ENDPOINT:</span>
            <code id="webhookUrl" class="text-xs text-emerald-400 font-mono">
                {{ url('/api/webhooks/receive/' . $token) }}
            </code>
            <button onclick="copyUrl()" class="ml-2 bg-indigo-600 hover:bg-indigo-500 text-white text-xs px-2 py-1 rounded transition">
                Copiar
            </button>
        </div>
        <a href="{{ url('/') }}" class="bg-slate-700 hover:bg-slate-600 text-xs px-3 py-1.5 rounded text-slate-200 transition">
            + Nova Sessão
        </a>
    </header>

    <!-- Conteúdo Principal Dashboard -->
    <div class="flex-1 flex overflow-hidden">
        
        <!-- Sidebar Esquerda: Lista de Webhooks -->
        <div class="w-1/3 border-r border-slate-800 bg-slate-900/50 flex flex-col">
            <div class="p-3 bg-slate-800/50 border-b border-slate-800 text-xs font-bold text-slate-400 uppercase tracking-wider">
                Requisições Recebidas ({{ $logs->count() }})
            </div>
            
            <div class="flex-1 overflow-y-auto divide-y divide-slate-800">
                @forelse($logs as $index => $log)
                    <div onclick="selectLog({{ $log->id }})" 
                         class="p-4 hover:bg-slate-800/80 cursor-pointer transition border-l-4 {{ $index === 0 ? 'border-indigo-500 bg-slate-800/40' : 'border-transparent' }}">
                        <div class="flex justify-between items-start mb-1">
                            <span class="inline-block px-2 py-0.5 text-[10px] font-bold rounded bg-emerald-500/10 text-emerald-400 border border-emerald-500/20">
                                POST
                            </span>
                            <span class="text-[11px] text-slate-500 font-mono">
                                {{ $log->created_at->format('H:i:s') }}
                            </span>
                        </div>
                        <div class="text-sm font-semibold text-slate-200 truncate">
                            {{ $log->event_type }}
                        </div>
                        <div class="text-xs text-slate-400 mt-1 flex items-center gap-2">
                            <span>Origem: <strong class="text-slate-300">{{ $log->source }}</strong></span>
                        </div>
                    </div>
                @empty
                    <div class="p-8 text-center text-slate-500 text-sm">
                        Nenhum webhook recebido ainda.<br>
                        Mande um disparo para a URL no topo para testar!
                    </div>
                @endforelse
            </div>
        </div>

        <!-- Área Direita: Detalhes do JSON e Payload -->
        <div class="flex-1 flex flex-col bg-slate-950 p-6 overflow-y-auto">
            @if($logs->count() > 0)
                @php $firstLog = $logs->first(); @endphp
                <div class="mb-4 flex justify-between items-center border-b border-slate-800 pb-4">
                    <div>
                        <h2 class="text-lg font-bold text-slate-200">Evento: {{ $firstLog->event_type }}</h2>
                        <span class="text-xs text-slate-400 font-mono">ID Log: #{{ $firstLog->id }} | Data: {{ $firstLog->created_at }}</span>
                    </div>
                    <span class="px-2 py-1 text-xs font-semibold rounded bg-indigo-500/10 text-indigo-400 border border-indigo-500/20">
                        Status: {{ strtoupper($firstLog->status) }}
                    </span>
                </div>

                <div class="flex-1 flex flex-col gap-4">
                    <div>
                        <h3 class="text-xs font-bold text-slate-400 uppercase tracking-wider mb-2">Payload (JSON)</h3>
                        <pre class="bg-slate-900 border border-slate-800 rounded-lg p-4 font-mono text-sm text-emerald-400 overflow-x-auto"><code>{{ json_encode($firstLog->payload, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES) }}</code></pre>
                    </div>
                </div>
            @else
                <div class="flex-1 flex flex-col items-center justify-center text-slate-600">
                    <span class="text-4xl mb-2">🔍</span>
                    <p class="text-sm">Aguardando o envio de dados via Postman ou serviço externo...</p>
                </div>
            @endif
        </div>

    </div>

    <!-- Script de auxilio para copiar URL -->
    <script>
        function copyUrl() {
            const urlText = document.getElementById('webhookUrl').innerText.trim();
            navigator.clipboard.writeText(urlText);
            alert('URL do Webhook copiada para a área de transferência!');
        }
    </script>
    <!-- Auto-refresh a cada 3 segundos -->
    <script>
        setInterval(() => {
            window.location.reload();
        }, 5000);
    </script>
</body>
</body>
</html>