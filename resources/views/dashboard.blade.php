<!doctype html>
<html lang="en">

<head>
  <meta charset="utf-8"/>
  <meta name="viewport" content="width=device-width,initial-scale=1"/>
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <title>Dashboard – PinKu</title>
  <link href="https://fonts.googleapis.com/css2?family=Instrument+Sans:wght@400;500;600&display=swap" rel="stylesheet"/>
  <link href="{{ asset('dist/css/tabler.css') }}" rel="stylesheet"/>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@tabler/icons-webfont@latest/tabler-icons.min.css">
  <style>
    :root {
      --primary: #6366f1;
      --font: 'Instrument Sans', ui-sans-serif, system-ui;
      --radius: 16px;
      --spacing: 16px;
      --font-size: 16px;
    }

    html {
      font-size: var(--font-size);
    }

    body {
      font-family: var(--font);
      background-color: #f9fafb;
      color: #1e293b;
    }

    h1, h2, h3, .page-title {
      font-weight: 600;
      color: #1e293b;
    }

    .card {
      border-radius: var(--radius);
      box-shadow: 0 16px 32px rgba(0, 0, 0, 0.04);
      border: none;
    }

    .card-body {
      padding: calc(var(--spacing) * 2);
    }

    .card-header {
      padding: calc(var(--spacing) * 1.5) calc(var(--spacing) * 2);
      background-color: #fff;
      border-bottom: 1px solid #e2e8f0;
    }

    .form-control,
    .form-select {
      font-size: 1rem;
      padding: var(--spacing);
      border-radius: var(--radius);
    }

    .btn {
      font-size: 1rem;
      padding: var(--spacing) calc(var(--spacing) * 1.5);
      border-radius: var(--radius);
    }

    .btn-sm {
      padding: calc(var(--spacing) * 0.5) var(--spacing);
      font-size: 0.875rem;
    }

    .btn-primary {
      background-color: var(--primary);
      border-color: var(--primary);
      color: #fff;
    }

    .btn-primary:hover {
      background-color: #4f46e5;
    }

    .btn-danger {
      background-color: #ef4444;
      border-color: #ef4444;
      color: #fff;
    }

    .btn-danger:hover {
      background-color: #dc2626;
    }

    .btn-warning {
      background-color: #facc15;
      border-color: #facc15;
      color: #1e293b;
    }

    .btn-warning:hover {
      background-color: #eab308;
    }

    .modal-content {
      border-radius: var(--radius);
    }

    .avatar {
      border-radius: var(--radius);
      object-fit: cover;
    }

    .table th,
    .table td {
      font-size: 1rem;
      vertical-align: middle;
      padding: calc(var(--spacing) * 0.75) var(--spacing);
    }

    .table thead th {
      background-color: #f1f5f9;
      color: #334155;
      font-weight: 600;
    }

    .badge {
      border-radius: var(--radius);
      padding: 4px 12px;
      font-size: 0.875rem;
      font-weight: 500;
    }

    .modal-title {
      font-size: 1.25rem;
      font-weight: 600;
      margin-bottom: var(--spacing);
    }

    .btn-close {
      border-radius: var(--radius);
    }

    .navbar-brand a {
      font-weight: 600;
      font-size: 1.25rem;
      color: var(--primary);
      text-decoration: none;
    }

    .navbar-brand a:hover {
      text-decoration: underline;
    }

    @media (max-width: 768px) {
      .card-body {
        padding: var(--spacing);
      }

      .card-header {
        padding: var(--spacing);
      }

      .btn {
        padding: 12px 16px;
      }
    }
  </style>
