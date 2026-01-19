<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Brand;
use App\Models\Car;
use App\Models\Payment;
use App\Models\User;
use App\Models\Maintenance;
use Illuminate\Http\Request;

// --- IMPORT PENTING AGAR TIDAK ERROR ---
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use Maatwebsite\Excel\Facades\Excel; // <--- WAJIB ADA
use App\Imports\CarsImport;          // <--- WAJIB ADA

class AdminController extends Controller
{
    // ==========================================
    // DASHBOARD
    // ==========================================
    public function dashboard()
    {
        // Stats
        $totalCars = Car::count();
        $totalUsers = User::where('role', 'customer')->count();
        $totalBookings = Booking::count();
        $totalRevenue = Booking::whereIn('status', ['paid', 'approved', 'completed'])->sum('total_price');

        // Recent Transactions (Latest 5 Paid/Approved Bookings)
        $recentTransactions = Booking::with(['user', 'car'])
            ->whereIn('status', ['paid', 'approved', 'completed'])
            ->latest()
            ->take(5)
            ->get();

        // Chart Data: Monthly Bookings (Last 6 Months)
        $monthlyBookings = Booking::selectRaw('MONTH(created_at) as month, COUNT(*) as count')
            ->where('created_at', '>=', now()->subMonths(6))
            ->groupBy('month')
            ->pluck('count', 'month');

        // Chart Data: Car Status Distribution
        $carStatus = Car::selectRaw('status, COUNT(*) as count')
            ->groupBy('status')
            ->pluck('count', 'status');

        return view('admin.dashboard', compact(
            'totalCars', 'totalUsers', 'totalBookings', 'totalRevenue',
            'monthlyBookings', 'carStatus', 'recentTransactions'
        ));
    }

    // ==========================================
    // REPORTS (LAPORAN)
    // ==========================================
    public function reports(Request $request)
    {
        $query = Booking::with(['user', 'car'])
            ->whereIn('status', ['paid', 'approved', 'completed']);

        // Date Range Filter
        if ($request->has('start_date') && $request->start_date) {
            $query->whereDate('created_at', '>=', $request->start_date);
        }
        if ($request->has('end_date') && $request->end_date) {
            $query->whereDate('created_at', '<=', $request->end_date);
        }

        $bookings = $query->latest()->get();
        $totalRevenue = $bookings->sum('total_price');

        return view('admin.reports.index', compact('bookings', 'totalRevenue'));
    }

    public function exportReport(Request $request)
    {
        $query = Booking::with(['user', 'car'])
            ->whereIn('status', ['paid', 'approved', 'completed']);

        if ($request->has('start_date') && $request->start_date) {
            $query->whereDate('created_at', '>=', $request->start_date);
        }
        if ($request->has('end_date') && $request->end_date) {
            $query->whereDate('created_at', '<=', $request->end_date);
        }

        $bookings = $query->latest()->get();

        $filename = "sales_report_" . date('Y-m-d_H-i-s') . ".csv";
        $handle = fopen('php://output', 'w');

        // Headers
        header('Content-Type: text/csv');
        header('Content-Disposition: attachment; filename="' . $filename . '"');
        
        // Add CSV Headers
        fputcsv($handle, ['Date', 'Booking ID', 'Customer', 'Car', 'Amount', 'Status']);

        foreach ($bookings as $booking) {
            fputcsv($handle, [
                $booking->created_at->format('Y-m-d H:i'),
                '#' . $booking->id,
                $booking->user->name,
                $booking->car->name,
                $booking->total_price,
                ucfirst($booking->status)
            ]);
        }

        fclose($handle);
        exit;
    }

