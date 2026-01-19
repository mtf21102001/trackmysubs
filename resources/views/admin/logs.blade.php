@extends('layouts.app')

@section('title', 'System Logs - TrackMySubs')

@section('content')
    <div class="max-w-7xl mx-auto">
        <div class="flex items-center justify-between mb-6">
            <h1 class="text-3xl font-bold">Activity Log</h1>
            <span class="px-3 py-1 bg-dark-tertiary border border-gray-800 rounded text-xs text-gray-400">
                14-Day Retention
            </span>
        </div>

        <div class="bg-[#0f0f0f] rounded-xl border border-gray-800 shadow-xl overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-dark-secondary border-b border-gray-800 text-xs uppercase text-gray-400 tracking-wider">
                            <th class="px-6 py-4 font-semibold">User</th>
                            <th class="px-6 py-4 font-semibold">Action</th>
                            <th class="px-6 py-4 font-semibold">Subject</th>
                            <th class="px-6 py-4 font-semibold">Data Changes</th>
                            <th class="px-6 py-4 font-semibold">Time</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-800">
                        @forelse($logs as $log)
                        <tr class="hover:bg-white/5 transition group">
                            <td class="px-6 py-4 text-sm text-gray-300">
                                <span class="font-medium text-white">{{ $log->user->name ?? 'Unknown' }}</span>
                                <div class="text-xs text-gray-500">{{ $log->user->email ?? '' }}</div>
                            </td>
                            <td class="px-6 py-4">
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium 
                                    {{ $log->action === 'Created' ? 'bg-green-900/30 text-green-400' : '' }}
                                    {{ $log->action === 'Updated' ? 'bg-blue-900/30 text-blue-400' : '' }}
                                    {{ $log->action === 'Deleted' ? 'bg-red-900/30 text-red-400' : '' }}
                                    {{ $log->action === 'Login' ? 'bg-purple-900/30 text-purple-400' : '' }}">
                                    {{ $log->action }}
                                </span>
                            </td>
                            <td class="px-6 py-4 text-sm text-gray-300">
                                {{ $log->subject }}
                            </td>
                            <td class="px-6 py-4 text-xs font-mono text-gray-400 max-w-xs truncate group-hover:whitespace-normal group-hover:break-words">
                                {{ json_encode($log->payload) }}
                            </td>
                            <td class="px-6 py-4 text-sm text-gray-400 whitespace-nowrap">
                                {{ $log->created_at->diffForHumans() }}
                                <div class="text-xs text-gray-600">{{ $log->created_at->format('M d, H:i') }}</div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="5" class="px-6 py-12 text-center text-gray-500 italic">No activity recorded yet.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            
            @if($logs->hasPages())
                <div class="px-6 py-4 border-t border-gray-800">
                    {{ $logs->links() }}
                </div>
            @endif
        </div>
    </div>
@endsection