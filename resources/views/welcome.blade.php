<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8"/>
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>PinKu</title>
  <meta name="csrf-token" content="{{ csrf_token() }}">

  <!-- Fonts & Tabler -->
  <link rel="preconnect" href="https://fonts.googleapis.com"/>
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin/>
  <link href="https://fonts.googleapis.com/css2?family=Instrument+Sans:wght@400;500;600&display=swap" rel="stylesheet"/>
  <link rel="stylesheet" href="https://unpkg.com/@tabler/core@1.0.0-beta20/dist/css/tabler.min.css"/>

  <style>
    :root {
      --tblr-font-sans-serif: 'Instrument Sans', ui-sans-serif, system-ui;
      --tblr-primary: #6366f1;
      --tblr-radius: 16px;
      --base-font-size: 16px;
      --spacing-base: 16px;
    }

    html {
      font-size: var(--base-font-size);
    }

    body {
      background-color: #f9fafb;
      font-family: var(--tblr-font-sans-serif);
      line-height: 1.6;
      padding-top: calc(var(--spacing-base) * 2);
      color: #1e293b;
    }

    h1, h3 {
      font-weight: 600;
      margin-bottom: var(--spacing-base);
    }

    .container-xl {
      max-width: 1280px;
      margin: auto;
      padding-left: calc(var(--spacing-base) * 2);
      padding-right: calc(var(--spacing-base) * 2);
    }

    .input-icon {
      margin-bottom: calc(var(--spacing-base) * 2);
    }

    .input-icon-addon {
      padding-left: var(--spacing-base);
      color: #94a3b8;
    }

    .card {
      border: none;
      box-shadow: 0 8px 32px rgba(0, 0, 0, 0.05);
      overflow: hidden;
      display: flex;
      flex-direction: column;
      height: 100%;
      transition: all 0.3s ease;
      border-radius: var(--tblr-radius);
    }

    .card:hover {
      transform: translateY(-4px);
    }

    .card-img-top {
      height: 320px;
      object-fit: cover;
      transition: transform 0.3s ease;
    }

    .card:hover .card-img-top {
      transform: scale(1.04);
    }

    .card-body {
      padding: calc(var(--spacing-base) * 2);
      display: flex;
      flex-direction: column;
      justify-content: space-between;
    }

    .book-title {
      font-size: 1rem;
      font-weight: 600;
      margin-bottom: var(--spacing-base);
      color: #111827;
      display: -webkit-box;
      -webkit-line-clamp: 2;
      -webkit-box-orient: vertical;
      overflow: hidden;
    }

    .form-control, .btn {
      font-size: 1rem;
      padding: var(--spacing-base) calc(var(--spacing-base) * 1.5);
      border-radius: var(--tblr-radius);
      transition: all 0.2s ease-in-out;
    }

    .btn-outline-primary {
      border-color: var(--tblr-primary);
      color: var(--tblr-primary);
    }

    .btn-outline-primary:hover {
      background-color: var(--tblr-primary);
      color: #fff;
    }

    .btn:focus,
    .form-control:focus {
      outline: none;
      box-shadow: 0 0 0 3px rgba(99, 102, 241, 0.3);
      border-color: var(--tblr-primary);
    }

    .placeholder {
      height: 320px;
      background: #f3f4f6;
      display: flex;
      align-items: center;
      justify-content: center;
      color: #9ca3af;
      font-size: 1rem;
      border-radius: var(--tblr-radius);
    }

    canvas {
      border: 1px dashed #cbd5e1;
      width: 100%;
      height: 200px;
      background: white;
      border-radius: var(--tblr-radius);
      touch-action: none;
    }

    .modal-title {
      font-size: 1.25rem;
      font-weight: 600;
      margin-bottom: var(--spacing-base);
    }

    #books {
      margin-bottom: calc(var(--spacing-base) * 3);
    }

    #empty-state img {
      opacity: 0.6;
      margin-bottom: calc(var(--spacing-base) * 2);
    }

    #loading-indicator {
      margin-top: calc(var(--spacing-base) * 2);
    }

    .card,
    .btn,
    .form-control,
    canvas,
    img,
    input,
    textarea,
    .modal-content,
    .placeholder,
    .input-icon,
    #signature-canvas {
      border-radius: var(--tblr-radius) !important;
    }
  </style>