</head>
<body>
<div class="page">
  {{-- ▸ NAVBAR --}}
  <header class="navbar navbar-expand-md d-print-none">
    <div class="container-xl">
      <div class="navbar-brand pe-0 pe-md-3"><a href=".">PinKu</a></div>

      {{-- avatar dropdown --}}
      <div class="nav-item dropdown ms-auto">
        <a class="nav-link d-flex lh-1 p-0 px-2" data-bs-toggle="dropdown" href="#">
          <span class="avatar avatar-sm" style="background-image:url(/static/avatars/000m.jpg)"></span>
          <div class="d-none d-xl-block ps-2">
            <div>{{ auth()->user()->name }}</div>
            <div class="mt-1 small text-secondary text-capitalize">
              {{ auth()->user()->role }}
            </div>
          </div>
        </a>

        <div class="dropdown-menu dropdown-menu-end dropdown-menu-arrow">
          <a class="dropdown-item" href="#"
             onclick="event.preventDefault();document.getElementById('logout-form').submit();">
            Logout
          </a>
          <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">@csrf</form>
        </div>
      </div>
    </div>
  </header>

  {{-- ▸ PAGE HEADER --}}
  <div class="page-wrapper">
    <div class="page-header d-print-none">
      <div class="container-xl">
        <h2 class="page-title mb-0">Dashboard</h2>
      </div>
    </div>

    {{-- ▸ PAGE BODY --}}
    <div class="page-body">
      <div class="container-xl">
        <div class="row row-deck row-cards">

          @php($role = auth()->user()->role)

          {{-- ================= ADMIN ================= --}}
          @if ($role === 'admin')
            {{-- statistik --}}
            @foreach ([['Petugas', $countPetugas], ['Mahasiswa', $countMahasiswa]] as [$lbl, $cnt])
              <div class="col-md-6 col-lg-3">
                <div class="card">
                  <div class="card-body text-center">
                    <div class="h1 mb-2">{{ $cnt }}</div>
                    <div class="text-muted">Jumlah {{ $lbl }}</div>
                  </div>
                </div>
              </div>
            @endforeach

            {{-- tabel pengguna --}}
            <div class="col-12">
              <div class="card">
                <div class="card-header">
                  <h3 class="card-title m-0">Pengguna</h3>
                  <button class="btn btn-primary ms-auto" data-bs-toggle="modal"
                          data-bs-target="#modal-user">
                    ➕ Tambah Pengguna
                  </button>
                </div>

                <div class="table-responsive">
                  <table class="table table-vcenter card-table">
                    <thead>
                    <tr>
                      <th>Nama</th>
                      <th>Email</th>
                      <th>Role</th>
                      <th>Aksi</th>
                    </tr>
                    </thead>
                    <tbody>
                    @foreach ($users as $u)
                      <tr>
                        <td>{{ $u->name }}</td>
                        <td>{{ $u->email }}</td>
                        <td class="text-capitalize">{{ $u->role }}</td>
                        <td class="text-end">
                          <button class="btn btn-sm btn-warning"
                                  data-bs-toggle="modal"
                                  data-bs-target="#modal-edit-{{ $u->id }}">Edit
                          </button>
                          <button class="btn btn-sm btn-danger" data-bs-toggle="modal"
                                  data-bs-target="#modal-delete-{{ $u->id }}">Hapus
                          </button>
                        </td>
                      </tr>
                    @endforeach
                    </tbody>
                  </table>
                </div>
              </div>
            </div>
          @endif

          {{-- ================= PETUGAS ================= --}}
          @if ($role === 'petugas')
            {{-- ... (bagian card statistik tetap sama) ... --}}
            @foreach ([['Menunggu', $countWaiting], ['Ditolak', $countRejected], ['Diterima', $countAccepted]] as [$lbl, $cnt])
              <div class="col-md-6 col-lg-3">
                <div class="card">
                  <div class="card-body text-center">
                    <div class="h1 mb-2">{{ $cnt }}</div>
                    <div class="text-muted">Pinjaman {{ $lbl }}</div>
                  </div>
                </div>
              </div>
            @endforeach

            <div class="col-12">
              <div class="card">
                <div class="card-header">
                  <h3 class="card-title">Daftar Peminjaman</h3>
                </div>
                <div class="table-responsive">
                  <table class="table table-hover table-striped">
                    <thead class="table-light">
                    <tr>
                      <th class="w-25">Buku</th>
                      <th>Peminjam</th>
                      <th class="text-center">Status</th>
                      <th class="text-end">Aksi</th>
                    </tr>
                    </thead>
                    <tbody>
                    @foreach ($loans as $loan)
                      <tr>
                        <td class="align-middle">
                          <div class="d-flex align-items-center">
                            @if ($loan->book_cover)
                              <img src="{{ asset('storage/' . $loan->book_cover) }}"
                                   class="avatar me-3"
                                   alt="{{ $loan->book_title }}">
                            @endif
                            <div>
                              <div class="fw-bold">{{ $loan->book_title }}</div>
                              <div class="text-muted small">
                                {{ $loan->book_author }}</div>
                            </div>
                          </div>
                        </td>
                        <td class="align-middle">
                          <div class="fw-bold">{{ $loan->user->name }}</div>
                          <div class="text-muted small">{{ $loan->user->email }}
                          </div>
                        </td>
                        <td class="align-middle text-center">
                                                            <span
                                                              class="badge
                                    @if ($loan->status === 'waiting') bg-warning
                                    @elseif($loan->status === 'accepted') bg-success
                                    @else bg-danger @endif">
                                                                {{ ucfirst($loan->status) }}
                                                            </span>
                        </td>
                        <td class="align-middle text-end">
                          <div class="d-flex justify-content-end gap-2">
                            <form method="POST"
                                  action="{{ route('loans.update', $loan) }}"
                                  class="w-50">
                              @csrf @method('PUT')
                              <select name="status"
                                      class="form-select form-select-sm"
                                      onchange="this.form.submit()">
                                @foreach (['waiting' => 'Menunggu', 'accepted' => 'Diterima', 'rejected' => 'Ditolak'] as $v => $t)
                                  <option value="{{ $v }}"
                                    @selected($loan->status == $v)>
                                    {{ $t }}</option>
                                @endforeach
                              </select>
                            </form>

                            <button type="button"
                                    class="btn btn-sm btn-icon btn-danger delete-btn"
                                    data-id="{{ $loan->id }}"
                                    data-title="{{ $loan->book_title }}"
                                    title="Hapus">
                              <i class="ti ti-trash"></i>
                            </button>
                          </div>
                        </td>
                      </tr>
                    @endforeach
                    </tbody>
                  </table>
                </div>
              </div>
            </div>

          @endif

          {{-- ================= MAHASISWA ================= --}}
          @if ($role === 'mahasiswa')
            @foreach ([['Menunggu', $countWaiting], ['Ditolak', $countRejected], ['Diterima', $countAccepted]] as [$lbl, $cnt])
              <div class="col-md-6 col-lg-3">
                <div class="card">
                  <div class="card-body text-center">
                    <div class="h1 mb-2">{{ $cnt }}</div>
                    <div class="text-muted">Pinjaman {{ $lbl }}</div>
                  </div>
                </div>
              </div>
            @endforeach

            <div class="col-12">
              <div class="card">
                <div class="table-responsive">
                  <table class="table table-vcenter">
                    <thead>
                    <tr>
                      <th>Buku</th>
                      <th>Status</th>
                      <th>QR</th>
                    </tr>
                    </thead>
                    <tbody>
                    @foreach ($loans as $loan)
                      <tr>
                        <td>{{ $loan->book_title }}</td>
                        <td>{{ ucfirst($loan->status) }}</td>
                        <td>
                          @if ($loan->qr_code_path)
                            <img src="{{ asset('storage/' . $loan->qr_code_path) }}"
                                 width="50">
                          @endif
                        </td>
                      </tr>
                    @endforeach
                    </tbody>
                  </table>
                </div>
              </div>
            </div>
          @endif

        </div>
      </div>
    </div>
  </div>
