@props([
    'columns' => [], // ['Header' => 'field']
    'data' => null, // Laravel paginator or collection
    'searchPlaceholder' => 'Search...',
    'filters' => null,
])

<form method="GET" class="mb-4 flex flex-wrap gap-2 items-center">
    <input type="text" name="search" value="{{ request('search') }}" placeholder="{{ $searchPlaceholder }}" class="border rounded px-3 py-2 w-64" />
    <!-- Optional filter slot -->
    @if (isset($filters))
        {{ $filters }}
    @endif
    <button type="submit" class="bg-violet-600 text-white px-4 py-2 rounded">Search</button>
</form>

<div class="overflow-x-auto rounded shadow">
    <table class="min-w-full bg-white dark:bg-slate-900">
        <thead>
            <tr>
                @foreach ($columns as $header => $field)
                    <th class="px-4 py-2 border-b text-left">{{ $header }}</th>
                @endforeach
            </tr>
        </thead>
        <tbody>
            @forelse ($data as $row)
                <tr class="hover:bg-slate-100 dark:hover:bg-slate-800">
                    @foreach ($columns as $header => $field)
                        <td class="px-4 py-2 border-b">{{ data_get($row, $field) }}</td>
                    @endforeach
                </tr>
            @empty
                <tr>
                    <td colspan="{{ count($columns) }}" class="text-center py-4">No data found.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

@if ($data instanceof \Illuminate\Pagination\LengthAwarePaginator || $data instanceof \Illuminate\Pagination\Paginator)
    <div class="mt-4">
        @include('components.pagination', ['paginator' => $data])
    </div>
@endif
