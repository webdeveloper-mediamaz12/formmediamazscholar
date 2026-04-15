<?php

namespace App\Http\Controllers;

use App\Mail\CustomerSubmissionSummaryMail;
use App\Models\ScholarApplication;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;

class ScholarFormController extends Controller
{
    public function index()
    {
        $mentors = $this->mentorMap();
        $paymentMethods = $this->paymentMethodMap();
        $packageServices = $this->packageServices();

        return view('mediamazscholar', [
            'mentors' => array_values($mentors),
            'packageServices' => array_values($packageServices),
            'paymentMethods' => $paymentMethods,
            'programGroups' => $this->programGroups(),
            'adminWhatsappUrl' => $this->buildAdminWhatsappUrl(),
            'qrisImageUrl' => $this->qrisImageUrl(),
        ]);
    }

    public function store(Request $request)
    {
        $mentorMap = $this->mentorMap();
        $paymentMethods = $this->paymentMethodMap();
        $packageServices = $this->packageServices();

        $planOptions = [
            'sudah' => 'Sudah',
            'belum' => 'Belum',
        ];

        $studyGoals = [
            's1' => 'S1 / Bachelor Degree',
            's2' => 'S2 / Master Degree',
            's3' => 'S3 / Doctoral Degree',
            'belum_yakin' => 'Belum yakin',
        ];

        $statuses = [
            'pelajar' => 'Pelajar',
            'mahasiswa' => 'Mahasiswa',
            'fresh_graduate' => 'Fresh Graduate',
            'karyawan' => 'Karyawan',
        ];

        $passportOptions = [
            'yes' => 'Ya',
            'no' => 'Tidak',
        ];

        $travelHistoryOptions = [
            'yes' => 'Ya',
            'no' => 'Tidak',
        ];

        $clarityOptions = [
            'sudah' => 'Sudah',
            'belum' => 'Belum',
        ];

        $guidanceInterestOptions = [
            'yes' => 'Tertarik',
            'no' => 'Belum tertarik',
        ];

        $mentoringPreferenceOptions = [
            'one_on_one' => '1-on-1 (personal mentoring)',
            'group' => 'Group mentoring',
        ];

        $timelineOptions = [
            'tahun_ini' => 'Tahun ini',
            'tahun_depan' => 'Tahun depan',
        ];

        $consultationOptions = [
            'yes' => 'Ya, ingin dijadwalkan',
            'no' => 'Belum untuk sekarang',
        ];

        $validated = $request->validate([
            'plan_status' => ['required', 'in:sudah,belum'],
            'study_goal' => ['nullable', 'string'],
            'current_challenge' => ['nullable', 'string', 'max:255'],
            'english_test_status' => ['nullable', 'string', 'in:belum_ada,sedang_persiapan'],
            'country_target' => ['nullable', 'string', 'max:255'],
            'full_name' => ['required', 'string', 'max:255'],
            'whatsapp' => ['required', 'string', 'max:50'],
            'email' => ['required', 'email', 'max:255'],
            'domicile' => ['required', 'string', 'max:255'],
            'status_target' => ['required', 'string', 'max:50'],
            'has_passport' => ['required', 'string', 'max:10'],
            'has_travel_history' => ['required', 'string', 'max:10'],
            'major_clarity' => ['nullable', 'string', 'in:sudah,belum'],
            'country_clarity' => ['nullable', 'string', 'in:sudah,belum'],
            'university_clarity' => ['nullable', 'string', 'in:sudah,belum'],
            'confusion_area' => ['nullable', 'string', 'max:2000'],
            'search_stage' => ['nullable', 'string', 'max:2000'],
            'current_knowledge' => ['nullable', 'string', 'max:2000'],
            'guidance_interest' => ['nullable', 'string', 'in:yes,no'],
            'mentoring_preference' => ['nullable', 'string', 'in:one_on_one,group'],
            'preparation_timeline' => ['nullable', 'string', 'in:tahun_ini,tahun_depan'],
            'wants_initial_consultation' => ['nullable', 'string', 'in:yes,no'],
            'mentor_id' => ['nullable', 'string'],
            'package_id' => ['nullable', 'string'],
            'payment_method' => ['required', 'string', 'max:50'],
            'payment_proof' => ['required', 'file', 'mimes:jpg,jpeg,png,pdf', 'max:4096'],
            'agree' => ['required', 'accepted'],
        ]);

        $isPlanned = $validated['plan_status'] === 'sudah';

        if ($isPlanned) {
            $request->validate([
                'study_goal' => ['required', 'string'],
                'current_challenge' => ['required', 'string', 'max:255'],
                'english_test_status' => ['required', 'string', 'in:belum_ada,sedang_persiapan'],
                'country_target' => ['required', 'string', 'max:255'],
                'package_id' => ['required', 'string'],
            ]);
        } else {
            $request->validate([
                'major_clarity' => ['required', 'in:sudah,belum'],
                'country_clarity' => ['required', 'in:sudah,belum'],
                'university_clarity' => ['required', 'in:sudah,belum'],
                'confusion_area' => ['required', 'string', 'max:2000'],
                'search_stage' => ['required', 'string', 'max:2000'],
                'current_knowledge' => ['required', 'string', 'max:2000'],
                'guidance_interest' => ['required', 'in:yes,no'],
                'mentoring_preference' => ['required', 'in:one_on_one,group'],
                'preparation_timeline' => ['required', 'in:tahun_ini,tahun_depan'],
                'wants_initial_consultation' => ['required', 'in:yes,no'],
                'mentor_id' => ['required', 'string'],
            ]);
        }

        $selectedMentor = null;
        $selectedPackage = null;
        $serviceName = '';
        $servicePrice = 0;

        if ($isPlanned) {
            $selectedPackage = $packageServices[$validated['package_id']] ?? null;

            if (! $selectedPackage) {
                return back()->withErrors([
                    'package_id' => 'Layanan yang dipilih tidak valid.',
                ])->withInput();
            }

            $serviceName = $selectedPackage['name'];
            $servicePrice = $selectedPackage['price'];
        } else {
            $selectedMentor = $mentorMap[$validated['mentor_id']] ?? null;

            if (! $selectedMentor) {
                return back()->withErrors([
                    'mentor_id' => 'Mentor yang dipilih tidak valid.',
                ])->withInput();
            }

            $serviceName = $selectedMentor['name'];
            $servicePrice = $selectedMentor['price'];
        }

        if (! isset($paymentMethods[$validated['payment_method']])) {
            return back()->withErrors([
                'payment_method' => 'Metode pembayaran tidak valid.',
            ])->withInput();
        }

        $paymentProofPath = $request->file('payment_proof')->store('payment-proofs', 'public');

        $application = ScholarApplication::create([
            'user_id' => Auth::id(),
            'plan_status' => $validated['plan_status'],
            'plan_status_label' => $planOptions[$validated['plan_status']] ?? $validated['plan_status'],
            'study_goal' => $validated['study_goal'] ?? null,
            'study_goal_label' => isset($validated['study_goal']) ? ($studyGoals[$validated['study_goal']] ?? $validated['study_goal']) : null,
            'current_challenge' => $validated['current_challenge'] ?? null,
            'english_test_status' => $validated['english_test_status'] ?? null,
            'full_name' => $validated['full_name'],
            'whatsapp' => $validated['whatsapp'],
            'email' => $validated['email'],
            'domicile' => $validated['domicile'],
            'country_target' => $validated['country_target'] ?? null,
            'major_clarity' => $validated['major_clarity'] ?? null,
            'country_clarity' => $validated['country_clarity'] ?? null,
            'university_clarity' => $validated['university_clarity'] ?? null,
            'confusion_area' => $validated['confusion_area'] ?? null,
            'search_stage' => $validated['search_stage'] ?? null,
            'current_knowledge' => $validated['current_knowledge'] ?? null,
            'guidance_interest' => $validated['guidance_interest'] ?? null,
            'guidance_interest_label' => isset($validated['guidance_interest']) ? ($guidanceInterestOptions[$validated['guidance_interest']] ?? $validated['guidance_interest']) : null,
            'mentoring_preference' => $validated['mentoring_preference'] ?? null,
            'mentoring_preference_label' => isset($validated['mentoring_preference']) ? ($mentoringPreferenceOptions[$validated['mentoring_preference']] ?? $validated['mentoring_preference']) : null,
            'preparation_timeline' => $validated['preparation_timeline'] ?? null,
            'preparation_timeline_label' => isset($validated['preparation_timeline']) ? ($timelineOptions[$validated['preparation_timeline']] ?? $validated['preparation_timeline']) : null,
            'wants_initial_consultation' => $validated['wants_initial_consultation'] ?? null,
            'wants_initial_consultation_label' => isset($validated['wants_initial_consultation']) ? ($consultationOptions[$validated['wants_initial_consultation']] ?? $validated['wants_initial_consultation']) : null,
            'status_target' => $validated['status_target'],
            'status_target_label' => $statuses[$validated['status_target']] ?? $validated['status_target'],
            'has_passport' => $validated['has_passport'],
            'has_passport_label' => $passportOptions[$validated['has_passport']] ?? $validated['has_passport'],
            'has_travel_history' => $validated['has_travel_history'],
            'has_travel_history_label' => $travelHistoryOptions[$validated['has_travel_history']] ?? $validated['has_travel_history'],
            'package_id' => $isPlanned ? $selectedPackage['id'] : 'mentor_'.$selectedMentor['id'],
            'package_name' => $serviceName,
            'package_price' => $servicePrice,
            'mentor_id' => $selectedMentor['id'] ?? null,
            'mentor_name' => $selectedMentor['name'] ?? null,
            'mentor_role' => $selectedMentor['role'] ?? null,
            'mentor_price' => $selectedMentor['price'] ?? 0,
            'service_name' => $serviceName,
            'payment_method' => $validated['payment_method'],
            'payment_method_label' => $paymentMethods[$validated['payment_method']]['label'],
            'payment_proof_path' => $paymentProofPath,
            'admin_fee' => 0,
            'total_price' => $servicePrice,
            'notes' => null,
            'admin_notes' => null,
            'status' => 'pending',
        ]);

        $this->notifyAdmin($application);
        $this->notifyCustomer($application);

        return redirect()->route('scholar.success', $application->id);
    }