</head>
<body class="pt-5">
<div class="container-xl">
  <div class="d-flex justify-content-end mb-3" id="auth-buttons"></div>

  <h1 class="h2 mb-4">Find a Book</h1>
  <div class="input-icon mb-4">
    <span class="input-icon-addon">
      <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24"
           viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none"
           stroke-linecap="round" stroke-linejoin="round">
        <circle cx="10" cy="10" r="7"/>
        <line x1="21" y1="21" x2="15" y2="15"/>
      </svg>
    </span>
    <input id="searchQuery" type="text" class="form-control" placeholder="Search by title..."/>
  </div>

  <div id="books" class="row g-4"></div>
  <div id="empty-state" class="text-center text-muted d-none mt-5">
    <img src="https://tabler.io/static/illustrations/undraw_book_lover.svg" width="180"/>
    <p>No books found. Try another keyword.</p>
  </div>
  <div id="loading-indicator" class="text-center text-muted d-none">
    <span class="spinner-border spinner-border-sm me-2" role="status"></span>Loading books...
  </div>
</div>

<!-- Modal -->
<div class="modal modal-blur fade" id="modal-pinjam" tabindex="-1" role="dialog" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h3 class="modal-title">Confirm Borrowing</h3>
        <button class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <p class="text-muted mb-2" id="modal-title"></p>
        <div class="mb-3">
          <label class="form-label">Sign below:</label>
          <canvas id="signature-canvas"></canvas>
          <button class="btn btn-secondary btn-sm mt-2" onclick="clearCanvas()">Clear</button>
        </div>
      </div>
      <div class="modal-footer">
        <button class="btn btn-link" data-bs-dismiss="modal">Cancel</button>
        <button class="btn btn-primary" onclick="confirmPinjam()">Confirm</button>
      </div>
    </div>
  </div>
</div>

