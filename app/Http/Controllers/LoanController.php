<?php

namespace App\Http\Controllers;

use App\Models\Loan;
use Barryvdh\DomPDF\Facade\Pdf;
use Endroid\QrCode\QrCode;
use Endroid\QrCode\Writer\PngWriter;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class LoanController extends Controller
{
  public function index()
  {
    $user = auth()->user();

    if ($user->role === 'admin') {
      $loans = Loan::latest()->paginate(15);
      return view('loans.admin-index', compact('loans'));
    }

    if ($user->role === 'petugas') {
      $loans = Loan::latest()->paginate(15);
      return view('loans.petugas-index', compact('loans'));
    }

    $loans = Loan::where('user_id', $user->id)->latest()->paginate(15);
    return view('loans.mahasiswa-index', [
      'loans' => $loans,
      'countWaiting' => $loans->where('status', 'waiting')->count(),
      'countAccepted' => $loans->where('status', 'accepted')->count(),
      'countRejected' => $loans->where('status', 'rejected')->count(),
    ]);
  }

  public function store(Request $request)
  {
    abort_unless(auth()->user()->role === 'mahasiswa', 403);

    $data = $request->validate([
      'book_title' => 'required|string|max:255',
      'signature' => 'required|string',
    ]);

    $signaturePath = $this->saveBase64($data['signature'], 'signatures');

    Loan::create([
      'user_id' => auth()->id(),
      'status' => 'waiting',
      'book_title' => $data['book_title'],
      'signature_path' => $signaturePath,
    ]);

    return response()->noContent();
  }

  private function saveBase64(string $data, string $dir): string
  {
    $raw = base64_decode(preg_replace('#^data:image/\w+;base64,#', '', $data));
    $path = $dir . '/' . uniqid() . '.png';
    Storage::disk('public')->put($path, $raw);
    return $path;
  }

  public function edit(Loan $loan)
  {
    $this->authorizePetugas();
    return view('loans.petugas-edit', compact('loan'));
  }

  private function authorizePetugas(): void
  {
    abort_unless(auth()->user()->role === 'petugas', 403);
  }

  public function update(Request $request, Loan $loan)
  {
    $this->authorizePetugas();

    $request->validate([
      'status' => 'required|in:waiting,accepted,rejected'
    ]);

    $oldStatus = $loan->status;
    $newStatus = $request->status;

    if ($oldStatus === $newStatus) {
      return back()->with('info', 'Status tidak berubah');
    }

    if ($newStatus === 'accepted') {
      try {
        $this->generateLoanDocuments($loan);
      } catch (Exception $e) {
        return back()->with('error', 'Gagal membuat dokumen: ' . $e->getMessage());
      }
      return back()->with('success', 'Status diperbarui dan dokumen berhasil dibuat.');
    }

    if ($oldStatus === 'accepted' && $newStatus !== 'accepted') {
      $this->cleanupDocuments($loan);
      $loan->update([
        'status' => $newStatus,
        'pdf_path' => null,
        'qr_code_path' => null,
      ]);
    } else {
      $loan->update(['status' => $newStatus]);
    }

    return back()->with('success', 'Status berhasil diperbarui');
  }

  private function generateLoanDocuments(Loan $loan): void
  {
    $this->cleanupDocuments($loan);

    $pdfPath = $this->generatePdf($loan);
    $qrPath = $this->generateQr($pdfPath);

    $loan->update([
      'status' => 'accepted',
      'pdf_path' => $pdfPath,
      'qr_code_path' => $qrPath,
    ]);
  }

  private function cleanupDocuments(Loan $loan): void
  {
    $files = [
      $loan->pdf_path,
      $loan->qr_code_path,
    ];

    foreach ($files as $file) {
      if ($file && Storage::disk('public')->exists($file)) {
        Storage::disk('public')->delete($file);
      }
    }
  }

  private function generatePdf(Loan $loan): string
  {
    $pdf = Pdf::loadView('loans.pdf', compact('loan'));
    $path = 'pdf/' . uniqid() . '.pdf';
    Storage::disk('public')->put($path, $pdf->output());
    return $path;
  }

  private function generateQr(string $pdfPath): string
  {
    $url = asset('storage/' . $pdfPath);
    $qrCode = new QrCode($url);
    $qrCode->setSize(200)->setMargin(10);

    $writer = new PngWriter();
    $png = $writer->write($qrCode)->getString();

    $path = 'qr/' . uniqid() . '.png';
    Storage::disk('public')->put($path, $png);
    return $path;
  }

  public function destroy(Loan $loan)
  {
    $this->authorizePetugas();

    try {
      $files = [
        $loan->pdf_path,
        $loan->qr_code_path,
        $loan->signature_path
      ];

      foreach ($files as $file) {
        if ($file && Storage::disk('public')->exists($file)) {
          Storage::disk('public')->delete($file);
        }
      }

      $loan->delete();

      return response()->json([
        'success' => true,
        'message' => 'Pinjaman berhasil dihapus'
      ]);
    } catch (Exception $e) {
      return response()->json([
        'success' => false,
        'message' => 'Gagal menghapus: ' . $e->getMessage()
      ], 500);
    }
  }

  public function pdf(Loan $loan)
  {
    abort_unless($loan->user_id === auth()->id(), 403);
    return Storage::disk('public')->download($loan->pdf_path);
  }
}