    public function success($id)
    {
        $application = ScholarApplication::findOrFail($id);

        return view('success', [
            'application' => $application,
            'adminWhatsappUrl' => $this->buildAdminWhatsappUrl($application),
            'previewUrl' => route('scholar.preview', $application),
            'pdfUrl' => route('scholar.preview.pdf', $application),
        ]);
    }

    public function preview(ScholarApplication $application)
    {
        return view('preview', [
            'application' => $application,
        ]);
    }

    public function downloadPdf(ScholarApplication $application)
    {
        return Pdf::loadView('preview-pdf', [
            'application' => $application,
        ])->download('mediamaz-scholar-'.$application->id.'.pdf');
    }

    private function packageServices(): array
    {
        return [
            'ielts_weekend' => [
                'id' => 'ielts_weekend',
                'name' => 'IELTS Weekend Class',
                'category' => 'IELTS Preparation',
                'price' => 3800000,
                'description' => [
                    'Kelas di akhir pekan (Sabtu/Minggu).',
                    'Cocok untuk pekerja & pelajar yang sibuk di hari kerja.',
                    'Fokus latihan soal dan pembahasan intensif.',
                    'Dilengkapi strategi menjawab soal IELTS.',
                    'Fleksibel tanpa mengganggu aktivitas utama.',
                ],
            ],
            'ielts_weekday' => [
                'id' => 'ielts_weekday',
                'name' => 'IELTS Weekdays Class',
                'category' => 'IELTS Preparation',
                'price' => 3500000,
                'description' => [
                    'Kelas di hari kerja (Senin-Jumat).',
                    'Belajar lebih konsisten & terstruktur.',
                    'Materi dari basic hingga advanced.',
                    'Fokus peningkatan skor secara bertahap.',
                    'Cocok untuk yang ingin progres lebih cepat.',
                ],
            ],
            'toefl_weekend' => [
                'id' => 'toefl_weekend',
                'name' => 'TOEFL Weekend Class',
                'category' => 'TOEFL Preparation',
                'price' => 2800000,
                'description' => [
                    'Kelas di akhir pekan (Sabtu/Minggu).',
                    'Fokus pada struktur soal TOEFL (Listening, Structure, Reading).',
                    'Pembelajaran santai tapi tetap efektif untuk jadwal padat.',
                    'Latihan soal + pembahasan pola soal yang sering keluar.',
                    'Cocok untuk persiapan tes tanpa mengganggu aktivitas kerja/kuliah.',
                ],
            ],
            'toefl_weekday' => [
                'id' => 'toefl_weekday',
                'name' => 'TOEFL Weekdays Class',
                'category' => 'TOEFL Preparation',
                'price' => 2600000,
                'description' => [
                    'Kelas rutin di hari kerja (Senin-Jumat).',
                    'Pembelajaran lebih mendalam per section TOEFL.',
                    'Fokus peningkatan grammar & academic reading.',
                    'Latihan intensif dengan evaluasi berkala.',
                    'Cocok untuk peningkatan skor lebih signifikan.',
                ],
            ],
            'prediction_test' => [
                'id' => 'prediction_test',
                'name' => 'Prediction Test (IELTS / TOEFL)',
                'category' => 'Assessment',
                'price' => 350000,
                'description' => [
                    'Simulasi tes untuk mengetahui estimasi skor IELTS / TOEFL.',
                    'Menggunakan soal yang menyerupai tes resmi.',
                    'Mengukur kemampuan pada setiap section.',
                    'Dilengkapi hasil skor + evaluasi kemampuan.',
                    'Membantu menentukan strategi belajar yang tepat.',
                    'Cocok untuk mengetahui kesiapan sebelum ambil kelas atau tes resmi.',
                ],
            ],
            'document_preparation' => [
                'id' => 'document_preparation',
                'name' => 'Persiapan Dokumen',
                'category' => 'Admission Support',
                'price' => 1500000,
                'description' => [
                    'Pendampingan lengkap dalam menyiapkan dokumen studi luar negeri.',
                    'Pembuatan & revisi CV, Motivation Letter, Study Plan.',
                    'Panduan dokumen sesuai standar kampus internasional.',
                    'Review & proofreading oleh tim berpengalaman.',
                    'Checklist dokumen agar tidak ada yang terlewat.',
                    'Konsultasi personal sesuai negara & kampus tujuan.',
                ],
            ],
            'student_visa' => [
                'id' => 'student_visa',
                'name' => 'Visa Student',
                'category' => 'Visa Support',
                'price' => 2000000,
                'description' => [
                    'Pendampingan pengurusan visa pelajar sampai approved.',
                    'Konsultasi jenis visa sesuai negara tujuan.',
                    'Pengecekan & penyusunan dokumen persyaratan visa.',
                    'Bantuan pengisian form aplikasi visa.',
                    'Review dokumen keuangan & kelengkapan administrasi.',
                    'Monitoring proses hingga visa selesai.',
                ],
            ],
            'mentoring_mediamaz' => [
                'id' => 'mentoring_mediamaz',
                'name' => 'Mentoring Class Mediamaz Scholar',
                'category' => 'Mentoring',
                'price' => 2500000,
                'description' => [
                    'Pendampingan intensif dan hubungan jangka panjang.',
                    'Dibimbing step-by-step sampai proses selesai.',
                    'Ada monitoring & evaluasi progress.',
                    'Dibantu menyusun strategi personal kampus, beasiswa, timeline.',
                    'Cocok untuk yang serius dan butuh arahan full.',
                ],
            ],
            'consultation_session' => [
                'id' => 'consultation_session',
                'name' => 'Konsultasi Study Abroad',
                'category' => 'Consultation',
                'price' => 300000,
                'description' => [
                    'Sesi sekali atau sesuai kebutuhan.',
                    'Fokus menjawab pertanyaan spesifik.',
                    'Tidak ada pendampingan lanjutan.',
                    'Lebih cepat & praktis.',
                    'Cocok untuk yang sudah punya gambaran dan hanya butuh insight.',
                ],
            ],
        ];
    }

