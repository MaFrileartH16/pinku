<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <title>Bukti Peminjaman</title>
  <style>
    body {
      font-family: DejaVu Sans, sans-serif;
      font-size: 14px;
      background-color: #ffffff;
      color: #1e293b;
      padding: 32px;
    }

    h2, h3 {
      font-weight: 600;
      color: #1e293b;
      margin-bottom: 16px;
    }

    .box {
      border: 1px solid #cbd5e1;
      border-radius: 16px;
      padding: 24px;
      background-color: #f8fafc;
      margin-bottom: 32px;
    }

    p {
      margin: 0 0 12px 0;
      line-height: 1.6;
    }

    strong {
      color: #0f172a;
    }

    img {
      margin-top: 8px;
      border: 1px solid #e2e8f0;
      border-radius: 8px;
      width: 250px;
    }
  </style>
</head>
<body>
<h2>Bukti Peminjaman Buku</h2>

<div class="box">
  <p><strong>Nama:</strong> {{ $loan->user->name }}</p>
  <p><strong>Judul Buku:</strong> {{ $loan->book_title }}</p>
  <p><strong>Status:</strong> {{ ucfirst($loan->status) }}</p>
  <p><strong>Tanggal:</strong> {{ $loan->created_at->format('d M Y') }}</p>
</div>

@if($loan->signature_path)
  <h3>Tanda Tangan</h3>
  <img src="{{ public_path('storage/'.$loan->signature_path) }}" alt="Signature">
@endif
</body>
</html>
