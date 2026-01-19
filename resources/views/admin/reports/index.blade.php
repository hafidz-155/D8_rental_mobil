@extends('layouts.admin')

@section('content')
<div class="flex flex-col md:flex-row justify-between items-start md:items-center mb-8 gap-4">
    <div>
        <h1 class="text-3xl font-extrabold text-slate-900 tracking-tight">Sales Reports</h1>
        <p class="text-slate-500 font-medium mt-1">Analyze your financial performance and transaction history.</p>
    </div>
    
    <div class="flex flex-wrap gap-3">
        <button onclick="window.print()" class="px-4 py-2.5 bg-white border border-slate-200 hover:bg-slate-50 text-slate-700 font-medium rounded-xl shadow-sm transition-all flex items-center">
            <i class="fas fa-print mr-2 text-slate-400"></i> Print Report
        </button>
        
        <a href="{{ route('admin.reports.export', request()->all()) }}" class="px-4 py-2.5 bg-emerald-600 hover:bg-emerald-700 text-white font-medium rounded-xl shadow-lg shadow-emerald-500/30 transition-all transform hover:-translate-y-0.5 flex items-center">
            <i class="fas fa-file-csv mr-2"></i> Export CSV
        </a>
    </div>
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-8">
    <div class="lg:col-span-2 bg-white p-6 rounded-2xl shadow-[0_2px_15px_-3px_rgba(0,0,0,0.07),0_10px_20px_-2px_rgba(0,0,0,0.04)] border border-slate-100">
        <h3 class="text-sm font-bold text-slate-800 uppercase tracking-wider mb-4">Filter Period</h3>
        <form action="{{ route('admin.reports.index') }}" method="GET" class="flex flex-col sm:flex-row items-end gap-4">
            <div class="w-full sm:w-1/2">
                <label class="block text-xs font-semibold text-slate-500 mb-1.5">Start Date</label>
                <div class="relative">
                    <input type="date" name="start_date" value="{{ request('start_date') }}" class="w-full pl-10 pr-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500 text-sm font-medium text-slate-700">
                    <i class="fas fa-calendar absolute left-3 top-3 text-slate-400"></i>
                </div>
            </div>
            <div class="w-full sm:w-1/2">
                <label class="block text-xs font-semibold text-slate-500 mb-1.5">End Date</label>
                <div class="relative">
                    <input type="date" name="end_date" value="{{ request('end_date') }}" class="w-full pl-10 pr-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500 text-sm font-medium text-slate-700">
                    <i class="fas fa-calendar absolute left-3 top-3 text-slate-400"></i>
                </div>
            </div>
            <div class="flex gap-2 w-full sm:w-auto">
                <button type="submit" class="w-full sm:w-auto px-6 py-2.5 bg-slate-800 hover:bg-slate-900 text-white rounded-xl font-medium transition-all shadow-lg shadow-slate-800/20">
                    Filter
                </button>
                @if(request('start_date') || request('end_date'))
                    <a href="{{ route('admin.reports.index') }}" class="px-4 py-2.5 border border-slate-200 hover:bg-slate-50 text-slate-600 rounded-xl transition-colors" title="Clear Filters">
                        <i class="fas fa-redo-alt"></i>
                    </a>
                @endif
            </div>
        </form>
    </div>

    <div class="bg-gradient-to-br from-emerald-500 to-teal-600 rounded-2xl p-6 text-white shadow-xl shadow-emerald-500/20 relative overflow-hidden flex flex-col justify-between">
        <div class="absolute top-0 right-0 p-4 opacity-10">
            <i class="fas fa-coins text-8xl"></i>
        </div>
        
        <div class="relative z-10">
            <p class="text-emerald-50 font-medium text-sm mb-1">Total Revenue (Selected Period)</p>
            <h3 class="text-3xl font-bold">Rp {{ number_format($totalRevenue, 0, ',', '.') }}</h3>
        </div>

        <div class="relative z-10 mt-4 pt-4 border-t border-white/20 flex items-center justify-between">
            <span class="text-emerald-50 text-sm">Transactions Count</span>
            <span class="bg-white/20 px-3 py-1 rounded-lg text-sm font-bold backdrop-blur-sm">{{ $bookings->count() }} Orders</span>
        </div>
    </div>
