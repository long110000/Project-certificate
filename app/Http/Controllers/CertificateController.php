<?php

namespace App\Http\Controllers;

use App\Models\Certificate;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class CertificateController extends Controller
{
    private const CERTIFICATE_TYPES = ['temporary', 'official'];

    public function index(Request $request)
    {
        $certificateType = $this->normalizeCertificateType($request->query('type'), 'all');
        $certificates = Certificate::query()
            ->where('user_id', $request->user()->id)
            ->when($certificateType !== 'all', fn ($query) => $query->where('certificate_type', $certificateType))
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('certificates.index', compact('certificates', 'certificateType'));
    }

    public function create()
    {
        $certificateType = $this->normalizeCertificateType(request('type'));

        return view('certificates.create', compact('certificateType'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'certificate_type' => 'required|in:temporary,official',
            'name_kh' => 'required|string|max:255',
            'name_en' => 'required|string|max:255',
            'gender' => 'required|string',
            'dob' => 'required|string',
            'father_name' => 'required|string|max:255',
            'mother_name' => 'required|string|max:255',
            'birth_place' => 'nullable|string',
            'major' => 'required|string',
            'year' => 'required|string',
            'issue_date' => 'nullable|string',
            'rector_name' => 'required|string',
        ]);
        $validated['user_id'] = $request->user()->id;
        $validated['verification_token'] = $this->newVerificationToken();
        $validated['issue_date'] = $validated['issue_date'] ?? now()->format('d/m/Y');

        $certificate = Certificate::create($validated);

        return redirect()->route('template', [
            'id' => $certificate->id,
            'type' => $certificate->certificate_type,
        ])
            ->with('status', 'Certificate generated successfully!');
    }

    public function show($id)
    {
        $certificate = $this->findOwnedCertificate($id);
        $this->ensureVerificationToken($certificate);
        $data = $this->getCertificateData($certificate);
        $data['certificate_type'] = $this->normalizeCertificateType(request('type'), $data['certificate_type']);

        return view($this->templateView($data['certificate_type']), $data);
    }

    public function downloadPdf($id)
    {
        $certificate = $this->findOwnedCertificate($id);
        $this->ensureVerificationToken($certificate);
        $data = $this->getCertificateData($certificate);
        $data['certificate_type'] = $this->normalizeCertificateType(request('type'), $data['certificate_type']);
        $data['is_pdf'] = true;

        $pdf = Pdf::loadView($this->templateView($data['certificate_type']), $data)->setPaper('a4', 'portrait');
        return $pdf->download('certificate-' . $certificate->name_en . '.pdf');
    }

    public function verify(string $token)
    {
        $certificate = Certificate::query()
            ->where('verification_token', $token)
            ->where('user_id', Auth::id())
            ->firstOrFail();

        $data = $this->getCertificateData($certificate);
        $data['certificate_type'] = $certificate->certificate_type ?? 'temporary';
        $data['verified_at'] = now()->format('d/m/Y H:i');

        return view($this->templateView($data['certificate_type']), $data);
    }

    private function getCertificateData($certificate)
    {
        $verifyUrl = route('certificates.verify', ['token' => $certificate->verification_token]);

        return [
            'id' => $certificate->id,
            'certificate_type' => $certificate->certificate_type ?? 'temporary',
            'verification_token' => $certificate->verification_token,
            'name_kh' => $certificate->name_kh,
            'name_en' => $certificate->name_en,
            'gender' => $certificate->gender,
            'dob' => $certificate->dob,
            'father_name' => $certificate->father_name,
            'mother_name' => $certificate->mother_name,
            'birth_place' => $certificate->birth_place,
            'major' => $certificate->major,
            'year' => $certificate->year,
            'date' => $certificate->issue_date,
            'rector_name' => $certificate->rector_name,
            'qr_url' => $verifyUrl,
            'qr_image_url' => 'https://api.qrserver.com/v1/create-qr-code/?size=150x150&data=' . urlencode($verifyUrl),
        ];
    }

    private function normalizeCertificateType(?string $type, string $fallback = 'temporary'): string
    {
        return in_array($type, [...self::CERTIFICATE_TYPES, 'all'], true) ? $type : $fallback;
    }

    private function templateView(string $certificateType): string
    {
        return $certificateType === 'official'
            ? 'certificates.templates.official'
            : 'certificates.templates.temporary';
    }

    private function findOwnedCertificate(int|string $id): Certificate
    {
        return Certificate::query()
            ->where('user_id', Auth::id())
            ->findOrFail($id);
    }

    private function ensureVerificationToken(Certificate $certificate): void
    {
        if ($certificate->verification_token) {
            return;
        }

        $certificate->forceFill([
            'verification_token' => $this->newVerificationToken(),
        ])->save();
    }

    private function newVerificationToken(): string
    {
        do {
            $token = Str::random(48);
        } while (Certificate::where('verification_token', $token)->exists());

        return $token;
    }
}