</div>

{{-- ======================== MODAL TAMBAH USER ======================== --}}
@if ($role === 'admin')
  <div class="modal modal-blur fade" id="modal-user" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
      <form class="modal-content" method="POST" action="{{ route('users.store') }}">
        @csrf
        <div class="modal-header">
          <h5 class="modal-title">Tambah Pengguna</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body">
          <div class="mb-3"><label class="form-label">Nama</label><input name="name"
                                                                         class="form-control" required></div>
          <div class="mb-3"><label class="form-label">Email</label><input type="email"
                                                                          name="email" class="form-control"
                                                                          required></div>
          <div class="mb-3"><label class="form-label">Password</label><input type="password"
                                                                             name="password"
                                                                             class="form-control" required>
          </div>
          <div class="mb-3">
            <label class="form-label">Role</label>
            <select name="role" class="form-select" required>
              <option value="mahasiswa">Mahasiswa</option>
              <option value="petugas">Petugas</option>
            </select>
          </div>
        </div>
        <div class="modal-footer">
          <button class="btn btn-link" data-bs-dismiss="modal">Batal</button>
          <button class="btn btn-primary">Simpan</button>
        </div>
      </form>
    </div>
  </div>

  {{-- ======================== MODAL EDIT & DELETE ======================== --}}
  @foreach ($users as $u)
    <div class="modal modal-blur fade" id="modal-edit-{{ $u->id }}" tabindex="-1">
      <div class="modal-dialog modal-dialog-centered">
        <form class="modal-content" method="POST" action="{{ route('users.update', $u) }}">
          @csrf @method('PUT')
          <div class="modal-header">
            <h5 class="modal-title">Edit Pengguna</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
          </div>
          <div class="modal-body">
            <div class="mb-3"><label class="form-label">Nama</label><input name="name"
                                                                           value="{{ $u->name }}"
                                                                           class="form-control" required>
            </div>
            <div class="mb-3"><label class="form-label">Email</label><input type="email"
                                                                            name="email"
                                                                            value="{{ $u->email }}"
                                                                            class="form-control" required>
            </div>
            <div class="mb-3"><label class="form-label">Password (kosongkan jika tidak
                diubah)</label><input type="password" name="password" class="form-control"></div>
            <div class="mb-3">
              <label class="form-label">Role</label>
              <select name="role" class="form-select" required>
                <option value="mahasiswa" @selected($u->role === 'mahasiswa')>Mahasiswa</option>
                <option value="petugas" @selected($u->role === 'petugas')>Petugas</option>
              </select>
            </div>
          </div>
          <div class="modal-footer">
            <button class="btn btn-link" data-bs-dismiss="modal">Batal</button>
            <button class="btn btn-primary">Update</button>
          </div>
        </form>
      </div>
    </div>

    <div class="modal modal-blur fade" id="modal-delete-{{ $u->id }}" tabindex="-1">
      <div class="modal-dialog modal-dialog-centered">
        <form class="modal-content" method="POST" action="{{ route('users.destroy', $u) }}">
          @csrf @method('DELETE')
          <div class="modal-header">
            <h5 class="modal-title">Hapus Pengguna</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
          </div>
          <div class="modal-body">Yakin ingin menghapus <strong>{{ $u->name }}</strong>?</div>
          <div class="modal-footer">
            <button class="btn btn-link" data-bs-dismiss="modal">Batal</button>
            <button class="btn btn-danger">Hapus</button>
          </div>
        </form>
      </div>
    </div>
  @endforeach