</div>

<div class="bg-white rounded-2xl shadow-[0_2px_15px_-3px_rgba(0,0,0,0.07),0_10px_20px_-2px_rgba(0,0,0,0.04)] border border-slate-100 overflow-hidden print-table">
    <div class="overflow-x-auto">
        <table class="w-full whitespace-nowrap text-left border-collapse">
            <thead>
                <tr class="bg-slate-50/50 border-b border-slate-100 text-xs uppercase tracking-wider text-slate-500 font-bold">
                    <th class="px-6 py-5">Date</th>
                    <th class="px-6 py-5">Booking Ref</th>
                    <th class="px-6 py-5">Customer</th>
                    <th class="px-6 py-5">Vehicle</th>
                    <th class="px-6 py-5">Amount</th>
                    <th class="px-6 py-5">Status</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse($bookings as $booking)
                <tr class="hover:bg-slate-50/80 transition-colors duration-200">
                    <td class="px-6 py-4">
                        <span class="text-slate-600 font-medium text-sm">
                            {{ $booking->created_at->format('d M Y') }}
                        </span>
                        <div class="text-xs text-slate-400 mt-0.5">
                            {{ $booking->created_at->format('H:i') }}
                        </div>
                    </td>

                    <td class="px-6 py-4">
                        <span class="font-mono text-xs font-bold text-slate-500 bg-slate-100 px-2 py-1 rounded border border-slate-200">
                            #{{ $booking->id }}
                        </span>
                    </td>

                    <td class="px-6 py-4">
                        <div class="flex items-center">
                            <div class="h-8 w-8 rounded-full bg-slate-100 text-slate-500 flex items-center justify-center text-xs font-bold border border-slate-200">
                                {{ substr($booking->user->name, 0, 1) }}
                            </div>
                            <div class="ml-3">
                                <div class="text-sm font-bold text-slate-800">{{ $booking->user->name }}</div>
                                <div class="text-xs text-slate-500">{{ $booking->user->email }}</div>
                            </div>
                        </div>
                    </td>

                    <td class="px-6 py-4 text-sm text-slate-600">
                        {{ $booking->car->name }}
                    </td>

                    <td class="px-6 py-4">
                        <div class="text-sm font-bold text-slate-800">
                            Rp {{ number_format($booking->total_price, 0, ',', '.') }}
                        </div>
                    </td>

                    <td class="px-6 py-4">
                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold border
                            {{ $booking->status === 'paid' || $booking->status === 'completed' ? 'bg-emerald-50 text-emerald-600 border-emerald-100' : 
                            ($booking->status === 'pending' ? 'bg-amber-50 text-amber-600 border-amber-100' : 
                            'bg-slate-100 text-slate-600 border-slate-200') }}">
                            {{ ucfirst($booking->status) }}
                        </span>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="px-6 py-12 text-center text-slate-500">
                        No transactions found for the selected period.
                    </td>
                </tr>
                @endforelse
            </tbody>
            <tfoot class="bg-slate-50 border-t border-slate-200 font-bold text-slate-700">
                <tr>
                    <td colspan="4" class="px-6 py-4 text-right">TOTAL</td>
                    <td class="px-6 py-4 text-emerald-600">Rp {{ number_format($totalRevenue, 0, ',', '.') }}</td>
                    <td></td>
                </tr>
            </tfoot>
        </table>
    </div>
</div>

<style>
    @media print {
        /* Sembunyikan elemen navigasi dan tombol saat print */
        nav, aside, header, form, button, a[href*='export'], .no-print { 
            display: none !important; 
        }
        
        /* Reset layout */
        body, main, .content { 
            background: white !important; 
            margin: 0 !important; 
            padding: 0 !important; 
            width: 100% !important;
        }

        /* Styling tabel saat print */
        .print-table {
            box-shadow: none !important;
            border: 1px solid #ccc !important;
        }
        
        table {
            width: 100% !important;
            border-collapse: collapse !important;
        }
        
        th, td {
            border: 1px solid #ddd !important;
            padding: 8px !important;
            font-size: 12px !important;
            color: #000 !important;
        }

        /* Judul Laporan */
        .print-header {
            display: block !important;
            text-align: center;
            margin-bottom: 20px;
        }
    }
</style>
@endsection