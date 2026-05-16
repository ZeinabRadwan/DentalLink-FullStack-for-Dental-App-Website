@extends('admin.layouts.app')

@section('content')
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-2xl font-bold text-slate-800">Categories</h1>
        <a href="{{ route('admin.categories.create') }}" class="px-4 py-2 bg-slate-800 text-white rounded hover:bg-slate-700">Add Category</a>
    </div>

    @if (session('error'))
        <div class="mb-4 p-3 rounded bg-red-100 text-red-800">{{ session('error') }}</div>
    @endif

    <form method="GET" class="mb-4 flex gap-2 flex-wrap">
        <input type="text" name="search" value="{{ request('search') }}" placeholder="Search..." class="rounded border border-slate-300 px-3 py-2">
        <select name="parent" class="rounded border border-slate-300 px-3 py-2">
            <option value="">All</option>
            <option value="null" {{ request('parent') === 'null' ? 'selected' : '' }}>Root only</option>
            @foreach($tree as $cat)
                <option value="{{ $cat->id }}" {{ request('parent') == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
                @foreach($cat->children as $child)
                    <option value="{{ $child->id }}" {{ request('parent') == $child->id ? 'selected' : '' }}>— {{ $child->name }}</option>
                @endforeach
            @endforeach
        </select>
        <button type="submit" class="px-4 py-2 bg-slate-200 rounded hover:bg-slate-300">Filter</button>
    </form>

    <div class="bg-white rounded-lg shadow overflow-hidden">
        <table class="min-w-full divide-y divide-slate-200">
            <thead class="bg-slate-50">
                <tr>
                    <th class="px-4 py-2 text-left text-xs font-medium text-slate-600 uppercase">Name</th>
                    <th class="px-4 py-2 text-left text-xs font-medium text-slate-600 uppercase">Parent</th>
                    <th class="px-4 py-2 text-left text-xs font-medium text-slate-600 uppercase">Slug</th>
                    <th class="px-4 py-2 text-left text-xs font-medium text-slate-600 uppercase">Products</th>
                    <th class="px-4 py-2 text-left text-xs font-medium text-slate-600 uppercase">Active</th>
                    <th class="px-4 py-2 text-right text-xs font-medium text-slate-600 uppercase">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-200">
                @forelse($categories as $category)
                    <tr>
                        <td class="px-4 py-2">{{ $category->parent_id ? '— ' : '' }}{{ $category->name }}</td>
                        <td class="px-4 py-2">{{ $category->parent?->name ?? '—' }}</td>
                        <td class="px-4 py-2 text-slate-500">{{ $category->slug }}</td>
                        <td class="px-4 py-2">{{ $category->products_count }}</td>
                        <td class="px-4 py-2">{{ $category->is_active ? 'Yes' : 'No' }}</td>
                        <td class="px-4 py-2 text-right">
                            <a href="{{ route('admin.categories.edit', $category) }}" class="text-blue-600 hover:underline">Edit</a>
                            <form action="{{ route('admin.categories.destroy', $category) }}" method="POST" class="inline-block ml-2" onsubmit="return confirm('Delete this category?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-red-600 hover:underline">Delete</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="px-4 py-6 text-center text-slate-500">No categories found.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection
