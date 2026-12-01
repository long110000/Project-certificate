<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title') - NUBB Certificate System</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>body { font-family: 'Inter', sans-serif; }</style>
</head>
<body class="bg-gradient-to-br from-[#071e44] via-[#0a2d52] to-[#051629] antialiased">
    <header class="bg-[#071e44] border-b border-white/10 shadow-xl">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6">
            <div class="flex items-center gap-4">
                <div class="w-16 h-16 rounded-full bg-white/10 border border-white/20 flex items-center justify-center shadow-lg">
                    <img src="{{ asset('nubb-transparent.png') }}" alt="NUBB Logo" class="w-12 h-12 object-contain">
                </div>
                <div>
                    <p class="text-sm uppercase tracking-[0.35em] text-[#aac7ff] font-semibold">NUBB</p>
                    <h1 class="text-2xl font-bold text-white">National University of Battambang</h1>
                    <p class="text-xs text-white/70 mt-1">វិទ្យាស្ថានជាតិពហុបច្ចេកវិទ្យា</p>
                </div>
            </div>
        </div>
    </header>

    <div class="min-h-[calc(100vh-150px)] flex flex-col items-center justify-center p-6 py-16">
        <div class="w-full max-w-md bg-white rounded-[2rem] shadow-2xl border border-white/10 p-10">
            <div class="text-center mb-8 border-b border-gray-100 pb-8">
                <div class="inline-flex items-center justify-center w-14 h-14 rounded-full bg-[#071e44]/10 border border-[#071e44]/20 mb-4">
                    <svg class="w-8 h-8 text-[#071e44]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                </div>
                <p class="text-xs uppercase tracking-[0.35em] text-[#071e44] font-semibold">NUBB</p>
                <h2 class="text-2xl font-bold text-gray-900 mt-2">@yield('title')</h2>
            </div>
            @yield('content')
        </div>
    </div>

    <footer class="bg-[#071e44]/50 text-white text-center py-4 text-xs border-t border-white/10 mt-auto">
        <p>&copy; 2024 National University of Battambang | Certificate Verification System</p>
    </footer>

    <script>
        function toggleVisibility(id) {
            const input = document.getElementById(id);
            const icon = document.getElementById('icon-' + id);
            if (input.type === 'password') {
                input.type = 'text';
                icon.innerHTML = '<path stroke-linecap="round" stroke-linejoin="round" d="M3.98 8.223A10.477 10.477 0 0 0 1.934 12C3.226 16.338 7.244 19.5 12 19.5c.993 0 1.953-.138 2.863-.395M6.228 6.228A10.451 10.451 0 0 1 12 4.5c4.756 0 8.773 3.162 10.065 7.498a10.522 10.522 0 0 1-4.293 5.774M6.228 6.228 3 3m3.228 3.228 3.65 3.65m7.894 7.894L21 21m-3.228-3.228-3.65-3.65m0 0a3 3 0 1 0-4.243-4.243m4.242 4.242L9.88 9.88" />';
            } else {
                input.type = 'password';
                icon.innerHTML = '<path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 0 1 0-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178Z" /><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" />';
            }
        }

        function checkStrength(password) {
            const bar = document.getElementById('strength-bar');
            const text = document.getElementById('strength-text');
            if (!bar || !text) return;

            if (password.length === 0) {
                bar.style.width = '0%';
                text.innerText = '';
                return;
            }

            let score = 0;
            if (password.length >= 8) score++;
            if (/[A-Z]/.test(password)) score++;
            if (/[0-9]/.test(password)) score++;
            if (/[^A-Za-z0-9]/.test(password)) score++;

            const levels = [
                { label: 'Too Weak', color: 'bg-red-500', text: 'text-red-600', width: '20%' },
                { label: 'Weak', color: 'bg-orange-400', text: 'text-orange-500', width: '40%' },
                { label: 'Fair', color: 'bg-yellow-400', text: 'text-yellow-500', width: '60%' },
                { label: 'Good', color: 'bg-blue-400', text: 'text-blue-500', width: '80%' },
                { label: 'Strong', color: 'bg-green-500', text: 'text-green-600', width: '100%' }
            ];

            const level = levels[score];
            bar.className = `h-full transition-all duration-300 ${level.color}`;
            bar.style.width = level.width;
            text.innerText = level.label;
            text.className = `text-xs mt-1 font-medium ${level.text}`;
        }
    </script>
</body>
</html>
