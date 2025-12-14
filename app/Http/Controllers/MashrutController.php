<?php

namespace App\Http\Controllers;

use App\Models\Mashrut;
use Illuminate\Http\Request;

class MashrutController extends Controller
{
    
    // Admin dashboard: mashrutlarni ko‘rsatish
    public function index(Request $request)
    {
        $q = $request->input('q');

        $mashrutlar = Mashrut::when($q, function($query, $q) {
            $query->where('viloyat', 'like', "%{$q}%")
                  ->orWhere('tuman', 'like', "%{$q}%")
                  ->orWhere('manzil_nomi', 'like', "%{$q}%");
        })->get();

        // Rolga qarab view tanlash
        if (auth()->check() && auth()->user()->role === 'admin') {
            return view('admin.dashboard', compact('mashrutlar'));
        }

        return view('welcome', compact('mashrutlar'));
    }


    // Qo‘shish formasi
    public function create()
    {
        return view('admin.create');
    }

    // Qo‘shish
    public function store(Request $request)
    {
        $data = $request->validate([
            'viloyat' => 'required|string|max:255',
            'tuman' => 'required|string|max:255',
            'manzil_nomi' => 'required|string|max:255',
            'rasm' => 'nullable|string|max:255',
            'manzil_linki' => 'nullable|string|max:255',
        ]);

        Mashrut::create($data);

        return redirect()->route('admin.dashboard')->with('success','Mashrut qo‘shildi');
    }

    // O‘chirish
    public function destroy($id)
    {
        $mashrut = Mashrut::findOrFail($id);
        $mashrut->delete();
        return redirect()->route('admin.dashboard')->with('success','Mashrut o‘chirildi');
    }


}
