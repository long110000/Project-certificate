@extends('layouts.certificate')

@section('title', 'Official Certificate')

@section('content')
@php
    $studentNameKh = $name_kh ?? '';
    $studentNameEn = strtoupper($name_en ?? '');
    $certificateNo = 'NUBB-OFC-' . str_pad((string) ($id ?? 0), 5, '0', STR_PAD_LEFT);
    $hasLogo = file_exists(public_path('nubb-transparent.png'));
@endphp

<style>
    body { background: #eef2f7; }
    .official-page { min-height: 100vh; padding: 30px 16px; background: #eef2f7; font-family: 'Noto Serif Khmer', 'Khmer OS Siemreap', 'KhmerOS', 'DejaVu Serif', serif; color: #101f35; }
    .official-wrap { max-width: 980px; margin: 0 auto; }
    .screen-actions { display: flex; justify-content: space-between; align-items: center; gap: 12px; margin-bottom: 22px; }
    .screen-actions-group { display: flex; flex-wrap: wrap; gap: 10px; }
    .screen-action, .official-select { min-height: 38px; border-radius: 8px; border: 1px solid #071e44; background: #fff; color: #071e44; padding: 8px 14px; font-family: 'Inter', Arial, sans-serif; font-size: 13px; font-weight: 800; text-decoration: none; cursor: pointer; }
    .screen-action.primary { background: #071e44; color: #fff; }
    .official-certificate { position: relative; overflow: hidden; background: #fffdf7; border: 1px solid #c9a646; padding: 42px; box-shadow: 0 24px 70px rgba(15,23,42,.16); }
    .official-certificate:before { content: ""; position: absolute; inset: 18px; border: 5px double #b7923b; pointer-events: none; }
    .official-certificate:after { content: "NUBB"; position: absolute; left: 50%; top: 51%; transform: translate(-50%, -50%); color: rgba(7,30,68,.045); font-family: 'Cinzel', 'Times New Roman', serif; font-size: 126px; font-weight: 800; letter-spacing: 12px; white-space: nowrap; }
    .official-inner { position: relative; z-index: 1; min-height: 700px; border: 1px solid rgba(183,146,59,.45); padding: 30px 38px; }
    .official-top { display: table; width: 100%; margin-bottom: 22px; }
    .official-brand, .official-meta { display: table-cell; width: 35%; vertical-align: top; }
    .official-seal { display: table-cell; width: 30%; text-align: center; vertical-align: top; }
    .official-logo, .official-logo-fallback { width: 82px; height: 82px; border-radius: 50%; margin: 0 auto; }
    .official-logo { object-fit: contain; }
    .official-logo-fallback { display: flex; align-items: center; justify-content: center; background: #071e44; color: #f7d36d; font-family: 'Cinzel', serif; font-weight: 800; }
    .official-brand-kh { margin: 0; color: #071e44; font-size: 19px; font-weight: 800; line-height: 1.45; }
    .official-brand-en { margin: 5px 0 0; color: #59657a; font-family: 'Inter', Arial, sans-serif; font-size: 12px; font-weight: 700; letter-spacing: .08em; text-transform: uppercase; }
    .official-meta { text-align: right; color: #59657a; font-family: 'Inter', Arial, sans-serif; font-size: 12px; line-height: 1.7; }
    .official-kicker { margin: 0 0 8px; text-align: center; color: #9b7428; font-family: 'Inter', Arial, sans-serif; font-size: 12px; font-weight: 800; letter-spacing: .28em; text-transform: uppercase; }
    .official-title-kh { margin: 0; text-align: center; color: #071e44; font-size: 32px; font-weight: 800; line-height: 1.4; }
    .official-title-en { margin: 3px 0 0; text-align: center; color: #071e44; font-family: 'Cinzel', 'Times New Roman', serif; font-size: 35px; font-weight: 800; letter-spacing: .08em; text-transform: uppercase; }
    .official-rule { width: 230px; height: 3px; margin: 18px auto 24px; background: linear-gradient(90deg, transparent, #b7923b, transparent); }
    .official-body { max-width: 760px; margin: 0 auto; text-align: center; }
    .official-presented { margin: 0; color: #465366; font-size: 17px; line-height: 1.85; }
    .student-name-kh { margin: 14px 0 2px; color: #071e44; font-family: 'Khmer OS Moul Light', 'Khmer OS Muol Light', 'Khmer OS Siemreap', serif; font-size: 34px; font-weight: 400; line-height: 1.35; }
    .student-name-en { display: inline-block; margin: 0 auto 20px; padding: 0 28px 9px; color: #9b7428; border-bottom: 2px solid rgba(183,146,59,.45); font-family: 'Times New Roman', serif; font-size: 23px; font-weight: 700; letter-spacing: 0; }
    .official-statement { margin: 0 auto; color: #27364a; font-size: 18px; line-height: 2; }
    .official-record { margin: 30px 0 28px; border: 1px solid rgba(183,146,59,.42); background: rgba(255,251,239,.72); }
    .record-row { display: table; width: 100%; table-layout: fixed; }
    .record-row + .record-row { border-top: 1px solid rgba(183,146,59,.3); }
    .record-item { display: table-cell; padding: 16px 12px; text-align: center; border-right: 1px solid rgba(183,146,59,.24); vertical-align: middle; }
    .record-item:last-child { border-right: 0; }
    .record-label { display: block; color: #5f6f8d; font-family: 'Inter', Arial, sans-serif; font-size: 10px; font-weight: 800; letter-spacing: .14em; text-transform: uppercase; }
    .record-value { display: block; margin-top: 8px; color: #071e44; font-size: 16px; font-weight: 800; line-height: 1.45; }
    .record-value.khmer-moul { font-family: 'Khmer OS Moul Light', 'Khmer OS Muol Light', 'Khmer OS Siemreap', serif; font-weight: 400; }
    .record-value.khmer-simple { font-family: 'Khmer OS Siemreap', 'KhmerOS', serif; font-weight: 400; }
    .official-footer-grid { display: table; width: 100%; margin-top: 36px; }
    .verify-box, .signature-box { display: table-cell; width: 50%; vertical-align: bottom; }
    .verify-card { width: 210px; border: 1px solid rgba(7,30,68,.18); padding: 12px; background: rgba(7,30,68,.03); text-align: left; }
    .verify-qr { width: 92px; height: 92px; display: block; margin-bottom: 10px; background: #fff; border: 1px solid rgba(7,30,68,.16); padding: 5px; }
    .verify-code { margin: 0; color: #071e44; font-family: 'Inter', Arial, sans-serif; font-size: 12px; font-weight: 800; word-break: break-all; }
    .verify-url { margin: 6px 0 0; color: #667085; font-family: 'Inter', Arial, sans-serif; font-size: 10px; line-height: 1.4; word-break: break-all; }
    .signature-box { text-align: center; }
    .issued-date { margin: 0 0 56px; color: #334155; font-size: 15px; }
    .signature-line { width: 230px; margin: 0 auto 8px; border-top: 1px solid #071e44; }
    .rector-name { margin: 0; color: #071e44; font-size: 18px; font-weight: 800; }
    .rector-title { margin: 3px 0 0; color: #667085; font-family: 'Inter', Arial, sans-serif; font-size: 11px; font-weight: 800; letter-spacing: .12em; text-transform: uppercase; }

    @media print {
        @page { size: A4 portrait; margin: 10mm; }
        body, .official-page { background: #fff !important; }
        .screen-only { display: none !important; }
        .official-page { padding: 0; }
        .official-certificate { box-shadow: none; padding: 24px; }
        .official-inner { min-height: 0; padding: 24px 28px; }
    }
</style>

<div class="official-page">
    <div class="official-wrap">
        @empty($is_pdf)
            <div class="screen-actions screen-only">
                <div class="screen-actions-group">
                    <a href="{{ route('certificates.create', ['type' => 'official']) }}" class="screen-action">Back</a>
                    <button type="button" onclick="window.print()" class="screen-action">Print</button>
                    <select class="official-select" onchange="window.location='{{ route('template', ['id' => $id]) }}?type=' + this.value">
                        <option value="temporary">បណ្តោះអាសន្ន</option>
                        <option value="official" selected>ពិត</option>
                    </select>
                </div>
                <a href="{{ route('certificates.download', ['id' => $id, 'type' => 'official']) }}" class="screen-action primary">Download PDF</a>
            </div>
        @endempty

        <article class="official-certificate certificate-content">
            <div class="official-inner">
                <div class="official-top">
                    <div class="official-brand">
                        <p class="official-brand-kh">សាកលវិទ្យាល័យបាត់ដំបង</p>
                        <p class="official-brand-en">National University of Battambang</p>
                    </div>
                    <div class="official-seal">
                        @if($hasLogo)
                            <img src="{{ asset('nubb-transparent.png') }}" alt="NUBB Logo" class="official-logo">
                        @else
                            <div class="official-logo-fallback">NUBB</div>
                        @endif
                    </div>
                    <div class="official-meta">
                        <div>Certificate No. {{ $certificateNo }}</div>
                        <div>Issued: {{ $date }}</div>
                    </div>
                </div>

                <p class="official-kicker">Official Academic Record</p>
                <h1 class="official-title-kh">វិញ្ញាបនបត្របញ្ជាក់ការសិក្សា</h1>
                <h2 class="official-title-en">Certificate of Study</h2>
                <div class="official-rule"></div>

                <div class="official-body">
                    <p class="official-presented">This is to certify that the following student has studied at the National University of Battambang.</p>
                    <div class="student-name-kh">{{ $studentNameKh }}</div>
                    <div class="student-name-en">{{ $studentNameEn }}</div>
                    <p class="official-statement">
                        The student has completed study records for the academic year
                        <strong>{{ $year }}</strong>
                        in the major or skill of <strong>{{ $major }}</strong>.
                    </p>

                    <div class="official-record">
                        <div class="record-row">
                            <div class="record-item"><span class="record-label">Father's Name</span><span class="record-value khmer-moul">{{ $father_name ?? 'N/A' }}</span></div>
                            <div class="record-item"><span class="record-label">Mother's Name</span><span class="record-value khmer-moul">{{ $mother_name ?? 'N/A' }}</span></div>
                            <div class="record-item"><span class="record-label">Gender</span><span class="record-value khmer-simple">{{ $gender }}</span></div>
                            <div class="record-item"><span class="record-label">Date of Birth</span><span class="record-value khmer-simple">{{ $dob }}</span></div>
                        </div>
                        <div class="record-row">
                            <div class="record-item"><span class="record-label">Place of Birth</span><span class="record-value khmer-simple">{{ $birth_place ?: 'N/A' }}</span></div>
                            <div class="record-item"><span class="record-label">Academic Year</span><span class="record-value">{{ $year }}</span></div>
                        </div>
                    </div>
                </div>

                <div class="official-footer-grid">
                    <div class="verify-box">
                        <div class="verify-card">
                            <img src="{{ $qr_image_url }}" alt="Certificate verification QR code" class="verify-qr">
                            <p class="verify-code">{{ $certificateNo }}</p>
                            <p class="verify-url">{{ $qr_url }}</p>
                        </div>
                    </div>
                    <div class="signature-box">
                        <p class="issued-date">Battambang, {{ $date }}</p>
                        <div class="signature-line"></div>
                        <p class="rector-name">{{ $rector_name }}</p>
                        <p class="rector-title">Rector</p>
                    </div>
                </div>
            </div>
        </article>
    </div>
</div>
@endsection
