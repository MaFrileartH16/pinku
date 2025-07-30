<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8"/>
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Login - PinKu</title>

  <!-- Font & Tabler (optional for icons if needed) -->
  <link href="https://fonts.googleapis.com/css2?family=Instrument+Sans:wght@400;500;600&display=swap" rel="stylesheet"/>

  <style>
    :root {
      --primary: #6366f1;
      --font: 'Instrument Sans', sans-serif;
      --radius: 16px;
      --spacing: 16px;
      --font-size: 16px;
    }

    * {
      box-sizing: border-box;
    }

    html {
      font-size: var(--font-size);
    }

    body {
      margin: 0;
      font-family: var(--font);
      background-color: #f8fafc;
      display: flex;
      justify-content: center;
      align-items: center;
      min-height: 100vh;
      padding: calc(var(--spacing) * 2);
    }

    .card {
      background: #fff;
      padding: calc(var(--spacing) * 2);
      border-radius: calc(var(--radius) * 1);
      box-shadow: 0 16px 48px rgba(0, 0, 0, 0.05);
      max-width: 400px;
      width: 100%;
    }

    h2 {
      font-size: 1.5rem;
      font-weight: 600;
      text-align: center;
      margin-bottom: calc(var(--spacing) * 2);
      color: #1e293b;
    }

    .form-group {
      margin-bottom: var(--spacing);
    }

    label {
      display: block;
      margin-bottom: 8px;
      font-size: 0.875rem;
      font-weight: 500;
      color: #334155;
    }

    .input-wrapper {
      position: relative;
    }

    .input-wrapper input {
      width: 100%;
      padding: var(--spacing);
      padding-right: 48px;
      border: 1px solid #e2e8f0;
      border-radius: var(--radius);
      font-size: 1rem;
      background: #fff;
      transition: border 0.2s ease, box-shadow 0.2s ease;
    }

    .input-wrapper input:focus {
      outline: none;
      border-color: var(--primary);
      box-shadow: 0 0 0 3px rgba(99, 102, 241, 0.2);
    }

    .input-wrapper button {
      position: absolute;
      right: 16px;
      top: 50%;
      transform: translateY(-50%);
      background: none;
      border: none;
      padding: 0;
      cursor: pointer;
      color: #94a3b8;
    }

    .input-wrapper button:hover {
      color: #475569;
    }

    .input-wrapper svg {
      width: 20px;
      height: 20px;
    }

    button[type="submit"] {
      width: 100%;
      padding: var(--spacing);
      background-color: var(--primary);
      color: white;
      font-size: 1rem;
      font-weight: 600;
      border: none;
      border-radius: calc(var(--radius) * 2);
      cursor: pointer;
      transition: background-color 0.3s ease;
    }

    button[type="submit"]:hover {
      background-color: #4f46e5;
    }

    .text-center {
      text-align: center;
      margin-top: calc(var(--spacing) * 2);
      font-size: 0.875rem;
      color: #64748b;
    }

    .text-center a {
      color: var(--primary);
      text-decoration: none;
      font-weight: 500;
      margin-left: 4px;
    }

    .text-center a:hover {
      text-decoration: underline;
    }
  </style>
</head>
<body>

<div class="card">
  <h2>Login to your account</h2>
  <form action="{{ route('login') }}" method="POST">
    @csrf

    <div class="form-group">
      <label for="email">Email address</label>
      <div class="input-wrapper">
        <input type="email" name="email" id="email" placeholder="you@email.com" required/>
      </div>
    </div>

    <div class="form-group">
      <label for="password">Password</label>
      <div class="input-wrapper">
        <input type="password" name="password" id="password" placeholder="Your password" required/>
        <button type="button" onclick="togglePassword()" aria-label="Toggle password">
          <svg id="eyeIcon" xmlns="http://www.w3.org/2000/svg" fill="none"
               viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
            <path d="M15 12a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z"/>
            <path d="M2.46 12c1.7-4.2 5.4-7 9.54-7s7.84 2.8 9.54 7c-1.7 4.2-5.4 7-9.54 7s-7.84-2.8-9.54-7Z"/>
          </svg>
        </button>
      </div>
    </div>

    <button type="submit">Sign in</button>
  </form>

  <div class="text-center">
    Don’t have an account yet?
    <a href="{{ route('register') }}">Sign up</a>
  </div>
</div>

<script>
  function togglePassword() {
    const input = document.getElementById('password');
    const icon = document.getElementById('eyeIcon');
    const isHidden = input.type === 'password';

    input.type = isHidden ? 'text' : 'password';
    icon.innerHTML = isHidden
      ? `<path d="M3 3l18 18"/><path d="M10.6 10.6a2 2 0 0 0 2.8 2.8"/><path d="M5.6 5.6C4.2 7.2 3.2 9.5 2.5 12c1.7 4.2 5.4 7 9.5 7 2.4 0 4.6-.9 6.3-2.4M9.5 4.2c1-.1 2-.2 3-.2 4.1 0 7.8 2.8 9.5 7-1.2 3-3.3 5.4-6 6.5"/>`
      : `<path d="M15 12a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z"/><path d="M2.46 12c1.7-4.2 5.4-7 9.54-7s7.84 2.8 9.54 7c-1.7 4.2-5.4 7-9.54 7s-7.84-2.8-9.54-7Z"/>`;
  }
</script>

</body>
</html>
