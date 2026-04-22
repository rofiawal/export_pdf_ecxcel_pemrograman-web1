<?php
namespace App\Http\Controllers;
use App\Models\Matakuliah;
use App\Models\Jurusan;
use Illuminate\Http\Request;

class MatakuliahController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->get('search');
        $matakuliahs = Matakuliah::with('jurusan')->when($search, function($query, $search) {
            $query->where('nama_matakuliah', 'like', "%{$search}%")
                  ->orWhereHas('jurusan', function($q) use ($search) {
                      $q->where('nama_jurusan', 'like', "%{$search}%");
                  });
        })->paginate(5)->withQueryString();
        
        return view('matakuliah.index', compact('matakuliahs', 'search'));
    }

    public function create()
    {
        $jurusans = Jurusan::all();
        return view('matakuliah.create', compact('jurusans'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_matakuliah' => 'required|string|max:255',
            'sks' => 'required|integer|min:1',
            'id_jurusan' => 'required|exists:jurusans,id_jurusan',
        ]);
        Matakuliah::create($request->all());
        return redirect()->route('matakuliah.index')->with('success', 'Data Matakuliah berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $matakuliah = Matakuliah::findOrFail($id);
        $jurusans = Jurusan::all();
        return view('matakuliah.edit', compact('matakuliah', 'jurusans'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'nama_matakuliah' => 'required|string|max:255',
            'sks' => 'required|integer|min:1',
            'id_jurusan' => 'required|exists:jurusans,id_jurusan',
        ]);
        $matakuliah = Matakuliah::findOrFail($id);
        $matakuliah->update($request->all());
        return redirect()->route('matakuliah.index')->with('success', 'Data Matakuliah berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $matakuliah = Matakuliah::findOrFail($id);
        $matakuliah->delete();
        return redirect()->route('matakuliah.index')->with('success', 'Data Matakuliah berhasil dihapus.');
    }
}
