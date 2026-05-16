<div class="bg-white rounded-lg shadow overflow-hidden">
    <table class="min-w-full divide-y divide-slate-200">
        <thead class="bg-slate-50">
            <tr>
                <th class="px-4 py-2 text-left text-xs font-medium text-slate-600 uppercase">Label</th>
                @if($section === 'social')
                    <th class="px-4 py-2 text-left text-xs font-medium text-slate-600 uppercase">Platform</th>
                @endif
                <th class="px-4 py-2 text-left text-xs font-medium text-slate-600 uppercase">URL</th>
                @if($section === 'support')
                    <th class="px-4 py-2 text-left text-xs font-medium text-slate-600 uppercase">Highlight</th>
                @endif
                <th class="px-4 py-2 text-left text-xs font-medium text-slate-600 uppercase">Status</th>
                <th class="px-4 py-2 text-right text-xs font-medium text-slate-600 uppercase">Actions</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-slate-200">
            @forelse($links as $link)
                <tr class="hover:bg-slate-50">
                    <td class="px-4 py-2">{{ $link->label }}</td>
                    @if($section === 'social')
                        <td class="px-4 py-2 text-sm">{{ \App\Models\FooterLink::platformLabels()[$link->platform] ?? $link->platform }}</td>
                    @endif
                    <td class="px-4 py-2 text-sm text-slate-500 truncate max-w-xs">{{ $link->url ?? '-' }}</td>
                    @if($section === 'support')
                        <td class="px-4 py-2 text-sm">{{ $link->is_highlight ? 'Yes' : 'No' }}</td>
                    @endif
                    <td class="px-4 py-2">
                        <form action="{{ route('admin.footer.links.toggle', $link) }}" method="POST" class="inline">
                            @csrf
                            <button type="submit" class="px-2 py-0.5 rounded text-xs {{ $link->status === 'active' ? 'bg-green-100 text-green-800' : 'bg-slate-200 text-slate-600' }}">{{ $link->status }}</button>
                        </form>
                    </td>
                    <td class="px-4 py-2 text-right">
                        <a href="{{ route('admin.footer.links.edit', $link) }}" class="text-blue-600 hover:underline">Edit</a>
                        <form action="{{ route('admin.footer.links.destroy', $link) }}" method="POST" class="inline-block ml-2" onsubmit="return confirm('Delete this link?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="text-red-600 hover:underline">Delete</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="{{ $section === 'explore' ? 4 : 5 }}" class="px-4 py-6 text-center text-slate-500">No links yet.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
