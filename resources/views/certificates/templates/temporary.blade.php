@extends('layouts.certificate')

@section('title', 'Temporary Certificate Verification')

@section('content')
@php
    $studentNameKh = $name_kh ?? '';
    $studentNameEn = strtoupper($name_en ?? '');
    $certificateNo = 'NUBB-TMP-' . str_pad((string) ($id ?? 0), 5, '0', STR_PAD_LEFT);
    $hasLogo = file_exists(public_path('nubb-transparent.png'));
@endphp

<style>
    body {
        background: #f3f5fa;
    }

    .verify-page {
        min-height: 100vh;
        background: #f3f5fa;
        color: #18253a;
        font-family: 'Khmer OS Siemreap', 'KhmerOS', 'Times New Roman', serif;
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
        width: 58px;
        height: 58px;
        flex: 0 0 58px;
        border-radius: 50%;
    }

    .verify-logo {
        object-fit: contain;
        background: #ffffff;
    }

    .verify-logo-fallback {
        display: flex;
        align-items: center;
        justify-content: center;
        background: #0f8d3b;
        color: #ffe58a;
        font-family: 'Times New Roman', serif;
        font-weight: 700;
    }

    .verify-brand-title {
        margin: 0;
        font-family: 'Khmer OS Moul Light', 'Khmer OS Muol Light', 'Khmer OS Siemreap', serif;
        font-size: 28px;
        font-weight: 400;
        line-height: 1.25;
        white-space: nowrap;
    }

    .verify-brand-title span {
        margin-left: 7px;
        font-family: 'Times New Roman', serif;
        font-size: 16px;
        font-weight: 700;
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
        font-family: 'Khmer OS Siemreap', serif;
        font-size: 13px;
        outline: none;
    }

    .verify-type-select option {
        color: #08294c;
    }

    .verify-menu {
        min-width: 34px;
        height: 34px;
        border: 1px solid rgba(255, 255, 255, .34);
        border-radius: 8px;
        background: rgba(255, 255, 255, .12);
        color: #ffffff;
        padding: 0 12px;
        font-family: 'Times New Roman', 'Khmer OS Siemreap', serif;
        font-size: 14px;
        font-weight: 700;
        line-height: 34px;
        cursor: pointer;
        white-space: nowrap;
    }

    .verify-menu-icon {
        display: none;
        font-size: 24px;
        line-height: 1;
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
        font-family: 'Times New Roman', serif;
        font-size: 14px;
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
        padding: 18px 24px 34px;
        box-shadow: 0 2px 10px rgba(15, 23, 42, .04);
    }

    .certificate-title {
        margin: 0;
        color: #159638;
        font-family: 'Khmer OS Moul Light', 'Khmer OS Muol Light', 'Khmer OS Siemreap', serif;
        font-size: 30px;
        font-weight: 400;
        line-height: 1.55;
        text-align: center;
    }

    .certificate-title-rule {
        width: 116px;
        height: 1px;
        margin: 8px auto 18px;
        background: linear-gradient(90deg, transparent, rgba(0, 0, 0, .14), transparent);
    }

    .certificate-intro {
        margin: 0 0 4px;
        color: #18253a;
        font-family: 'Khmer OS Moul Light', 'Khmer OS Muol Light', 'Khmer OS Siemreap', serif;
        font-size: 17px;
        font-weight: 400;
        line-height: 1.8;
    }

    .certificate-intro .normal {
        font-family: 'Khmer OS Siemreap', 'KhmerOS', 'Times New Roman', serif;
        font-weight: 400;
    }

    .info-list {
        margin: 0;
    }

    .info-row {
        display: grid;
        grid-template-columns: 164px minmax(0, 1fr);
        align-items: baseline;
        column-gap: 14px;
        min-height: 30px;
    }

    .info-label {
        color: #42506a;
        font-family: 'Khmer OS Siemreap', 'KhmerOS', 'Times New Roman', serif;
        font-size: 17px;
        line-height: 1.6;
        white-space: nowrap;
    }

    .info-value {
        color: #172238;
        font-family: 'Khmer OS Siemreap', 'KhmerOS', 'Times New Roman', serif;
        font-size: 18px;
        font-weight: 700;
        line-height: 1.6;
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
        margin: 5px 0 0;
        color: #26364c;
        font-family: 'Khmer OS Siemreap', 'KhmerOS', 'Times New Roman', serif;
        font-size: 18px;
        line-height: 1.72;
        text-align: left;
    }

    .certificate-note strong,
    .certificate-note .moul {
        color: #172238;
        font-family: 'Khmer OS Moul Light', 'Khmer OS Muol Light', 'Khmer OS Siemreap', serif;
        font-weight: 400;
    }

    .certificate-date {
        margin: 12px 0 0;
        color: #26364c;
        font-family: 'Khmer OS Siemreap', 'KhmerOS', 'Times New Roman', serif;
        font-size: 18px;
        line-height: 1.8;
    }

    .certificate-number {
        margin: 56px 0 0;
        color: #172238;
        font-family: 'Khmer OS Siemreap', 'KhmerOS', 'Times New Roman', serif;
        font-size: 18px;
        font-weight: 700;
        line-height: 1.7;
        text-align: center;
    }

    .certificate-verify {
        margin-top: 28px;
        display: flex;
        align-items: center;
        justify-content: flex-end;
    }

    .certificate-verify img {
        width: 92px;
        height: 92px;
        padding: 5px;
        border: 1px solid rgba(8, 41, 76, .18);
        background: #ffffff;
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
        font-family: 'Times New Roman', serif;
        font-size: 20px;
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
        font-weight: 700;
    }

    .verify-footer {
        max-width: 920px;
        margin: 0 auto;
        padding: 26px 24px;
        background: #08294c;
        color: #ffffff;
        border-radius: 0 28px 0 0;
        text-align: center;
        font-family: 'Times New Roman', 'Khmer OS Siemreap', serif;
        font-size: 20px;
    }

    .verify-footer strong {
        font-family: 'Khmer OS Moul Light', 'Khmer OS Muol Light', 'Khmer OS Siemreap', serif;
        font-weight: 400;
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
            font-size: 21px;
            white-space: normal;
        }

        .verify-brand-title span {
            font-size: 13px;
        }

        .verify-type-select {
            max-width: 132px;
            padding: 0 8px;
        }

        .verify-menu {
            width: 38px;
            min-width: 38px;
            height: 38px;
            padding: 0;
            border-radius: 10px;
            line-height: 38px;
        }

        .verify-menu-text {
            display: none;
        }

        .verify-menu-icon {
            display: inline;
        }

        .verify-shell {
            padding: 26px 10px 0;
        }

        .screen-actions {
            flex-wrap: wrap;
            justify-content: flex-start;
        }

        .certificate-paper {
            padding: 16px 20px 26px;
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
            grid-template-columns: 122px minmax(0, 1fr);
            column-gap: 10px;
            min-height: 29px;
        }

        .info-label,
        .info-value {
            font-size: 15px;
            color : #2a3a5b;
        }

        .info-value.latin {
            font-size: 15px;
        }

        .certificate-number {
            margin-top: 46px;
        }

        .verification-success {
            margin-top: 48px;
            padding: 16px 28px;
            font-size: 18px;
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

                    <h1 class="verify-brand-title">ប្រព័ន្ធផ្ទៀងផ្ទាត់ឯកសារ<span>NUBB</span></h1>
                </div>

                <div class="verify-header-tools">
                    <button type="button" class="verify-menu" data-about-open aria-label="About this system">
                        <span class="verify-menu-text">About</span>
                        <span class="verify-menu-icon" aria-hidden="true">☰</span>
                    </button>
                </div>
            </div>
        </header>
    @endempty

    <main class="verify-shell">

        <section class="certificate-paper certificate-content">
            <h3 class="certificate-title">វិញ្ញាបនបត្របណ្តោះអាសន្នបញ្ចប់ថ្នាក់បរិញ្ញាបត្រ</h3>
            <div class="certificate-title-rule"></div>

            <p class="certificate-intro" style="color: #000000;">
                សាកលវិទ្យាធិការនៃសាកលវិទ្យាល័យជាតិបាត់ដំបង <span class="normal">បញ្ជាក់ថា:</span>
            </p>

            <div class="info-list">
                <div class="info-row">
                    <div class="info-label">និស្សិតឈ្មោះ:</div>
                    <div class="info-value khmer-moul" style="margin-left: 50px; color: #000000;">{{ $studentNameKh }}</div>
                </div>
                <div class="info-row">
                    <div class="info-label">អក្សរឡាតាំង</div>
                    <div class="info-value latin" style="margin-left: 50px;">{{ $studentNameEn }}</div>
                </div>
                <div class="info-row">
                    <div class="info-label">ភេទ</div>
                    <div class="info-value khmer-simple" style="margin-left: 50px;">{{ $gender }}</div>
                </div>
                <div class="info-row">
                    <div class="info-label">សញ្ជាតិ</div>
                    <div class="info-value" style="margin-left: 50px;">ខ្មែរ</div>
                </div>
                <div class="info-row">
                    <div class="info-label">ថ្ងៃខែឆ្នាំកំណើត</div>
                    <div class="info-value khmer-simple" style="margin-left: 50px;">{{ $dob }}</div>
                </div>
                <div class="info-row">
                    <div class="info-label">ទីកន្លែងកំណើត</div>
                    <div class="info-value khmer-simple" style="margin-left: 50px;">{{ $birth_place ?: 'N/A' }}</div>
                </div>
                <div class="info-row">
                    <div class="info-label">ឪពុកឈ្មោះ:</div>
                    <div class="info-value khmer-moul" style="margin-left: 50px; color: #000000;">{{ $father_name ?? 'N/A' }}</div>
                </div>
                <div class="info-row">
                    <div class="info-label">ម្តាយឈ្មោះ:</div>
                    <div class="info-value khmer-moul" style="margin-left: 50px; color: #000000;">{{ $mother_name ?? 'N/A' }}</div>
                </div>
            </div>

            <p class="certificate-note">
                បានបំពេញគ្រប់លក្ខខណ្ឌដោយជោគជ័យក្នុងការបញ្ចប់ការសិក្សា<strong>ថ្នាក់បរិញ្ញាបត្រ</strong><br>
                ឯកទេស <strong style="margin-left: 125px;">{{ $major }}</strong><br>
            </p>
            <div class="info-value khmer-moul" >វិញ្ញាបនបត្រនេះចេញឱ្យសាមីជនយកទៅប្រើប្រាស់តាមការដែលធាចប្រើបាន</div>
            <p class="certificate-date">កាលបរិច្ឆេទការពារសារណាបទថ្ងែទី {{ $date }}។</p>

            <p class="certificate-number">លេខ ................. ស.ប.ប.ដ</p>

            <div class="certificate-verify">
                <img src="{{ $qr_image_url }}" alt="Certificate verification QR code">
            </div>
        </section>
    </main>

    @empty($is_pdf)
        <div class="verification-success screen-only">
            <span class="success-icon">✓</span>
            <span>This certificate was issued and verified by NUBB on {{ $date }}.</span>
        </div>

        <footer class="verify-footer screen-only">
            © {{ date('Y') }} | <strong>ប្រព័ន្ធផ្ទៀងផ្ទាត់ឯកសារ</strong> NUBB
        </footer>

        @include('certificates.partials.about-modal')
    @endempty
</div>
@endsection
