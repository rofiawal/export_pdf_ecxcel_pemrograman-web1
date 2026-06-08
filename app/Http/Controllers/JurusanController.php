<?php
namespace App\Http\Controllers;
use App\Models\Jurusan;
use Illuminate\Http\Request;

class JurusanController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->get('search');
        $jurusans = Jurusan::when($search, function($query, $search) {
            $query->where('nama_jurusan', 'like', "%{$search}%");
        })->paginate(5)->withQueryString();
        
        return view('jurusan.index', compact('jurusans', 'search'));
    }

    public function create()
    {
        return view('jurusan.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_jurusan' => 'required|string|max:255',
            'akreditasi' => 'required|string|max:5',
        ]);
        Jurusan::create($request->all());
        return redirect()->route('jurusan.index')->with('success', 'Data Jurusan berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $jurusan = Jurusan::findOrFail($id);
        return view('jurusan.edit', compact('jurusan'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'nama_jurusan' => 'required|string|max:255',
            'akreditasi' => 'required|string|max:5',
        ]);
        $jurusan = Jurusan::findOrFail($id);
        $jurusan->update($request->all());
        return redirect()->route('jurusan.index')->with('success', 'Data Jurusan berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $jurusan = Jurusan::findOrFail($id);
        $jurusan->delete();
        return redirect()->route('jurusan.index')->with('success', 'Data Jurusan berhasil dihapus.');
    }

    // PRINT PDF
    public function print()
    {
        $jurusans = Jurusan::all();
        return view('jurusan.print', compact('jurusans'));
    }

    // PRINT EXCEL
    public function exportExcel()
    {
        $fileName = 'jurusans.csv';
        
        $headers = [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => 'attachment; filename="' . $fileName . '"',
        ];

        $callback = function() {
            $file = fopen('php://output', 'w');

            // Tambahkan BOM agar karakter UTF-8 bisa terbaca baik di Excel
            fprintf($file, chr(0xEF).chr(0xBB).chr(0xBF));

            // Beritahu Excel bahwa pemisah kolom adalah titik koma (;)
            fwrite($file, "sep=;\n");

            // Header kolom
            fputcsv($file, [
                'ID', 
                'Nama Jurusan',
                'Akreditasi'
            ], ';');

            $jurusans = Jurusan::all();

            foreach ($jurusans as $item) {
                fputcsv($file, [
                    $item->id_jurusan,
                    $item->nama_jurusan,
                    $item->akreditasi,
                ], ';');
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }
}
