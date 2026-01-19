@extends('layouts.admin')

@section('content')
<div class="flex flex-col md:flex-row justify-between items-start md:items-center mb-8 gap-4">
    <div>
        <h1 class="text-3xl font-extrabold text-slate-900 tracking-tight">Fleet Management</h1>
        <p class="text-slate-500 font-medium mt-1">Manage your vehicle inventory and pricing.</p>
    </div>
    
    <div class="w-full md:w-auto flex flex-col sm:flex-row gap-3">
        <form action="{{ route('admin.cars.index') }}" method="GET" class="flex flex-col sm:flex-row gap-3 w-full">
            <div class="relative group">
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Search car..." 
                    class="pl-10 pr-4 py-2.5 w-full sm:w-64 bg-white border border-slate-200 rounded-xl text-sm font-medium text-slate-700 shadow-sm focus:outline-none focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500 transition-all group-hover:border-slate-300">
                <i class="fas fa-search absolute left-3 top-3 text-slate-400 group-hover:text-indigo-500 transition-colors"></i>
            </div>
            
            <select name="status" onchange="this.form.submit()" class="py-2.5 pl-3 pr-8 bg-white border border-slate-200 rounded-xl text-sm font-medium text-slate-600 shadow-sm focus:outline-none focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500 cursor-pointer hover:border-slate-300 transition-all">
                <option value="all">All Status</option>
                <option value="available" {{ request('status') == 'available' ? 'selected' : '' }}>Available</option>
                <option value="rented" {{ request('status') == 'rented' ? 'selected' : '' }}>Rented</option>
                <option value="maintenance" {{ request('status') == 'maintenance' ? 'selected' : '' }}>Maintenance</option>
            </select>
            
            <button type="submit" class="hidden sm:block px-4 py-2.5 bg-slate-800 hover:bg-slate-900 text-white rounded-xl shadow-lg shadow-slate-800/20 transition-all transform active:scale-95">
                <i class="fas fa-filter text-sm"></i>
            </button>
        </form>

        <a href="{{ route('admin.cars.create') }}" class="px-5 py-2.5 bg-gradient-to-r from-indigo-600 to-blue-600 hover:from-indigo-700 hover:to-blue-700 text-white font-semibold rounded-xl shadow-lg shadow-blue-500/30 transition-all transform hover:-translate-y-0.5 active:scale-95 flex items-center justify-center whitespace-nowrap">
            <i class="fas fa-plus mr-2 text-sm"></i> Add Vehicle
        </a>
    </div>
</div>

<div class="bg-white rounded-2xl shadow-[0_2px_15px_-3px_rgba(0,0,0,0.07),0_10px_20px_-2px_rgba(0,0,0,0.04)] border border-slate-100 overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full whitespace-nowrap text-left border-collapse">
            <thead>
                <tr class="bg-slate-50/50 border-b border-slate-100 text-xs uppercase tracking-wider text-slate-500 font-bold">
                    <th class="px-6 py-5">Vehicle Info</th>
                    <th class="px-6 py-5">Brand</th>
                    <th class="px-6 py-5">Price / Day</th>
                    <th class="px-6 py-5">Status</th>
                    <th class="px-6 py-5 text-center">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse($cars as $car)
                <tr class="hover:bg-slate-50/80 transition-colors duration-200 group">
                    <td class="px-6 py-4">
                        <div class="flex items-center">
                            <div class="h-14 w-20 bg-slate-100 rounded-lg overflow-hidden flex-shrink-0 border border-slate-200 shadow-sm relative group-hover:shadow-md transition-all">
                                @if($car->image)
                                    <img class="h-full w-full object-cover transform group-hover:scale-110 transition-transform duration-500" src="{{ asset('storage/' . $car->image) }}" alt="{{ $car->name }}">
                                @else
                                    <div class="h-full w-full flex items-center justify-center text-slate-300 bg-slate-50">
                                        <i class="fas fa-car text-xl"></i>
                                    </div>
                                @endif
                            </div>
                            <div class="ml-4">
                                <div class="text-sm font-bold text-slate-800">{{ $car->name }}</div>
                                <div class="text-xs font-medium text-slate-500 mt-0.5 bg-slate-100 inline-block px-1.5 py-0.5 rounded border border-slate-200">
                                    {{ $car->license_plate }} • {{ $car->year }}
                                </div>
                            </div>
                        </div>
                    </td>
                    <td class="px-6 py-4">
                        <span class="text-sm font-medium text-slate-600 bg-slate-50 px-3 py-1 rounded-full border border-slate-100">
                            {{ $car->brand->name ?? 'Unknown' }}
                        </span>
                    </td>
                    <td class="px-6 py-4">
                        <div class="text-sm font-bold text-indigo-600">
                            Rp {{ number_format($car->price_per_day, 0, ',', '.') }}
                        </div>
                    </td>
                    <td class="px-6 py-4">
                        <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold border
                            {{ $car->status === 'available' ? 'bg-emerald-50 text-emerald-600 border-emerald-100' : 
                            ($car->status === 'rented' ? 'bg-blue-50 text-blue-600 border-blue-100' : 'bg-amber-50 text-amber-600 border-amber-100') }}">
                            
                            <span class="w-1.5 h-1.5 rounded-full mr-2 
                                {{ $car->status === 'available' ? 'bg-emerald-500' : 
                                ($car->status === 'rented' ? 'bg-blue-500' : 'bg-amber-500') }}"></span>
                            {{ ucfirst($car->status) }}
                        </span>
                    </td>
                    <td class="px-6 py-4 text-center">
                        <div class="flex items-center justify-center space-x-2 opacity-0 group-hover:opacity-100 transition-opacity duration-200">
                            <a href="{{ route('admin.cars.edit', $car->id) }}" class="h-8 w-8 rounded-full bg-slate-100 text-slate-500 hover:bg-blue-50 hover:text-blue-600 flex items-center justify-center transition-all shadow-sm hover:shadow" title="Edit">
                                <i class="fas fa-pen text-xs"></i>
                            </a>
                            <form action="{{ route('admin.cars.destroy', $car->id) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this car?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="h-8 w-8 rounded-full bg-slate-100 text-slate-500 hover:bg-red-50 hover:text-red-600 flex items-center justify-center transition-all shadow-sm hover:shadow" title="Delete">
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
                    <td colspan="5" class="px-6 py-16 text-center">
                        <div class="flex flex-col items-center justify-center">
                            <div class="bg-slate-50 p-4 rounded-full mb-3">
                                <i class="fas fa-car fa-2x text-slate-300"></i>
                            </div>
                            <h3 class="text-slate-900 font-medium text-lg">No vehicles found</h3>
                            <p class="text-slate-500 text-sm mt-1 mb-4">Get started by adding a new car to your fleet.</p>
                            <a href="{{ route('admin.cars.create') }}" class="text-indigo-600 hover:text-indigo-700 font-medium text-sm flex items-center">
                                <i class="fas fa-plus mr-1"></i> Add New Vehicle
                            </a>
                        </div>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    
    @if($cars->hasPages())
    <div class="px-6 py-4 border-t border-slate-100 bg-slate-50/50">
        {{ $cars->links() }}
    </div>
    @endif
</div>
@endsection