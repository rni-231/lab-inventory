<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Loan;
use App\Models\LabClearanceCertificate;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class LabClearanceCertificateController extends Controller
{
    /**
     * Memeriksa apakah mahasiswa masih memiliki barang pinjaman
     * yang belum dikembalikan.
     */
    private function hasOutstandingLoans(int $userId): bool
    {
        return Loan::where('user_id', $userId)
            ->whereIn('status', [
                'approved',
                'borrowed',
                'partially_returned',
                'overdue',
            ])
            ->whereHas('items', function ($query) {
                $query->whereRaw(
                    'COALESCE(loan_items.returned_quantity, 0) < loan_items.quantity'
                );
            })
            ->exists();
    }

    public function index(Request $request)
    {
        $students = User::role('mahasiswa')
            ->when($request->search, function ($query, $search) {
                $query->where(function ($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%")
                        ->orWhere('nim', 'like', "%{$search}%");
                });
            })
            ->orderBy('name')
            ->paginate(10)
            ->withQueryString();

        $certificates = LabClearanceCertificate::with([
            'student',
            'issuer',
        ])
            ->latest('issued_at')
            ->latest('id')
            ->paginate(10, ['*'], 'certificates_page');

        return view('admin.lab-clearance.index', compact(
            'students',
            'certificates'
        ));
    }

    public function store(User $user)
    {
        abort_unless($user->hasRole('mahasiswa'), 404);

        if (empty($user->nim)) {
            return back()->with(
                'error',
                'Mahasiswa belum memiliki NIM. Lengkapi data mahasiswa terlebih dahulu.'
            );
        }

        $certificate = DB::transaction(function () use ($user) {
            $student = User::whereKey($user->id)
                ->lockForUpdate()
                ->firstOrFail();

            // Periksa kembali pinjaman sebelum menerbitkan surat.
            if ($this->hasOutstandingLoans($student->id)) {
                return null;
            }

            return LabClearanceCertificate::create([
                'certificate_number' => 'SKBL/'
                    . now()->format('Ymd')
                    . '/'
                    . Str::upper(Str::random(6)),
                'user_id' => $student->id,
                'student_name' => $student->name,
                'student_nim' => $student->nim,
                'issued_by' => auth()->id(),
                'issued_at' => now()->toDateString(),
            ]);
        });

        if (!$certificate) {
            return back()->with(
                'error',
                'Surat tidak dapat diterbitkan karena mahasiswa masih memiliki barang yang belum dikembalikan.'
            );
        }

        return redirect()
            ->route('admin.lab-clearance.index')
            ->with(
                'success',
                'Surat bebas laboratorium berhasil diterbitkan.'
            );
    }

    public function download(LabClearanceCertificate $certificate)
    {
        // Validasi ulang sebelum mengizinkan PDF diunduh.
        if ($this->hasOutstandingLoans($certificate->user_id)) {
            return back()->with(
                'error',
                'PDF tidak dapat diunduh karena mahasiswa masih memiliki barang yang belum dikembalikan.'
            );
        }

        $fileName = 'surat-bebas-laboratorium-'
            . Str::slug($certificate->student_nim)
            . '-'
            . $certificate->id
            . '.pdf';

        // Gunakan PDF tersimpan jika masih tersedia.
        if (
            $certificate->pdf_path &&
            Storage::disk('public')->exists($certificate->pdf_path)
        ) {
            return Storage::disk('public')->download(
                $certificate->pdf_path,
                $fileName
            );
        }

        // Buat PDF jika belum tersedia.
        $pdf = Pdf::loadView(
            'admin.lab-clearance.pdf',
            compact('certificate')
        )->setPaper('a4', 'portrait');

        $path = 'lab-clearance/' . $fileName;

        Storage::disk('public')->put($path, $pdf->output());

        $certificate->update([
            'pdf_path' => $path,
        ]);

        return $pdf->download($fileName);
    }
}