    // ==========================================
    // CAR MANAGEMENT (MOBIL)
    // ==========================================
    public function cars(Request $request)
    {
        $query = Car::with('brand');

        // Search by Name or Brand
        if ($request->has('search') && $request->search != '') {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhereHas('brand', function($q2) use ($search) {
                      $q2->where('name', 'like', "%{$search}%");
                  });
            });
        }

        // Filter by Status
        if ($request->has('status') && $request->status != '' && $request->status != 'all') {
            $query->where('status', $request->status);
        }

        $cars = $query->latest()->paginate(10)->withQueryString();
        
        return view('admin.cars.index', compact('cars'));
    }

    public function createCar()
    {
        $brands = Brand::all();
        return view('admin.cars.create', compact('brands'));
    }

    public function storeCar(\App\Http\Requests\StoreCarRequest $request)
    {
        // Validasi sudah dihandle StoreCarRequest
        $data = $request->all();
        
        // Fix: Menggunakan Str::slug
        $data['slug'] = Str::slug($request->name) . '-' . Str::random(5);

        // Upload Image Aman
        if ($request->hasFile('image')) {
            $path = $request->file('image')->store('cars', 'public');
            $data['image'] = $path;
        }

        Car::create($data);

        return redirect()->route('admin.cars.index')->with('success', 'Car created successfully');
    }

    public function editCar(Car $car)
    {
        $brands = Brand::all();
        return view('admin.cars.edit', compact('car', 'brands'));
    }

    public function updateCar(\App\Http\Requests\UpdateCarRequest $request, Car $car)
    {
        $data = $request->all();

        // Cek jika ada upload gambar baru
        if ($request->hasFile('image')) {
            // Hapus gambar lama jika ada fisiknya
            if ($car->image && Storage::disk('public')->exists($car->image)) {
                Storage::disk('public')->delete($car->image);
            }
            
            // Upload gambar baru
            $path = $request->file('image')->store('cars', 'public');
            $data['image'] = $path;
        }

        $car->update($data);
        return redirect()->route('admin.cars.index')->with('success', 'Car updated successfully');
    }

    public function destroyCar(Car $car)
    {
        // Hapus gambar fisik sebelum hapus data
        if ($car->image && Storage::disk('public')->exists($car->image)) {
            Storage::disk('public')->delete($car->image);
        }

        $car->delete();
        return redirect()->route('admin.cars.index')->with('success', 'Car deleted successfully');
    }

    // ==========================================
    // BOOKING MANAGEMENT
    // ==========================================
    public function bookings(Request $request)
    {
        $query = Booking::with(['user', 'car']);

        // Search by User Name or Booking ID
        if ($request->has('search') && $request->search != '') {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('id', 'like', "%{$search}%")
                  ->orWhereHas('user', function($q2) use ($search) {
                      $q2->where('name', 'like', "%{$search}%")
                          ->orWhere('email', 'like', "%{$search}%");
                  });
            });
        }

        // Filter by Status
        if ($request->has('status') && $request->status != '' && $request->status != 'all') {
            $query->where('status', $request->status);
        }

        $bookings = $query->latest()->paginate(10)->withQueryString();

        return view('admin.bookings.index', compact('bookings'));
    }

    public function updateBookingStatus(Request $request, Booking $booking)
    {
        $request->validate([
            'status' => 'required|in:pending,paid,approved,completed,cancelled'
        ]);

        $booking->update(['status' => $request->status]);

        return redirect()->back()->with('success', "Booking #{$booking->id} status updated to " . ucfirst($request->status));
    }

    // ==========================================
    // BRAND MANAGEMENT
    // ==========================================
    public function brands()
    {
        $brands = Brand::withCount('cars')->latest()->paginate(10);
        return view('admin.brands.index', compact('brands'));
    }

    public function createBrand()
    {
        return view('admin.brands.create');
    }

    public function storeBrand(Request $request)
    {
        $request->validate([
            'name' => 'required|unique:brands,name',
            'logo' => 'nullable|image|max:2048',
        ]);

        $data = $request->all();
        $data['slug'] = Str::slug($request->name);

        if ($request->hasFile('logo')) {
            $path = $request->file('logo')->store('brands', 'public');
            $data['logo'] = $path;
        }

        Brand::create($data);

        return redirect()->route('admin.brands.index')->with('success', 'Brand created successfully');
    }

    public function editBrand(Brand $brand)
    {
        return view('admin.brands.edit', compact('brand'));
    }

    public function updateBrand(Request $request, Brand $brand)
    {
        $request->validate([
            'name' => 'required|unique:brands,name,' . $brand->id,
            'logo' => 'nullable|image|max:2048',
        ]);

        $data = $request->all();
        $data['slug'] = Str::slug($request->name);

        if ($request->hasFile('logo')) {
            // Hapus logo lama
            if ($brand->logo && Storage::disk('public')->exists($brand->logo)) {
                Storage::disk('public')->delete($brand->logo);
            }
            // Upload logo baru
            $path = $request->file('logo')->store('brands', 'public');
            $data['logo'] = $path;
        }

        $brand->update($data);

        return redirect()->route('admin.brands.index')->with('success', 'Brand updated successfully');
    }

    public function destroyBrand(Brand $brand)
    {
        if ($brand->cars()->count() > 0) {
            return back()->with('error', 'Cannot delete brand with associated cars.');
        }

        // Hapus logo fisik
        if ($brand->logo && Storage::disk('public')->exists($brand->logo)) {
            Storage::disk('public')->delete($brand->logo);
        }
        
        $brand->delete();

        return redirect()->route('admin.brands.index')->with('success', 'Brand deleted successfully');
    }

    // ==========================================
    // USER MANAGEMENT
    // ==========================================
    public function users()
    {
        $users = User::latest()->paginate(10);
        return view('admin.users.index', compact('users'));
    }

    public function createUser()
    {
        return view('admin.users.create');
    }

    public function storeUser(\App\Http\Requests\StoreUserRequest $request)
    {
        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password), // Fix: Hash::make
            'role' => $request->role,
            'phone' => $request->phone,
            'address' => $request->address,
        ]);

        return redirect()->route('admin.users.index')->with('success', 'User created successfully');
    }

    public function editUser(User $user)
    {
        return view('admin.users.edit', compact('user'));
    }

    public function updateUser(\App\Http\Requests\UpdateUserRequest $request, User $user)
    {
        $data = [
            'name' => $request->name,
            'email' => $request->email,
            'role' => $request->role,
            'phone' => $request->phone,
            'address' => $request->address,
        ];

        if ($request->filled('password')) {
            $data['password'] = Hash::make($request->password); // Fix: Hash::make
        }

        $user->update($data);

        return redirect()->route('admin.users.index')->with('success', 'User updated successfully');
    }

    public function destroyUser(User $user)
    {
        // Fix: Auth::id()
        if ($user->id === Auth::id()) {
            return back()->with('error', 'You cannot delete yourself.');
        }
        
        $user->delete();
        return redirect()->route('admin.users.index')->with('success', 'User deleted successfully');
    }

    // ==========================================
    // MAINTENANCE MANAGEMENT
    // ==========================================
    public function maintenances()
    {
        $maintenances = Maintenance::with('car')->latest()->paginate(10);
        return view('admin.maintenances.index', compact('maintenances'));
    }

    public function createMaintenance()
    {
        $cars = Car::all();
        return view('admin.maintenances.create', compact('cars'));
    }

    public function storeMaintenance(Request $request)
    {
        $request->validate([
            'car_id' => 'required|exists:cars,id',
            'date' => 'required|date',
            'type' => 'required|string', 
            'description' => 'required|string',
            'cost' => 'required|numeric|min:0',
            'status' => 'required|in:pending,completed,in_progress',
        ]);

        Maintenance::create($request->all());

        return redirect()->route('admin.maintenances.index')->with('success', 'Maintenance record added successfully');
    }

    public function editMaintenance(Maintenance $maintenance)
    {
        $cars = Car::all();
        return view('admin.maintenances.edit', compact('maintenance', 'cars'));
    }

    public function updateMaintenance(Request $request, Maintenance $maintenance)
    {
        $request->validate([
            'car_id' => 'required|exists:cars,id',
            'date' => 'required|date',
            'type' => 'required|string',
            'description' => 'required|string',
            'cost' => 'required|numeric|min:0',
            'status' => 'required|in:pending,completed,in_progress',
        ]);

        $maintenance->update($request->all());

        return redirect()->route('admin.maintenances.index')->with('success', 'Maintenance record updated successfully');
    }

    public function destroyMaintenance(Maintenance $maintenance)
    {
        $maintenance->delete();
        return redirect()->route('admin.maintenances.index')->with('success', 'Maintenance record deleted successfully');
    }

    public function importCars(Request $request) 
    {
        
        $request->validate([
            'file' => 'required|mimes:xlsx,xls,csv'
        ]);

       
        try {
            Excel::import(new CarsImport, $request->file('file'));
            return redirect()->back()->with('success', 'Data mobil berhasil di-import!');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Gagal import: ' . $e->getMessage());
        }
    }

} 