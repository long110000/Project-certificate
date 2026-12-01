@extends('layouts.app')

@section('title', 'Issue New Certificate')
@section('subtitle', 'Fill in the student details to generate a verified certificate.')

@section('content')
@php
    $selectedCertificateType = old('certificate_type', $certificateType ?? request('type', 'temporary'));
    $isOfficial = $selectedCertificateType === 'official';
@endphp

<div class="max-w-4xl mx-auto">
    <div class="rounded-[2rem] bg-[#071e44] text-white p-8 mb-8 shadow-xl border border-white/10">
        <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
            <div>
                <p class="text-xs uppercase tracking-[0.35em] text-[#aac7ff] font-semibold">Issue New Certificate</p>
                <h1 class="mt-2 text-3xl md:text-4xl font-extrabold">
                    {{ $isOfficial ? 'Official Certificate' : 'Temporary Certificate' }}
                </h1>
                <p class="mt-3 text-sm text-white/80">
                    {{ $isOfficial ? 'Create the final verified certificate record.' : 'Create a temporary certificate record for student verification.' }}
                </p>
            </div>
            <div class="inline-flex items-center gap-3 rounded-full border border-white/20 bg-white/10 px-4 py-3 text-sm font-semibold text-white">
                <svg class="w-5 h-5 text-[#aac7ff]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
                {{ $isOfficial ? 'Certificate ពិត' : 'Certificate បណ្តោះអាសន្ន' }}
            </div>
        </div>
    </div>

    <form action="{{ route('certificates.store') }}" method="POST" class="bg-white shadow-lg border border-gray-200 rounded-2xl p-10">
        @csrf
        <input type="hidden" name="certificate_type" id="certificate_type" value="{{ $selectedCertificateType }}">
        <div class="mb-8 pb-6 border-b border-gray-100">
            <h2 class="text-2xl font-bold text-gray-900">Student Information</h2>
            <p class="text-sm text-gray-600 mt-2">Please fill in all required fields accurately</p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <!-- Khmer Name -->
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-2">Student Name (Khmer)</label>
                <input type="text" name="name_kh" value="{{ old('name_kh') }}" required 
                    class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-[#071e44] focus:border-transparent outline-none transition">
                @error('name_kh') <p class="text-red-500 text-xs mt-1 font-medium">{{ $message }}</p> @enderror
            </div>

            <!-- English Name -->
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-2">Student Name (Latin/English)</label>
                <input type="text" name="name_en" value="{{ old('name_en') }}" required 
                    class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-[#071e44] focus:border-transparent outline-none transition uppercase">
                @error('name_en') <p class="text-red-500 text-xs mt-1 font-medium">{{ $message }}</p> @enderror
            </div>

            <!-- Gender -->
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-2">Gender</label>
                <select name="gender" required class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-[#071e44] focus:border-transparent outline-none transition">
                    <option value="">Select Gender</option>
                    <option value="ប្រុស">Male (ប្រុស)</option>
                    <option value="ស្រី">Female (ស្រី)</option>
                </select>
            </div>

            <!-- Date of Birth -->
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-2">Date of Birth</label>
                <input type="text" name="dob" placeholder="e.g., ០១ មករា ២០០០" value="{{ old('dob') }}" required 
                    class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-[#071e44] focus:border-transparent outline-none transition">
            </div>

            <!-- Father Name -->
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-2">Father's Name (Khmer)</label>
                <input type="text" name="father_name" value="{{ old('father_name') }}" required 
                    class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-[#071e44] focus:border-transparent outline-none transition">
                @error('father_name') <p class="text-red-500 text-xs mt-1 font-medium">{{ $message }}</p> @enderror
            </div>

            <!-- Mother Name -->
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-2">Mother's Name (Khmer)</label>
                <input type="text" name="mother_name" value="{{ old('mother_name') }}" required 
                    class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-[#071e44] focus:border-transparent outline-none transition">
                @error('mother_name') <p class="text-red-500 text-xs mt-1 font-medium">{{ $message }}</p> @enderror
            </div>

            <!-- Major -->
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-2">Major / Skill</label>
                <input type="text" name="major" value="{{ old('major') }}" required 
                    class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-[#071e44] focus:border-transparent outline-none transition">
                @error('major') <p class="text-red-500 text-xs mt-1 font-medium">{{ $message }}</p> @enderror
            </div>

            <!-- Academic Year -->
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-2">Academic Year</label>
                <input type="text" name="year" placeholder="e.g., ២០២០-២០២៤" value="{{ old('year') }}" required 
                    class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-[#071e44] focus:border-transparent outline-none transition">
                @error('year') <p class="text-red-500 text-xs mt-1 font-medium">{{ $message }}</p> @enderror
            </div>

            <!-- Birth Place -->
            <div class="md:col-span-2">
                <label class="block text-sm font-semibold text-gray-700 mb-2">Place of Birth</label>
                <input type="text" name="birth_place" value="{{ old('birth_place') }}" 
                    class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-[#071e44] focus:border-transparent outline-none transition">
            </div>

            <!-- Rector Name -->
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-2">Rector Name</label>
                <input type="text" name="rector_name" value="{{ old('rector_name', 'បណ្ឌិត សុខ ឃន') }}" required 
                    class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-[#071e44] focus:border-transparent outline-none transition">
            </div>

            <!-- Issue Date -->
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-2">Defense / Issue Date</label>
                <input type="text" name="issue_date" placeholder="e.g., ១០ ឧសភា ២០២៦" value="{{ old('issue_date') }}"
                    class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-[#071e44] focus:border-transparent outline-none transition">
                @error('issue_date') <p class="text-red-500 text-xs mt-1 font-medium">{{ $message }}</p> @enderror
            </div>
        </div>

        <div class="mt-10 pt-8 border-t border-gray-100 flex justify-end gap-4">
            <a href="{{ route('certificates.create') }}" class="inline-flex items-center px-6 py-3 border border-gray-300 rounded-xl text-gray-700 font-bold hover:bg-gray-50 transition">
                Cancel
            </a>
            <button type="submit" class="inline-flex items-center gap-2 px-8 py-3 bg-[#071e44] hover:bg-[#0a2d52] text-white font-bold rounded-xl transition shadow-lg">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path></svg>
                Generate Certificate
            </button>
        </div>
    </form>
</div>
@endsection
