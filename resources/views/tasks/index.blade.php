<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ config('app.name', 'Laravel Task Manager') }}</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
</head>
<body class="bg-gray-100">

<div class="max-w-3xl mx-auto py-6">
    <div class="flex gap-2 mb-6">
        <button id="show-tasks" class="bg-blue-600 text-white px-4 py-2 rounded">Tasks</button>
        <button id="show-projects" class="bg-green-600 text-white px-4 py-2 rounded">Projects</button>
    </div>

    <div id="tasks-section">
        <div class="bg-white p-4 rounded shadow mb-6">
            <form method="POST" action="{{ route('tasks.store') }}" class="flex gap-2 items-center">
                @csrf
                <input type="text" name="name" placeholder="Task name" class="flex-1 border p-2 rounded" required>
                <select name="project_id" class="border p-2 rounded">
                    <option value="">Choose Project</option>
                    @foreach($projects as $project)
                        <option value="{{ $project->id }}">{{ $project->name }}</option>
                    @endforeach
                </select>
                <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded">Add Task</button>
            </form>
        </div>

        <ul id="task-list" class="space-y-2">
            @foreach($tasks as $task)
            <li data-id="{{ $task->id }}" class="bg-white p-4 rounded shadow flex justify-between items-center">
                <div class="flex flex-col">
                    <div class="flex gap-8 justify-between items-center">
                        <span class="font-semibold">#{{ $task->priority }} - {{ $task->name }}</span>
                        <span class="text-sm text-gray-500"> {{ $task->created_at->diffForHumans() }}</span>
                    </div>
                    @if($task->project)
                        <span class="text-sm text-gray-500">{{ $task->project->name }}</span>
                    @endif
                </div>
                <div class="flex gap-2">
                    <a href="{{ route('tasks.edit', $task) }}" class="text-blue-600">Edit</a>
                    <form method="POST" action="{{ route('tasks.destroy', $task) }}" onsubmit="return confirm('Delete?')">
                        @csrf
                        @method('DELETE')
                        <button class="text-red-600">Delete</button>
                    </form>
                </div>
            </li>
            @endforeach
        </ul>
    </div>

    <div id="projects-section" class="hidden">
        <div class="bg-white p-4 rounded shadow mb-6">
            <form method="POST" action="{{ route('projects.store') }}" class="flex gap-2">
                @csrf
                <input type="text" name="name" placeholder="Project name" class="flex-1 border p-2 rounded" required>
                <button type="submit" class="bg-green-600 text-white px-4 py-2 rounded">Add Project</button>
            </form>
        </div>

        <ul class="space-y-2">
            @foreach($projects as $project)
                <li class="bg-white p-3 rounded shadow">{{ $project->name }}</li>
            @endforeach
        </ul>
    </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/sortablejs@1.15.0/Sortable.min.js"></script>
<script>
    const taskList = document.getElementById('task-list');
    new Sortable(taskList, {
        animation: 150,
        onEnd: function() {
            const ids = Array.from(taskList.children).map(li => li.dataset.id);
            fetch("{{ route('tasks.reorder') }}", {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
                body: JSON.stringify({ ids })
            }).then(res => {
                if(res.ok) location.reload();
            });
        }
    });

    const tasksSection = document.getElementById('tasks-section');
    const projectsSection = document.getElementById('projects-section');

    document.getElementById('show-tasks').addEventListener('click', () => {
        tasksSection.classList.remove('hidden');
        projectsSection.classList.add('hidden');
    });

    document.getElementById('show-projects').addEventListener('click', () => {
        projectsSection.classList.remove('hidden');
        tasksSection.classList.add('hidden');
    });
</script>
</body>
</html>
