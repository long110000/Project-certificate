@extends('layouts.certificate')

@section('title', 'Certificate Verification')

@section('content')
@php
    $studentNameKh = $name_kh ?? '';
    $studentNameEn = strtoupper($name_en ?? '');
    $certificateNo = 'NUBB-' . str_pad((string) ($id ?? 0), 5, '0', STR_PAD_LEFT);
    $hasLogo = file_exists(public_path('nubb-transparent.png'));
    $selectedCertificateType = $certificate_type ?? request('type', 'temporary');
    $isOfficial = $selectedCertificateType === 'official';
    $certificateTitleKh = $isOfficial
        ? 'វិញ្ញាបនបត្របញ្ជាក់ការសិក្សា'
        : 'វិញ្ញាបនបត្របញ្ជាក់ការសិក្សាបណ្តោះអាសន្ន';
    $certificateTypeLabelKh = $isOfficial ? 'Certificate ពិត' : 'Certificate បណ្តោះអាសន្ន';
@endphp

<style>
    body {
        background: #f4f6fb;
    }

    .verify-page {
        min-height: 100vh;
        background: #f4f6fb;
        color: #172238;
        font-family: 'Noto Serif Khmer', 'Khmer OS Siemreap', 'KhmerOS', 'DejaVu Serif', serif;
    }

    .verify-topbar {
        background: #08294c;
        color: #ffffff;
        box-shadow: 0 4px 14px rgba(8, 41, 76, .22);
    }

    .verify-topbar-inner {
        max-width: 920px;
        min-height: 92px;
        margin: 0 auto;
        padding: 18px 24px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 18px;
    }

    .verify-brand {
        display: flex;
        align-items: center;
        gap: 16px;
        min-width: 0;
    }

    .verify-logo,
    .verify-logo-fallback {
        width: 40px;
        height: 40px;
        flex: 0 0 40px;
    }

    .verify-logo {
        object-fit: contain;
    }

    .verify-logo-fallback {
        display: flex;
        align-items: center;
        justify-content: center;
        border: 2px solid rgba(255, 255, 255, .45);
        background: #0f8d3b;
        color: #ffe58a;
        font-family: 'Inter', Arial, sans-serif;
        font-size: 13px;
        font-weight: 800;
        border-radius: 50%;
    }

    .verify-brand-title {
        margin: 0;
        font-size: 28px;
        font-weight: 800;
        line-height: 1.2;
        white-space: nowrap;
    }

    .verify-brand-title span {
        margin-left: 7px;
        font-family: 'Inter', Arial, sans-serif;
        font-size: 16px;
        font-weight: 700;
    }

    .verify-menu {
        width: 34px;
        height: 34px;
        border: 0;
        background: transparent;
        color: #ffffff;
        font-size: 30px;
        line-height: 1;
    }

    .verify-header-tools {
        display: flex;
        align-items: center;
        gap: 12px;
    }

    .verify-type-select {
        min-height: 36px;
        border: 1px solid rgba(255, 255, 255, .28);
        border-radius: 999px;
        background: rgba(255, 255, 255, .1);
        color: #ffffff;
        padding: 0 12px;
        font-family: 'Inter', Arial, sans-serif;
        font-size: 12px;
        font-weight: 800;
        outline: none;
    }

    .verify-type-select option {
        color: #08294c;
    }

    .verify-shell {
        max-width: 920px;
        margin: 0 auto;
        padding: 28px 18px 0;
    }

    .screen-actions {
        display: flex;
        justify-content: flex-end;
        gap: 10px;
        margin-bottom: 18px;
    }

    .screen-action {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        min-height: 38px;
        padding: 8px 14px;
        border-radius: 6px;
        border: 1px solid #08294c;
        background: #ffffff;
        color: #08294c;
        font-family: 'Inter', Arial, sans-serif;
        font-size: 13px;
        font-weight: 700;
        text-decoration: none;
        cursor: pointer;
    }

    .screen-action.primary {
        background: #08294c;
        color: #ffffff;
    }

    .certificate-paper {
        background: #ffffff;
        border: 1px dashed #7f8794;
        padding: 28px 34px 34px;
        box-shadow: 0 2px 10px rgba(15, 23, 42, .04);
    }

    .certificate-title {
        margin: 0;
        color: #159638;
        font-size: 30px;
        font-weight: 800;
        line-height: 1.45;
        text-align: center;
    }

    .certificate-type-badge {
        display: table;
        margin: 0 auto 10px;
        padding: 5px 14px;
        border-radius: 999px;
        background: {{ $isOfficial ? '#e8f3ff' : '#fff7df' }};
        color: {{ $isOfficial ? '#0b4f91' : '#9b7428' }};
        font-family: 'Inter', 'Noto Serif Khmer', Arial, sans-serif;
        font-size: 12px;
        font-weight: 800;
    }

    .certificate-title-rule {
        width: 120px;
        height: 1px;
        margin: 10px auto 22px;
        background: linear-gradient(90deg, transparent, rgba(21, 150, 56, .35), transparent);
    }

    .certificate-intro,
    .certificate-note,
    .certificate-date,
    .certificate-number {
        margin: 0;
        color: #26364c;
        font-size: 18px;
        line-height: 1.9;
    }

    .certificate-intro {
        font-weight: 700;
    }

    .info-list {
        margin: 6px 0 8px;
    }

    .info-row {
        display: grid;
        grid-template-columns: 170px minmax(0, 1fr);
        align-items: baseline;
        column-gap: 16px;
        min-height: 32px;
    }

    .info-label {
        color: #43516a;
        font-size: 17px;
        line-height: 1.7;
    }

    .info-value {
        color: #172238;
        font-size: 18px;
        font-weight: 800;
        line-height: 1.7;
        overflow-wrap: anywhere;
    }

    .info-value.latin {
        font-family: 'Times New Roman', serif;
        font-size: 17px;
        font-weight: 700;
        letter-spacing: 0;
    }

    .info-value.khmer-moul {
        font-family: 'Khmer OS Moul Light', 'Khmer OS Muol Light', 'Khmer OS Siemreap', serif;
        font-weight: 400;
    }

    .info-value.khmer-simple {
        font-family: 'Khmer OS Siemreap', 'KhmerOS', serif;
        font-weight: 400;
    }

    .certificate-note {
        margin-top: 8px;
        text-align: left;
    }

    .certificate-note strong {
        font-weight: 800;
    }

    .certificate-date {
        margin-top: 12px;
    }

    .certificate-number {
        margin-top: 64px;
        text-align: center;
        font-weight: 800;
    }

    .verification-success {
        max-width: 920px;
        margin: 56px auto 0;
        display: flex;
        align-items: center;
        gap: 18px;
        padding: 18px 42px;
        background: #f1f5ff;
        color: #178c2d;
        font-family: 'Inter', Arial, sans-serif;
        font-size: 18px;
        line-height: 1.5;
    }

    .success-icon {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 34px;
        height: 34px;
        flex: 0 0 34px;
        border-radius: 50%;
        background: #159638;
        color: #ffffff;
        font-size: 22px;
        font-weight: 800;
    }

    .verify-footer {
        max-width: 920px;
        margin: 0 auto;
        padding: 26px 24px;
        background: #08294c;
        color: #ffffff;
        border-radius: 0 28px 0 0;
        text-align: center;
        font-family: 'Inter', 'Noto Serif Khmer', Arial, sans-serif;
        font-size: 18px;
    }

    .verify-footer strong {
        font-family: 'Noto Serif Khmer', 'KhmerOS', serif;
    }

    @media (max-width: 640px) {
        .verify-topbar-inner {
            min-height: 82px;
            padding: 14px 20px;
        }

        .verify-brand {
            gap: 12px;
        }

        .verify-logo,
        .verify-logo-fallback {
            width: 48px;
            height: 48px;
            flex-basis: 48px;
        }

        .verify-brand-title {
            font-size: 22px;
            white-space: normal;
        }

        .verify-brand-title span {
            font-size: 13px;
        }

        .verify-header-tools {
            gap: 8px;
        }

        .verify-type-select {
            max-width: 132px;
            padding: 0 8px;
        }

        .verify-shell {
            padding: 26px 10px 0;
        }

        .certificate-paper {
            padding: 18px 20px 26px;
        }

        .certificate-title {
            font-size: 24px;
        }

        .certificate-intro,
        .certificate-note,
        .certificate-date,
        .certificate-number {
            font-size: 16px;
        }

        .info-row {
            grid-template-columns: 124px minmax(0, 1fr);
            column-gap: 10px;
            min-height: 29px;
        }

        .info-label,
        .info-value {
            font-size: 15px;
        }

        .info-value.latin {
            font-size: 14px;
        }

        .certificate-number {
            margin-top: 46px;
        }

        .verification-success {
            margin-top: 48px;
            padding: 16px 28px;
            font-size: 16px;
        }
    }

    @media print {
        @page {
            size: A4 portrait;
            margin: 12mm;
        }

        body,
        .verify-page {
            background: #ffffff !important;
        }

        .screen-only {
            display: none !important;
        }

        .verify-topbar,
        .verification-success,
        .verify-footer {
            box-shadow: none;
        }

        .verify-shell {
            padding-top: 22px;
        }

        .certificate-paper {
            box-shadow: none;
        }
    }
