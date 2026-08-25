<!DOCTYPE html>
<html lang="en" oncontextmenu="return false">
<!-- [Head section same as before] -->
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>NIS Secure Viewer - RESTRICTED</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        html, body, iframe { -webkit-touch-callout: none; @if(!$document->is_printable) user-select: none; @endif }
        .watermark-container { position: fixed; top: 0; left: 0; width: 100vw; height: 100vh; pointer-events: none; z-index: 60; display: flex; flex-wrap: wrap; align-content: center; justify-content: center; overflow: hidden; opacity: 0.3; mix-blend-mode: multiply; }
        .watermark-text { transform: rotate(-45deg); color: rgba(100, 100, 100, 0.3); font-weight: 900; font-size: 1.2rem; text-transform: uppercase; margin: 50px; text-align: center; }
        #blur-overlay { backdrop-filter: blur(20px); }
        @media print { header, #blur-overlay, #desc-panel { display: none !important; } main { height: 100vh !important; width: 100vw !important; margin: 0 !important; padding: 0 !important; } * { -webkit-print-color-adjust: exact !important; print-color-adjust: exact !important; } }
        @if(!$document->is_printable) @media print { body { display: none !important; } } @endif
    </style>
</head>
<body class="bg-gray-900 h-screen flex flex-col overflow-hidden relative">

    <div id="blur-overlay" class="fixed inset-0 z-[100] bg-black/95 hidden flex-col items-center justify-center text-center transition-opacity">
        <h2 class="text-2xl font-bold text-white uppercase tracking-widest">Security Mode Active</h2>
    </div>

    <div class="watermark-container">
        @for($i = 0; $i < 20; $i++)
            <div class="watermark-text">TOP SECRET<br><span class="text-sm">VIEWED BY: {{ auth()->check() ? auth()->user()->service_number : 'UNAUTHORIZED' }}</span><br><span class="text-[10px]">{{ request()->ip() }}</span><br>{{ now()->format('d M Y H:i') }}</div>
        @endfor
    </div>

    @if(!isset($isShared) || !$isShared)
    <header class="bg-green-800 text-white px-6 py-2 z-50 flex justify-between items-center shrink-0 border-b border-green-900">
        <div><h1 class="text-sm font-black uppercase tracking-widest text-white">NIS Cyber Command</h1></div>
        <div class="flex gap-3">
            @if($document->is_printable) <button onclick="window.print()" class="bg-white text-green-800 px-4 py-1.5 rounded text-xs font-bold uppercase">Print Document</button> @endif
            @auth <a href="{{ route('dashboard') }}" class="bg-red-600 text-white px-4 py-1.5 rounded text-xs font-bold uppercase">Exit Secure Mode</a> @endauth
        </div>
    </header>
    @endif

    <!-- NEW: Description Panel -->
    @if($document->description)
    <div id="desc-panel" class="bg-slate-800 text-white p-4 shrink-0 z-40 border-b border-slate-700 shadow-md">
        <h4 class="text-[10px] font-black text-green-400 uppercase tracking-widest mb-1 flex items-center gap-2">
            <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
            Operational Message
        </h4>
        <p class="text-sm font-medium leading-relaxed max-w-6xl">{{ $document->description }}</p>
    </div>
    @endif

    <main class="flex-grow w-full h-full relative z-10 bg-gray-900 flex justify-center items-center">
        <iframe src="{{ $streamUrl }}#toolbar={{ $document->is_printable ? '1' : '0' }}&navpanes=0&scrollbar=0&view=FitH" class="w-full h-full border-none" style="pointer-events: auto;"></iframe>
        <div class="absolute inset-0 z-20 pointer-events-none"></div>
    </main>

    <script>
        window.addEventListener('blur', () => { document.getElementById('blur-overlay').classList.replace('hidden', 'flex'); });
        window.addEventListener('focus', () => { document.getElementById('blur-overlay').classList.replace('flex', 'hidden'); });
        setInterval(() => { if (document.hasFocus()) { try { navigator.clipboard.writeText("WARNING: CLASSIFIED."); } catch (e) {} } }, 1000);
        @if(!$document->is_printable || (isset($isShared) && $isShared))
            document.addEventListener('keydown', e => {
                const allowedKeys =[32, 33, 34, 35, 36, 38, 40]; 
                if (!allowedKeys.includes(e.keyCode) && !((e.ctrlKey || e.metaKey) && (e.keyCode === 80 || e.keyCode === 83))) { e.preventDefault(); return false; }
                if ((e.ctrlKey || e.metaKey) && e.keyCode === 80) { e.preventDefault(); return false; }
            }, true);
            window.onbeforeprint = () => { document.body.innerHTML = "<h1>PRINTING PROHIBITED</h1>"; throw "Disabled"; };
        @endif
        document.addEventListener('contextmenu', e => e.preventDefault());
    </script>
</body>
</html>