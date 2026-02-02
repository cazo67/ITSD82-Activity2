<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Profile</title>
  <link rel="stylesheet" href="{{ asset('app.css') }}">
</head>
<body>
  <div class="wrap">
    <div class="topbar">
      <div class="brand">
        <div class="badge"></div>
        <div>
          <h1>Profile</h1>
          <p>View and update your account</p>
        </div>
      </div>

      <div class="actions">
        <a href="/tasks" style="text-decoration:none;">
          <button class="btn btn-ghost" type="button">Tasks</button>
        </a>

        <form method="POST" action="/logout">
          @csrf
          <button class="btn btn-dark">Logout</button>
        </form>
      </div>
    </div>

    <div class="grid-layout">
      <div class="card">
        <h2>Your Info</h2>
        <p>Update your name, email, and optional password.</p>

        @if(session('success'))
          <p style="margin-top:14px;color:#166534;font-weight:600;">
            {{ session('success') }}
          </p>
        @endif

        <form method="POST" action="/profile" style="margin-top:18px;display:flex;flex-direction:column;gap:12px;">
          @csrf

          <div>
            <label style="font-weight:700;">Name</label>
            <input class="input" name="name" value="{{ old('name', auth()->user()->name) }}" required>
            @error('name')
              <p style="margin-top:8px;color:#dc2626;font-size:13px;font-weight:600;">{{ $message }}</p>
            @enderror
          </div>

          <div>
            <label style="font-weight:700;">Email</label>
            <input class="input" type="email" name="email" value="{{ old('email', auth()->user()->email) }}" required>
            @error('email')
              <p style="margin-top:8px;color:#dc2626;font-size:13px;font-weight:600;">{{ $message }}</p>
            @enderror
          </div>

          <hr style="border:none;border-top:1px solid var(--border);margin:6px 0;">

          <div>
            <label style="font-weight:700;">Current Password (required only if changing password)</label>
            <input class="input" type="password" name="current_password" placeholder="Enter current password">
            @error('current_password')
              <p style="margin-top:8px;color:#dc2626;font-size:13px;font-weight:600;">{{ $message }}</p>
            @enderror
          </div>

          <div>
            <label style="font-weight:700;">New Password (optional)</label>
            <input class="input" type="password" name="new_password" placeholder="Min 8 characters">
            @error('new_password')
              <p style="margin-top:8px;color:#dc2626;font-size:13px;font-weight:600;">{{ $message }}</p>
            @enderror
          </div>

          <button class="btn btn-dark" type="submit">Save Changes</button>
        </form>
      </div>

      <div class="card">
        <h2>Account Preview</h2>
        <p>This is what’s stored for your account.</p>

        <div style="margin-top:14px;line-height:1.8;">
          <div><b>Name:</b> {{ auth()->user()->name }}</div>
          <div><b>Email:</b> {{ auth()->user()->email }}</div>
          <div><b>Member since:</b> {{ auth()->user()->created_at->format('M d, Y') }}</div>
        </div>
      </div>
    </div>
  </div>
</body>
</html>
