@extends('layouts.app')

@section('content')
<div class="max-w-4xl mx-auto">
    <div class="flex items-center justify-between mb-5">
        <h2 class="text-sm font-semibold text-white">Song Library</h2>
        <span class="text-[11px] text-white/30 font-mono">{{ $songs->total() }} songs</span>
    </div>

    <form method="GET" action="{{ route('songs.index') }}" class="mb-4">
        <div class="relative">
            <svg class="absolute left-3 top-1/2 -translate-y-1/2 w-3.5 h-3.5 text-white/20" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
            <input type="text" name="search" value="{{ $search ?? '' }}" placeholder="Search songs or artists..."
                   class="w-full bg-white/5 border border-white/10 rounded-lg pl-8 pr-3 py-2 text-xs text-white placeholder-white/20 focus:outline-none focus:ring-1 focus:ring-cyan-500/50 focus:border-transparent transition-all">
        </div>
    </form>

    <div class="bg-white/[0.02] border border-white/10 rounded-xl overflow-hidden">
        <table class="w-full">
            <thead>
                <tr class="border-b border-white/5">
                    <th class="text-left px-4 py-2.5 text-[10px] font-semibold text-white/20 uppercase tracking-widest w-16">#</th>
                    <th class="text-left px-4 py-2.5 text-[10px] font-semibold text-white/20 uppercase tracking-widest">Title</th>
                    <th class="text-left px-4 py-2.5 text-[10px] font-semibold text-white/20 uppercase tracking-widest max-lg:hidden">Artist</th>
                    <th class="text-right px-4 py-2.5 text-[10px] font-semibold text-white/20 uppercase tracking-widest w-28">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-white/5">
                @forelse ($songs as $song)
                    <tr class="hover:bg-white/[0.02] transition-colors group">
                        <td class="px-4 py-3 text-xs font-mono text-white/30">{{ sprintf('%04d', $song->song_number) }}</td>
                        <td class="px-4 py-3 text-sm font-medium text-white/80">{{ $song->title }}</td>
                        <td class="px-4 py-3 text-xs text-white/50 max-lg:hidden">{{ $song->artist }}</td>
                        <td class="px-4 py-3 text-right">
                            <div class="flex items-center justify-end gap-1.5">
                                <form action="{{ route('queue.add') }}" method="POST" class="inline">
                                    @csrf
                                    <input type="hidden" name="song_number" value="{{ $song->song_number }}">
                                    <button type="submit"
                                            class="px-2.5 py-1 text-[10px] font-medium bg-white/5 hover:bg-cyan-500/20 hover:text-cyan-400 border border-white/10 hover:border-cyan-500/30 rounded-md transition-all duration-150">
                                        Queue
                                    </button>
                                </form>
                                <form action="{{ route('songs.destroy', $song) }}" method="POST" class="inline" onsubmit="return confirm('Delete &quot;{{ $song->title }}&quot;?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit"
                                            class="p-1.5 rounded-md text-white/20 hover:text-red-400 hover:bg-red-500/10 transition-all duration-150">
                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="px-4 py-10 text-center text-xs text-white/30">No songs yet.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if ($songs->hasPages())
        <div class="mt-4">
            {{ $songs->links() }}
        </div>
    @endif
</div>
@endsection
