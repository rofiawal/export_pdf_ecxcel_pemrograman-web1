<?php
namespace App\Http\Controllers;
use App\Models\Mahasiswa;
use App\Models\Jurusan;
use Illuminate\Http\Request;

class MahasiswaController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->get('search');
        
        $mahasiswas = Mahasiswa::with('jurusan')
            ->when($search, function($query, $search) {
                $query->where(function($q) use ($search) {
                    $q->where('nama', 'like', "%{$search}%")
                      ->orWhere('nim', 'like', "%{$search}%")
                      ->orWhereHas('jurusan', function($qj) use ($search) {
                          $qj->where('nama_jurusan', 'like', "%{$search}%");
                      });
                });
            })
            ->paginate(5)->withQueryString();
        
        return view('mahasiswa.index', compact('mahasiswas', 'search'));
    }

    public function create()
    {
        $jurusans = Jurusan::all();
        return view('mahasiswa.create', compact('jurusans'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nim' => 'required|string|unique:mahasiswas,nim|max:255',
            'nama' => 'required|string|max:255',
            'id_jurusan' => 'required|exists:jurusans,id_jurusan',
        ]);
        Mahasiswa::create($request->all());
        return redirect()->route('mahasiswa.index')->with('success', 'Data Mahasiswa berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $mahasiswa = Mahasiswa::findOrFail($id);
        $jurusans = Jurusan::all();
        return view('mahasiswa.edit', compact('mahasiswa', 'jurusans'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'nim' => 'required|string|max:255|unique:mahasiswas,nim,' . $id . ',id_mahasiswa',
            'nama' => 'required|string|max:255',
            'id_jurusan' => 'required|exists:jurusans,id_jurusan',
        ]);
        $mahasiswa = Mahasiswa::findOrFail($id);
        $mahasiswa->update($request->all());
        return redirect()->route('mahasiswa.index')->with('success', 'Data Mahasiswa berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $mahasiswa = Mahasiswa::findOrFail($id);
        $mahasiswa->delete();
        return redirect()->route('mahasiswa.index')->with('success', 'Data Mahasiswa berhasil dihapus.');
    }

    // PRINT CSV

    public function exportCsv()
    {
        $fileName = 'mahasiswas.csv';
        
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
            'NIM',
            'Nama',
            'Jurusan'
            ], ';');

            $mahasiswas = Mahasiswa::with('jurusan')->get();

            foreach ($mahasiswas as $item) {

                fputcsv($file, [
                    $item->id,
                    $item->nim,
                    $item->nama,
                    $item->jurusan->nama_jurusan ?? '-',
                ], ';'); //delimiter ';' untuk memisahkan kolom dengan titik koma
            }

            fclose($file);
    };
        return response()->stream($callback, 200, $headers);
    }

    // PRINT PDF

    public function print()
    {
        $mahasiswas = Mahasiswa::with('jurusan')->get();
       
        return view('mahasiswa.print', compact('mahasiswas'));
    }

    // PRINT EXCEL

    public function exportExcel()
    {
        $fileName = 'mahasiswas.csv';
        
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
                'NIM',
                'Nama',
                'Jurusan'
            ], ';');

            $mahasiswas = Mahasiswa::with('jurusan')->get();

            foreach ($mahasiswas as $item) {
                fputcsv($file, [
                    $item->id_mahasiswa,
                    '="' . $item->nim . '"', // Force text format to prevent scientific notation and leading zeros stripping
                    $item->nama,
                    $item->jurusan->nama_jurusan ?? '-',
                ], ';');
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }
}
