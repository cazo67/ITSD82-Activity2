<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Dashboard</title>
  <link rel="stylesheet" href="{{ asset('app.css') }}">
</head>
<body>
  <div class="wrap">
    <div class="topbar">
      <div class="brand">
        <div class="badge"></div>
        <div>
          <h1>Dashboard</h1>
          <p>Hi, {{ auth()->user()->name }} 👋</p>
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

    <div class="grid">
      <div class="card">
        <h2>Quick info</h2>
        <p>Your account is active. Next step is managing your personal tasks list.</p>
      </div>

      <div class="card">
        <h2>Shortcuts</h2>
        <p>• Go to Tasks to add / complete / delete items</p>
        <p>• Logout to test protected routes</p>
      </div>
    </div>
  </div>
</body>
</html>
