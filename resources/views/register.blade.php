<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8"/>
  <meta name="viewport" content="width=device-width, initial-scale=1"/>
  <title>Register - PinKu</title>

  <!-- Tabler & Font -->
  <link href="https://unpkg.com/@tabler/core@1.0.0-beta20/dist/css/tabler.min.css" rel="stylesheet"/>
  <link href="https://fonts.googleapis.com/css2?family=Instrument+Sans:wght@400;500;600&display=swap" rel="stylesheet"/>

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
      display: flex;
      justify-content: center;
      align-items: center;
      min-height: 100vh;
      padding: calc(var(--spacing-base) * 2);
    }

    .card-register {
      background: #fff;
      border-radius: calc(var(--tblr-radius) * 2);
      box-shadow: 0 16px 48px rgba(0, 0, 0, 0.05);
      padding: calc(var(--spacing-base) * 3);
      width: 100%;
      max-width: 480px;
    }

    h2 {
      font-size: 1.5rem;
      font-weight: 600;
      text-align: center;
      margin-bottom: calc(var(--spacing-base) * 2);
      color: #1e293b;
    }

    .form-label {
      font-weight: 500;
      margin-bottom: 8px;
      color: #1f2937;
    }

    .form-control {
      padding: var(--spacing-base);
      border-radius: var(--tblr-radius);
      font-size: 1rem;
    }

    .form-control:focus {
      outline: none;
      box-shadow: 0 0 0 3px rgba(99, 102, 241, 0.2);
      border-color: var(--tblr-primary);
    }

    .btn-primary {
      padding: var(--spacing-base);
      font-size: 1rem;
      font-weight: 500;
      border-radius: calc(var(--tblr-radius) * 2);
      background-color: var(--tblr-primary);
      border: none;
      transition: background-color 0.3s ease;
    }

    .btn-primary:hover {
      background-color: #4f46e5;
    }

    .position-relative {
      position: relative;
    }

    .toggle-password {
      position: absolute;
      right: 24px;
      top: 50%;
      transform: translateY(-50%);
      cursor: pointer;
      color: #9ca3af;
    }

    .toggle-password:hover {
      color: #4f46e5;
    }

    .footer-text {
      text-align: center;
      margin-top: calc(var(--spacing-base) * 2);
      font-size: 0.875rem;
      color: #6b7280;
    }

    .footer-text a {
      color: var(--tblr-primary);
      text-decoration: none;
      font-weight: 500;
    }

    .footer-text a:hover {
      text-decoration: underline;
    }
  </style>
</head>
<body>
<div class="card card-register">
  <h2>Create an Account</h2>
  <form action="/register" method="POST">
    <div class="mb-4">
      <label class="form-label" for="name">Full Name</label>
      <input type="text" id="name" name="name" class="form-control" placeholder="Your full name" required/>
    </div>

    <div class="mb-4">
      <label class="form-label" for="email">Email Address</label>
      <input type="email" id="email" name="email" class="form-control" placeholder="you@example.com" required/>
    </div>

    <div class="mb-4 position-relative">
      <label class="form-label" for="password">Password</label>
      <input type="password" id="password" name="password" class="form-control" placeholder="Create password" required/>
      <span class="toggle-password" onclick="togglePassword('password')">
        <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="20" height="20" viewBox="0 0 24 24"
             stroke="currentColor" fill="none" stroke-width="2">
          <path d="M0 0h24v24H0z" stroke="none"/>
          <circle cx="12" cy="12" r="2"/>
          <path
            d="M22 12c-2.667 4.5 -6 6.75 -10 6.75s-7.333 -2.25 -10 -6.75c2.667 -4.5 6 -6.75 10 -6.75s7.333 2.25 10 6.75z"/>
        </svg>
      </span>
    </div>

    <div class="mb-4">
      <label class="form-label" for="confirm-password">Confirm Password</label>
      <input type="password" id="confirm-password" name="password_confirmation" class="form-control"
             placeholder="Repeat password" required/>
    </div>

    <button type="submit" class="btn btn-primary w-100 mt-3">Register</button>
  </form>

  <div class="footer-text">
    Already have an account? <a href="/login">Sign in</a>
  </div>
</div>

<script>
  function togglePassword(id) {
    const input = document.getElementById(id);
    input.type = input.type === 'password' ? 'text' : 'password';
  }
</script>
</body>
</html>
