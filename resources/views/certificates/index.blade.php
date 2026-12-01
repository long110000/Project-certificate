@extends('layouts.app')

@section('title', 'My Certificates')
@section('subtitle', 'Certificates issued by your account.')

@section('content')
@php
    $filters = [
        'all' => 'All',
        'temporary' => 'Temporary',
        'official' => 'Official',
    ];
@endphp

<div class="max-w-6xl mx-auto">
    <div class="bg-white border border-gray-200 rounded-2xl shadow-lg overflow-hidden">
        <div class="px-6 py-5 border-b border-gray-100 flex flex-col md:flex-row md:items-center md:justify-between gap-4">
            <div>
                <p class="text-xs uppercase tracking-[0.28em] text-[#4267a7] font-bold">Certificate Storage</p>
                <h1 class="mt-2 text-2xl font-extrabold text-gray-950">My Certificates</h1>
                <p class="mt-1 text-sm text-gray-600">Only certificates created by your account are shown here.</p>
            </div>
            <div class="flex flex-wrap items-center gap-2">
                @foreach($filters as $value => $label)
                    <a
                        href="{{ route('certificates.index', $value === 'all' ? [] : ['type' => $value]) }}"
                        class="inline-flex items-center rounded-full px-4 py-2 text-sm font-bold transition {{ $certificateType === $value ? 'bg-[#071e44] text-white' : 'bg-gray-100 text-gray-700 hover:bg-gray-200' }}"
                    >
                        {{ $label }}
                    </a>
                @endforeach
                <a href="{{ route('certificates.create') }}" class="inline-flex items-center rounded-full bg-[#0f7a44] px-4 py-2 text-sm font-bold text-white hover:bg-[#0c6538] transition">
                    New Certificate
                </a>
            </div>
        </div>

        @if($certificates->isEmpty())
            <div class="px-6 py-16 text-center">
                <p class="text-lg font-bold text-gray-900">No certificates yet</p>
                <p class="mt-2 text-sm text-gray-600">Create a certificate and it will be saved in this list automatically.</p>
                <a href="{{ route('certificates.create') }}" class="mt-6 inline-flex rounded-xl bg-[#071e44] px-5 py-3 text-sm font-bold text-white hover:bg-[#0a2d52] transition">
                    Create Certificate
                </a>
            </div>
        @else
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-100">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-extrabold uppercase tracking-wider text-gray-500">Student</th>
                            <th class="px-6 py-3 text-left text-xs font-extrabold uppercase tracking-wider text-gray-500">Type</th>
                            <th class="px-6 py-3 text-left text-xs font-extrabold uppercase tracking-wider text-gray-500">Major</th>
                            <th class="px-6 py-3 text-left text-xs font-extrabold uppercase tracking-wider text-gray-500">Issued</th>
                            <th class="px-6 py-3 text-right text-xs font-extrabold uppercase tracking-wider text-gray-500">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100 bg-white">
                        @foreach($certificates as $certificate)
                            <tr class="hover:bg-gray-50">
                                <td class="px-6 py-4">
                                    <div class="font-extrabold text-gray-950">{{ $certificate->name_en }}</div>
                                    <div class="mt-1 text-sm text-gray-600">{{ $certificate->name_kh }}</div>
                                </td>
                                <td class="px-6 py-4">
                                    <span class="inline-flex rounded-full px-3 py-1 text-xs font-extrabold {{ $certificate->certificate_type === 'official' ? 'bg-amber-100 text-amber-800' : 'bg-blue-100 text-blue-800' }}">
                                        {{ ucfirst($certificate->certificate_type ?? 'temporary') }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 text-sm font-semibold text-gray-700">{{ $certificate->major }}</td>
                                <td class="px-6 py-4 text-sm text-gray-600">{{ $certificate->issue_date }}</td>
                                <td class="px-6 py-4">
                                    <div class="flex justify-end gap-2">
                                        <a href="{{ route('template', ['id' => $certificate->id, 'type' => $certificate->certificate_type]) }}" class="rounded-lg border border-[#071e44] px-3 py-2 text-xs font-extrabold text-[#071e44] hover:bg-[#071e44] hover:text-white transition">
                                            View
                                        </a>
                                        <a href="{{ route('certificates.download', ['id' => $certificate->id, 'type' => $certificate->certificate_type]) }}" class="rounded-lg bg-[#071e44] px-3 py-2 text-xs font-extrabold text-white hover:bg-[#0a2d52] transition">
                                            PDF
                                        </a>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="px-6 py-4 border-t border-gray-100">
                {{ $certificates->links() }}
            </div>
        @endif
    </div>
</div>
@endsection
