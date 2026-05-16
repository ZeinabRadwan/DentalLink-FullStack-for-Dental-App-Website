@extends('admin.layouts.app')

@section('content')
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-2xl font-bold text-slate-800">Brands</h1>
        <a href="{{ route('admin.brands.create') }}" class="px-4 py-2 bg-slate-800 text-white rounded hover:bg-slate-700">Add Brand</a>
    </div>

    <form method="GET" class="mb-4">
        <input type="text" name="search" value="{{ request('search') }}" placeholder="Search..." class="rounded border border-slate-300 px-3 py-2">
        <button type="submit" class="px-4 py-2 bg-slate-200 rounded hover:bg-slate-300">Search</button>
    </form>

    <div class="bg-white rounded-lg shadow overflow-hidden">
        <table class="min-w-full divide-y divide-slate-200">
            <thead class="bg-slate-50">
                <tr>
                    <th class="px-4 py-2 text-left text-xs font-medium text-slate-600 uppercase">Name</th>
                    <th class="px-4 py-2 text-left text-xs font-medium text-slate-600 uppercase">Slug</th>
                    <th class="px-4 py-2 text-left text-xs font-medium text-slate-600 uppercase">Products</th>
                    <th class="px-4 py-2 text-left text-xs font-medium text-slate-600 uppercase">Active</th>
                    <th class="px-4 py-2 text-right text-xs font-medium text-slate-600 uppercase">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-200">
                @forelse($brands as $brand)
                    <tr>
                        <td class="px-4 py-2">{{ $brand->name }}</td>
                        <td class="px-4 py-2 text-slate-500">{{ $brand->slug }}</td>
                        <td class="px-4 py-2">{{ $brand->products_count }}</td>
                        <td class="px-4 py-2">{{ $brand->is_active ? 'Yes' : 'No' }}</td>
                        <td class="px-4 py-2 text-right">
                            <a href="{{ route('admin.brands.edit', $brand) }}" class="text-blue-600 hover:underline">Edit</a>
                            <form action="{{ route('admin.brands.destroy', $brand) }}" method="POST" class="inline-block ml-2" onsubmit="return confirm('Delete this brand?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-red-600 hover:underline">Delete</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="px-4 py-6 text-center text-slate-500">No brands found.</td></tr>
                @endforelse
            </tbody>
        </table>
        <div class="px-4 py-2 border-t border-slate-200">{{ $brands->links() }}</div>
    </div>
@endsection
