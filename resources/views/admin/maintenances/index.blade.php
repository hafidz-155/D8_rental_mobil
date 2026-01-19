@extends('layouts.admin')

@section('content')
<div class="flex flex-col md:flex-row justify-between items-start md:items-center mb-8 gap-4">
    <div>
        <h1 class="text-3xl font-extrabold text-slate-900 tracking-tight">Maintenance Logs</h1>
        <p class="text-slate-500 font-medium mt-1">Track service history and repair costs.</p>
    </div>
    
    <a href="{{ route('admin.maintenances.create') }}" class="px-5 py-2.5 bg-gradient-to-r from-indigo-600 to-blue-600 hover:from-indigo-700 hover:to-blue-700 text-white font-semibold rounded-xl shadow-lg shadow-blue-500/30 transition-all transform hover:-translate-y-0.5 active:scale-95 flex items-center justify-center whitespace-nowrap">
        <i class="fas fa-tools mr-2 text-sm"></i> Log Service
    </a>
</div>

<div class="bg-white rounded-2xl shadow-[0_2px_15px_-3px_rgba(0,0,0,0.07),0_10px_20px_-2px_rgba(0,0,0,0.04)] border border-slate-100 overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full whitespace-nowrap text-left border-collapse">
            <thead>
                <tr class="bg-slate-50/50 border-b border-slate-100 text-xs uppercase tracking-wider text-slate-500 font-bold">
                    <th class="px-6 py-5">Date</th>
                    <th class="px-6 py-5">Vehicle</th>
                    <th class="px-6 py-5">Service Details</th>
                    <th class="px-6 py-5">Cost</th>
                    <th class="px-6 py-5">Status</th>
                    <th class="px-6 py-5 text-center">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse($maintenances as $maintenance)
                <tr class="hover:bg-slate-50/80 transition-colors duration-200 group">
                    <td class="px-6 py-4">
                        <div class="flex items-center text-slate-600 font-medium">
                            <i class="far fa-calendar-alt mr-2 text-slate-400"></i>
                            {{ \Carbon\Carbon::parse($maintenance->date)->format('d M Y') }}
                        </div>
                    </td>

                    <td class="px-6 py-4">
                        <div>
                            <div class="text-sm font-bold text-slate-800">{{ $maintenance->car->name }}</div>
                            <div class="text-xs font-medium text-slate-500 mt-0.5 bg-slate-100 inline-block px-1.5 py-0.5 rounded border border-slate-200">
                                {{ $maintenance->car->license_plate }}
                            </div>
                        </div>
                    </td>

                    <td class="px-6 py-4">
                        <div class="text-sm font-bold text-slate-800">{{ $maintenance->type }}</div>
                        <div class="text-xs text-slate-500 mt-1 max-w-xs truncate" title="{{ $maintenance->description }}">
                            {{ $maintenance->description ?? 'No description provided' }}
                        </div>
                    </td>

                    <td class="px-6 py-4">
                        <div class="text-sm font-bold text-indigo-600 bg-indigo-50 inline-block px-2 py-1 rounded-lg border border-indigo-100">
                            Rp {{ number_format($maintenance->cost, 0, ',', '.') }}
                        </div>
                    </td>

                    <td class="px-6 py-4">
                        <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold border
                            {{ $maintenance->status === 'completed' ? 'bg-emerald-50 text-emerald-600 border-emerald-100' : 
                            ($maintenance->status === 'in_progress' ? 'bg-blue-50 text-blue-600 border-blue-100' : 
                            ($maintenance->status === 'cancelled' ? 'bg-red-50 text-red-600 border-red-100' : 'bg-slate-100 text-slate-600 border-slate-200')) }}">
                            
                            <span class="w-1.5 h-1.5 rounded-full mr-2 
                                {{ $maintenance->status === 'completed' ? 'bg-emerald-500' : 
                                ($maintenance->status === 'in_progress' ? 'bg-blue-500' : 
                                ($maintenance->status === 'cancelled' ? 'bg-red-500' : 'bg-slate-400')) }}"></span>
                            {{ ucwords(str_replace('_', ' ', $maintenance->status)) }}
                        </span>
                    </td>

                    <td class="px-6 py-4 text-center">
                        <div class="flex items-center justify-center space-x-2 opacity-0 group-hover:opacity-100 transition-opacity duration-200">
                            <a href="{{ route('admin.maintenances.edit', $maintenance->id) }}" class="h-8 w-8 rounded-full bg-slate-100 text-slate-500 hover:bg-blue-50 hover:text-blue-600 flex items-center justify-center transition-all shadow-sm hover:shadow" title="Edit Log">
                                <i class="fas fa-pen text-xs"></i>
                            </a>
                            <form action="{{ route('admin.maintenances.destroy', $maintenance->id) }}" method="POST" onsubmit="return confirm('Delete this maintenance record?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="h-8 w-8 rounded-full bg-slate-100 text-slate-500 hover:bg-red-50 hover:text-red-600 flex items-center justify-center transition-all shadow-sm hover:shadow" title="Delete Log">
                                    <i class="fas fa-trash text-xs"></i>
                                </button>
                            </form>
                        </div>
                         <div class="text-slate-300 group-hover:hidden">
                            <i class="fas fa-ellipsis-h"></i>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="px-6 py-16 text-center">
                        <div class="flex flex-col items-center justify-center">
                            <div class="bg-slate-50 p-4 rounded-full mb-3">
                                <i class="fas fa-clipboard-check fa-2x text-slate-300"></i>
                            </div>
                            <h3 class="text-slate-900 font-medium text-lg">No maintenance records</h3>
                            <p class="text-slate-500 text-sm mt-1 mb-4">Keep your fleet in top condition by logging services.</p>
                            <a href="{{ route('admin.maintenances.create') }}" class="text-indigo-600 hover:text-indigo-700 font-medium text-sm flex items-center">
                                <i class="fas fa-plus mr-1"></i> Log First Service
                            </a>
                        </div>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    
    <div class="px-6 py-4 border-t border-slate-100 bg-slate-50/50">
        {{ $maintenances->links() }}
    </div>
</div>
@endsection