    private function programGroups(): array
    {
        return [
            'Teknologi & IT' => ['Computer Science', 'Data Science', 'Artificial Intelligence', 'Cyber Security', 'Software Engineering'],
            'Bisnis & Manajemen' => ['Business Administration', 'International Business', 'Marketing', 'Finance', 'Entrepreneurship'],
            'Kesehatan & Medis' => ['Medicine (Kedokteran)', 'Nursing (Keperawatan)', 'Public Health', 'Pharmacy'],
            'Hospitality & Pariwisata' => ['Hospitality Management', 'Tourism Management', 'Culinary Arts'],
            'Engineering (Teknik)' => ['Civil Engineering', 'Mechanical Engineering', 'Electrical Engineering', 'Industrial Engineering'],
            'Creative & Design' => ['Graphic Design', 'Animation', 'Fashion Design', 'Interior Design'],
            'Sosial & Humaniora' => ['Law (Hukum)', 'International Relations', 'Psychology', 'Communication'],
        ];
    }

    private function mentorMap(): array
    {
        $defaultPrice = 450000;

        return [
            'irene' => [
                'id' => 'irene',
                'name' => 'Irene Agustin',
                'role' => 'Study Abroad Consultant',
                'price' => $defaultPrice,
                'photo' => file_exists(public_path('images/mentor/orang1.jpg')) ? asset('images/mentor/orang1.jpg') : null,
            ],
            'karen' => [
                'id' => 'karen',
                'name' => 'Karen Wijaya',
                'role' => 'IELTS Mentor',
                'price' => $defaultPrice,
                'photo' => file_exists(public_path('images/mentor/orang2.jpg')) ? asset('images/mentor/orang2.jpg') : null,
            ],
            'loren' => [
                'id' => 'loren',
                'name' => 'Loren Surya',
                'role' => 'Application Advisor',
                'price' => $defaultPrice,
                'photo' => file_exists(public_path('images/mentor/orang3.jpg')) ? asset('images/mentor/orang3.jpg') : null,
            ],
            'dinda' => [
                'id' => 'dinda',
                'name' => 'Dinda Pratiwi',
                'role' => 'Scholarship Specialist',
                'price' => $defaultPrice,
                'photo' => file_exists(public_path('images/mentor/orang4.jpg')) ? asset('images/mentor/orang4.jpg') : null,
            ],
        ];
    }

