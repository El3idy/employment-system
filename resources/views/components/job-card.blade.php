@props(['job'])

<div class="flex items-center justify-between gap-4 p-4">

    <div class="flex-1 font-medium text-gray-900">
        {{ $job->title }}
    </div>

    <div class="w-32 text-center text-sm text-gray-500">
        {{ $job->applications_count }} applicants
    </div>

    <div class="w-24 text-center">
        @if ($job->status === 'open')
            <span class="inline-block px-2 py-0.5 text-xs uppercase rounded-full bg-green-100 text-green-700">
                open
            </span>
        @else
            <span class="inline-block px-2 py-0.5 text-xs uppercase rounded-full bg-gray-200 text-gray-600">
                closed
            </span>
        @endif
    </div>

    <div class="w-56 text-right space-x-2 flex items-center justify-end">
        <a href="{{ route('employer.applications.index', $job->id) }}"
           class="text-sm text-blue-600 hover:underline">
            Applicants
        </a>
        <a href="{{ route('employer.jobs.edit', $job->id) }}"
           class="text-sm text-indigo-600 hover:underline">
            Edit
        </a>
        <form action="{{ route('employer.jobs.destroy', $job->id) }}" method="POST"
              onsubmit="return confirm('Are you sure you want to delete this job?');" class="inline">
            @csrf
            @method('DELETE')
            <button type="submit" class="text-sm text-red-600 hover:underline">
                Delete
            </button>
        </form>
    </div>

</div>