</style>

<div class="verify-page">
    @empty($is_pdf)
        <header class="verify-topbar screen-only">
            <div class="verify-topbar-inner">
                <div class="verify-brand">
                    @if($hasLogo)
                        <img src="{{ asset('nubb-transparent.png') }}" alt="NUBB Logo" class="verify-logo">
                    @else
                        <div class="verify-logo-fallback">NUBB</div>
                    @endif

                    <h1 class="verify-brand-title">សាកលវិទ្យាល័យបាត់ដំបង<span>NUBB</span></h1>
                </div>

                <div class="verify-header-tools">
                    <select
                        class="verify-type-select"
                        aria-label="Choose certificate type"
                        onchange="window.location='{{ route('template', ['id' => $id]) }}?type=' + this.value"
                    >
                        <option value="temporary" @selected($selectedCertificateType === 'temporary')>បណ្តោះអាសន្ន</option>
                        <option value="official" @selected($selectedCertificateType === 'official')>ពិត</option>
                    </select>
                    <button type="button" class="verify-menu" aria-label="Menu">≡</button>
                </div>
            </div>
        </header>
    @endempty

    <main class="verify-shell">
        @empty($is_pdf)
            <div class="screen-actions screen-only">
                <a href="{{ route('certificates.create') }}" class="screen-action">Back</a>
                <button type="button" onclick="window.print()" class="screen-action">Print</button>
                <a href="{{ route('certificates.download', ['id' => $id, 'type' => $selectedCertificateType]) }}" class="screen-action primary">Download PDF</a>
            </div>
        @endempty

        <section class="certificate-paper certificate-content">
            <div class="certificate-type-badge">{{ $certificateTypeLabelKh }}</div>
            <h2 class="certificate-title">{{ $certificateTitleKh }}</h2>
            <div class="certificate-title-rule"></div>

            <p class="certificate-intro">សាកលវិទ្យាធិការនៃសាកលវិទ្យាល័យជាតិបាត់ដំបងសូម</p>

            <div class="info-list">
                <div class="info-row">
                    <div class="info-label">និស្សិតឈ្មោះ:</div>
                    <div class="info-value khmer-moul">{{ $studentNameKh }}</div>
                </div>
                <div class="info-row">
                    <div class="info-label">អក្សរឡាតាំង</div>
                    <div class="info-value latin">{{ $studentNameEn }}</div>
                </div>
                <div class="info-row">
                    <div class="info-label">ភេទ</div>
                    <div class="info-value khmer-simple">{{ $gender }}</div>
                </div>
                <div class="info-row">
                    <div class="info-label">សញ្ជាតិ</div>
                    <div class="info-value">ខ្មែរ</div>
                </div>
                <div class="info-row">
                    <div class="info-label">ថ្ងៃខែឆ្នាំកំណើត</div>
                    <div class="info-value khmer-simple">{{ $dob }}</div>
                </div>
                <div class="info-row">
                    <div class="info-label">ទីកន្លែងកំណើត</div>
                    <div class="info-value khmer-simple">{{ $birth_place ?: 'N/A' }}</div>
                </div>
                <div class="info-row">
                    <div class="info-label">ឪពុកឈ្មោះ:</div>
                    <div class="info-value khmer-moul">{{ $father_name ?? 'N/A' }}</div>
                </div>
                <div class="info-row">
                    <div class="info-label">ម្តាយឈ្មោះ:</div>
                    <div class="info-value khmer-moul">{{ $mother_name ?? 'N/A' }}</div>
                </div>
            </div>

            <p class="certificate-note">
                @if($isOfficial)
                បានបំពេញកគ្រប់លក្ខខណ្ឌនដោយជោគជ័យក្នុងការបញ្ចប់ការសិក្សា​ <strong> ថ្នាក់បរិញ្ញាបត្រ​ </strong>
                <hr>
                ឯកទេស           <strong>{{ $major }}</strong>
                <br>
                សម្រាប់ឆ្នាំសិក្សា <strong>{{ $year }}</strong>។
                @else
                វិញ្ញាបនបត្រនេះចេញជាបណ្តោះអាសន្ន សម្រាប់បញ្ជាក់ថានិស្សិតបានសិក្សា
                លើជំនាញ <strong>{{ $major }}</strong>
                ក្នុងឆ្នាំសិក្សា <strong>{{ $year }}</strong> ខណៈពេលកំពុងរៀបចំវិញ្ញាបនបត្រពិត។
                @endif
            </p>

            <p class="certificate-date">កាលបរិច្ឆេទការពារសារណាបទថ្ងែទី {{ $date }}។</p>

            <p class="certificate-number">លេខ ................. {{ $certificateNo }}</p>
        </section>
    </main>

    @empty($is_pdf)
        <div class="verification-success screen-only">
            <span class="success-icon">✓</span>
            <span>This {{ $isOfficial ? 'official' : 'temporary' }} certificate was issued and verified by NUBB on {{ $date }}.</span>
        </div>

        <footer class="verify-footer screen-only">
            © {{ date('Y') }} | <strong>សាកលវិទ្យាល័យបាត់ដំបង</strong> NUBB
        </footer>
    @endempty
</div>
@endsection
