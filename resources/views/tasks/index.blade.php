<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Tasks</title>
  <link rel="stylesheet" href="{{ asset('app.css') }}">
</head>
<body>
  <div class="wrap">

    <div class="topbar">
      <div class="brand">
        <div class="badge"></div>
          <div>
            <h1>Tasks</h1>
            <p>{{ auth()->user()->name }}'s personal list</p>
          </div>
        </div>
      
        <a href="/profile" style="text-decoration:none;">
          <button class="btn btn-ghost" type="button">Profile</button>
        </a>
        <form method="POST" action="/logout">
          @csrf
          <button class="btn btn-dark">Logout</button>
        </form>
      </div>
    </div>

    <!-- Two column grid layout -->
    <div class="grid-layout">
      
      <!-- Add Task Card - Left Side (1/4) -->
      <div class="card add-task-card">
        <h2>Add Task</h2>
        <p>Keep it short and clear.</p>

        <form method="POST" action="/tasks" style="margin-top:20px;display:flex;flex-direction:column;gap:12px;">
          @csrf
          <input class="input" name="title" placeholder="What needs to be done?" required>
          <button class="btn btn-dark" type="submit">Add Task</button>
        </form>

        @error('title')
          <p style="margin-top:10px;color:#dc2626;font-size:13px;font-weight:500;">{{ $message }}</p>
        @enderror
      </div>

      <!-- Task List Card - Right Side (3/4) -->
      <div class="card tasks-list-card">
        <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:4px;">
          <h2>Your Tasks</h2>
          <span style="font-size:13px;font-weight:600;color:var(--muted);background:#f1f5f9;padding:4px 10px;border-radius:8px;">
            {{ $tasks->count() }} {{ $tasks->count() === 1 ? 'task' : 'tasks' }}
          </span>
        </div>
        <p style="margin-bottom:16px;">{{ $tasks->where('completed', false)->count() }} active, {{ $tasks->where('completed', true)->count() }} completed</p>

        <div style="display:flex;flex-direction:column;gap:8px;">
          @forelse($tasks as $task)
            <div class="task">
              <form method="POST" action="/tasks/{{ $task->id }}">
                @csrf
                @method('PATCH')
                <button class="iconbtn" type="submit" title="Toggle complete" style="font-size:20px;">
                  {{ $task->completed ? '✅' : '⬜' }}
                </button>
              </form>

              <div class="task-title {{ $task->completed ? 'task-done' : '' }}">
                {{ $task->title }}
              </div>

              <form method="POST" action="/tasks/{{ $task->id }}">
                @csrf
                @method('DELETE')
                <button class="iconbtn danger" type="submit" title="Delete task" style="font-size:18px;font-weight:700;">✕</button>
              </form>
            </div>
          @empty
            <div style="text-align:center;padding:40px 20px;">
              <div style="font-size:48px;margin-bottom:12px;opacity:0.3;">📝</div>
              <p style="color:var(--muted);font-size:15px;margin:0;">No tasks yet. Add your first one!</p>
            </div>
          @endforelse
        </div>
      </div>

    </div>
  </div>
</body>
</html>