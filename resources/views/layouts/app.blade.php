<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title') - Certificate System</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>body { font-family: 'Inter', sans-serif; }</style>
</head>
<body class="bg-gradient-to-b from-[#f8f9fa] to-[#e9ecef] antialiased">
    @php
        $selectedCertificateType = request('type', old('certificate_type', $certificateType ?? 'temporary'));
    @endphp
    <nav class="bg-[#071e44] text-white shadow-lg sticky top-0 z-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex h-16 items-center justify-between gap-4">
                <div class="flex items-center gap-3">
                    <div class="w-12 h-12 rounded-full bg-white/10 border border-white/20 flex items-center justify-center shadow-sm">
                        <img src="{{ asset('nubb-transparent.png') }}" alt="NUBB Logo" class="w-8 h-8 object-contain">
                    </div>
                    <div>
                        <p class="text-xs uppercase tracking-[0.35em] text-[#aac7ff] font-semibold">NUBB</p>
                        <p class="text-base font-bold leading-tight">វិទ្យាស្ថានជាតិពហុបច្ចេកវិទ្យា</p>
                    </div>
                </div>

                <div class="hidden md:flex flex-1 justify-center">
                    <p class="text-sm font-semibold text-[#aac7ff]">Certificate Management System</p>
                </div>

                <div class="flex items-center gap-3">
                    <label class="hidden md:flex items-center gap-2 rounded-full border border-white/20 bg-white/10 px-3 py-2 text-xs font-semibold text-white">
                        <span>Certificate</span>
                        <select
                            class="bg-[#071e44] text-white text-xs font-bold outline-none"
                            onchange="window.location='{{ route('certificates.create') }}?type=' + this.value"
                        >
                            <option value="temporary" @selected($selectedCertificateType === 'temporary')>បណ្តោះអាសន្ន</option>
                            <option value="official" @selected($selectedCertificateType === 'official')>ពិត</option>
                        </select>
                    </label>
                    <a href="{{ route('certificates.create', ['type' => $selectedCertificateType]) }}" class="hidden sm:inline-flex items-center gap-2 px-3 py-2 rounded-full border border-white/20 bg-white/10 text-sm text-white hover:bg-white/15 transition">
                        New Certificate
                    </a>
                    <a href="{{ route('certificates.index') }}" class="hidden sm:inline-flex items-center gap-2 px-3 py-2 rounded-full border border-white/20 bg-white/10 text-sm text-white hover:bg-white/15 transition">
                        My Certificates
                    </a>
                    <button type="button" onclick="document.getElementById('mobile-menu').classList.toggle('hidden')" class="inline-flex items-center justify-center p-2 rounded-lg bg-white/10 hover:bg-white/15 transition">
                        <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path>
                        </svg>
                    </button>
                </div>
            </div>
        </div>

        <div class="hidden" id="mobile-menu">
            <div class="pt-2 pb-3 space-y-1 px-4">
                <a href="{{ route('certificates.create', ['type' => 'temporary']) }}" class="block rounded-lg px-4 py-2 text-sm font-medium text-white hover:bg-white/10">Certificate បណ្តោះអាសន្ន</a>
                <a href="{{ route('certificates.create', ['type' => 'official']) }}" class="block rounded-lg px-4 py-2 text-sm font-medium text-white hover:bg-white/10">Certificate ពិត</a>
                <a href="{{ route('certificates.index') }}" class="block rounded-lg px-4 py-2 text-sm font-medium text-white hover:bg-white/10">My Certificates</a>
            </div>
        </div>
    </nav>

    <main class="py-12">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            @yield('content')
        </div>
    </main>

    <footer class="bg-[#071e44]/50 text-white text-center py-6 text-xs border-t border-[#071e44]/20 mt-16">
        <p>&copy; 2024 National University of Battambang | Certificate Verification System</p>
    </footer>
</body>
</html>