    private function paymentMethodMap(): array
    {
        return [
            'transfer' => [
                'label' => 'Transfer Bank',
                'account_bank' => 'BCA',
                'account_number' => '1234567890',
                'account_name' => 'PT Mediamaz Scholar',
            ],
            'qris' => [
                'label' => 'QRIS',
                'account_bank' => null,
                'account_number' => null,
                'account_name' => null,
            ],
            'installment' => [
                'label' => 'Cicilan Internal',
                'account_bank' => null,
                'account_number' => null,
                'account_name' => null,
            ],
        ];
    }

    private function notifyAdmin(ScholarApplication $application): void
    {
        $adminEmail = env('ADMIN_NOTIFICATION_EMAIL');

        if (! $adminEmail) {
            return;
        }

        $previewUrl = route('scholar.preview', $application);

        $message = "Submission baru #{$application->id}\n"
            ."Nama: {$application->full_name}\n"
            ."Email: {$application->email}\n"
            ."WhatsApp: {$application->whatsapp}\n"
            ."Status rencana: {$application->plan_status_label}\n"
            ."Layanan: {$application->service_name}\n"
            ."Pembayaran: {$application->payment_method_label}\n"
            ."Total: ".$this->formatCurrency((int) $application->total_price)."\n"
            ."Preview: {$previewUrl}";

        try {
            Mail::raw($message, function ($mail) use ($adminEmail, $application) {
                $mail->to($adminEmail)
                    ->subject("Submission baru Mediamaz Scholar #{$application->id}");
            });
        } catch (\Throwable $exception) {
            report($exception);
        }
    }