@endif

<!-- SweetAlert2 JS -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
  document.addEventListener('DOMContentLoaded', function () {
    // SweetAlert for delete confirmation
    document.querySelectorAll('.delete-btn').forEach(button => {
      button.addEventListener('click', function (e) {
        e.preventDefault();

        const loanId = this.getAttribute('data-id');
        const bookTitle = this.getAttribute('data-title');
        const url = `/pinjaman/${loanId}`;
        const token = document.querySelector('meta[name="csrf-token"]').content;

        Swal.fire({
          title: 'Apakah Anda yakin?',
          html: `Anda akan menghapus peminjaman untuk buku <strong>${bookTitle}</strong>`,
          icon: 'warning',
          showCancelButton: true,
          confirmButtonColor: '#d33',
          cancelButtonColor: '#3085d6',
          confirmButtonText: 'Ya, Hapus!',
          cancelButtonText: 'Batal',
          showLoaderOnConfirm: true,
          preConfirm: () => {
            return fetch(url, {
              method: 'POST',
              headers: {
                'X-CSRF-TOKEN': token,
                'Content-Type': 'application/json',
                'Accept': 'application/json'
              },
              body: JSON.stringify({
                _method: 'DELETE'
              })
            })
              .then(response => {
                if (!response.ok) {
                  throw new Error(response.statusText);
                }
                return response.json();
              })
              .catch(error => {
                Swal.showValidationMessage(
                  `Request failed: ${error}`
                );
              });
          },
          allowOutsideClick: () => !Swal.isLoading()
        }).then((result) => {
          if (result.isConfirmed) {
            if (result.value.success) {
              // Tampilkan pesan sukses sebentar lalu refresh
              Swal.fire({
                title: 'Berhasil!',
                text: result.value.message,
                icon: 'success',
                timer: 1000, // Tampilkan 1 detik
                showConfirmButton: false
              }).then(() => {
                window.location.reload(); // Refresh halaman
              });
            } else {
              // Tampilkan pesan error jika gagal
              Swal.fire({
                title: 'Gagal!',
                text: result.value.message,
                icon: 'error'
              });
            }
          }
        });
      });
    });

    // Status change notification
    const statusSelects = document.querySelectorAll('select[name="status"]');
    statusSelects.forEach(select => {
      select.addEventListener('change', function () {
        const form = this.closest('form');
        const newStatus = this.value;
        const statusMap = {
          'waiting': 'Menunggu',
          'accepted': 'Diterima',
          'rejected': 'Ditolak'
        };

        Swal.fire({
          title: 'Memproses...',
          html: `Mengubah status menjadi <strong>${statusMap[newStatus]}</strong>`,
          allowOutsideClick: false,
          didOpen: () => {
            Swal.showLoading();
            setTimeout(() => {
              form.submit();
            }, 500);
          }
        });
      });
    });
  });
</script>
<script src="{{ asset('dist/js/tabler.min.js') }}"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</body>
</html>