<!-- Scripts -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="https://unpkg.com/@tabler/core@1.0.0-beta20/dist/js/tabler.min.js"></script>
<script>
  let query = '', startIndex = 0, loading = false;
  let canvas, ctx, drawing = false, selectedBook = null;
  const isLoggedIn = {{ auth()->check() ? 'true' : 'false' }};
  const authWrap = document.getElementById('auth-buttons');

  authWrap.innerHTML = isLoggedIn ? `
  <a href="{{ route('dashboard') }}" class="btn btn-primary me-2">Dashboard</a>
  <form method="POST" action="{{ route('logout') }}" class="d-inline">
    <input type="hidden" name="_token" value="{{ csrf_token() }}">
    <button class="btn btn-danger" type="submit">Logout</button>
  </form>` :
    `<a href="{{ route('login') }}" class="btn btn-primary me-2">Login</a>
  <a href="{{ route('register') }}" class="btn btn-outline-primary">Register</a>`;

  document.getElementById('searchQuery').addEventListener('input', e => {
    query = e.target.value.trim();
    startIndex = 0;
    document.getElementById('books').innerHTML = '';
    fetchBooks();
  });

  window.addEventListener('scroll', () => {
    if (window.innerHeight + window.scrollY >= document.body.offsetHeight - 120) {
      fetchBooks();
    }
  });

  function safeThumb(link) {
    return link ? link.replace(/^http:\/\//i, 'https://') : '';
  }

  async function fetchBooks() {
    if (loading || !query) return;
    loading = true;
    document.getElementById('loading-indicator').classList.remove('d-none');
    try {
      const url = `https://www.googleapis.com/books/v1/volumes?q=${encodeURIComponent(query)}&startIndex=${startIndex}&maxResults=10`;
      const res = await fetch(url);
      const data = await res.json();
      const wrap = document.getElementById('books');
      if ((data.items || []).length === 0 && startIndex === 0) {
        document.getElementById('empty-state').classList.remove('d-none');
      } else {
        document.getElementById('empty-state').classList.add('d-none');
      }
      (data.items || []).forEach(b => {
        const v = b.volumeInfo;
        const col = document.createElement('div');
        col.className = 'col-sm-6 col-lg-4';
        const thumb = safeThumb(v.imageLinks?.thumbnail);
        col.innerHTML = `
        <div class="card h-100">
          ${thumb
          ? `<img src="${thumb}" class="card-img-top" alt="cover">`
          : `<div class="placeholder">No Image</div>`}
          <div class="card-body d-flex flex-column">
            <h3 class="book-title" title="${v.title}">${v.title}</h3>
            <button class="btn btn-outline-primary mt-auto w-100" onclick='openModal(${JSON.stringify(v)})'>Borrow</button>
          </div>
        </div>`;
        wrap.appendChild(col);
      });
      startIndex += 10;
    } catch (e) {
      console.error('Fetch error:', e);
    }
    document.getElementById('loading-indicator').classList.add('d-none');
    loading = false;
  }

  function openModal(info) {
    if (!isLoggedIn) {
      Swal.fire({
        icon: 'warning',
        title: 'Login Required',
        text: 'You must login to borrow a book',
        confirmButtonText: 'Login',
        showCancelButton: true
      }).then((result) => {
        if (result.isConfirmed) {
          window.location.href = "{{ route('login') }}";
        }
      });
      return;
    }

    selectedBook = info;
    document.getElementById('modal-title').textContent = info.title;
    new bootstrap.Modal(document.getElementById('modal-pinjam')).show();
    setTimeout(initCanvas, 200);
  }

  function initCanvas() {
    canvas = document.getElementById('signature-canvas');
    canvas.width = canvas.clientWidth;
    canvas.height = 200;
    ctx = canvas.getContext('2d');
    ctx.lineWidth = 2;
    ctx.lineCap = 'round';
    clearCanvas();
    canvas.onmousedown = start;
    canvas.onmousemove = draw;
    canvas.onmouseup = canvas.onmouseleave = end;
    canvas.ontouchstart = e => {
      e.preventDefault();
      start(e.touches[0]);
    };
    canvas.ontouchmove = e => {
      e.preventDefault();
      draw(e.touches[0]);
    };
    canvas.ontouchend = end;

    function start(e) {
      drawing = true;
      ctx.beginPath();
      ctx.moveTo(getX(e), getY(e));
    }

    function draw(e) {
      if (!drawing) return;
      ctx.lineTo(getX(e), getY(e));
      ctx.stroke();
    }

    function end() {
      drawing = false;
    }
  }

  function getX(e) {
    return e.clientX - canvas.getBoundingClientRect().left;
  }

  function getY(e) {
    return e.clientY - canvas.getBoundingClientRect().top;
  }

  function clearCanvas() {
    if (ctx) ctx.clearRect(0, 0, canvas.width, canvas.height);
  }

  function isCanvasBlank(c) {
    const blank = document.createElement('canvas');
    blank.width = c.width;
    blank.height = c.height;
    return c.toDataURL() === blank.toDataURL();
  }

  function confirmPinjam() {
    if (!ctx || isCanvasBlank(canvas)) {
      Swal.fire({icon: 'error', title: 'Oops...', text: 'Signature is required before confirming.'});
      return;
    }

    const payload = {
      book_title: selectedBook.title,
      signature: canvas.toDataURL('image/png')
    };

    fetch("{{ route('loans.store') }}", {
      method: 'POST',
      headers: {
        'Content-Type': 'application/json',
        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
      },
      body: JSON.stringify(payload)
    }).then(res => {
      if (res.status === 204) {
        Swal.fire({icon: 'success', title: 'Success!', text: 'Book successfully borrowed.'});
      } else {
        return res.text().then(txt => {
          console.error('Error response:', txt);
          Swal.fire({icon: 'error', title: 'Failed', text: 'Borrowing failed, please try again.'});
        });
      }
    }).catch(err => {
      console.error('Network error:', err);
      Swal.fire({icon: 'error', title: 'Error', text: 'Network error occurred.'});
    });

    bootstrap.Modal.getInstance(document.getElementById('modal-pinjam')).hide();
  }
</script>
</body>
</html>