    private function notifyCustomer(ScholarApplication $application): void
    {
        try {
            Mail::to($application->email)->send(new CustomerSubmissionSummaryMail(
                $application,
                route('scholar.preview', $application),
                route('scholar.preview.pdf', $application),
                $this->buildAdminWhatsappUrl($application),
            ));
        } catch (\Throwable $exception) {
            report($exception);
        }
    }

    private function buildAdminWhatsappUrl(?ScholarApplication $application = null): ?string
    {
        $number = preg_replace('/\D+/', '', (string) env('ADMIN_WHATSAPP_NUMBER', ''));

        if ($number === '') {
            return null;
        }

        $message = 'Halo admin Mediamaz Scholar, saya ingin konfirmasi submission.';

        if ($application) {
            $message = "Halo admin Mediamaz Scholar, saya sudah submit form.\n"
                ."ID Submission: #{$application->id}\n"
                ."Nama: {$application->full_name}\n"
                ."Email: {$application->email}\n"
                ."WhatsApp: {$application->whatsapp}\n"
                ."Status rencana: {$application->plan_status_label}\n"
                ."Layanan: {$application->service_name}\n"
                ."Pembayaran: {$application->payment_method_label}\n"
                ."Total: ".$this->formatCurrency((int) $application->total_price)."\n"
                ."Preview: ".route('scholar.preview', $application);
        }

        return 'https://wa.me/'.$number.'?text='.rawurlencode($message);
    }

    private function formatCurrency(int $amount): string
    {
        return 'Rp '.number_format($amount, 0, ',', '.');
    }

    private function qrisImageUrl(): ?string
    {
        $relativePath = 'images/qris.jpg';

        return file_exists(public_path($relativePath)) ? asset($relativePath) : null;
    }
}
