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
        $matakuliahs = Matakuliah::with('jurusan')->when($search, function ($query, $search) {
            $query->where('nama_matakuliah', 'like', "%{$search}%")
                ->orWhereHas('jurusan', function ($q) use ($search) {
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

    // PRINT PDF
    public function print()
    {
        $matakuliahs = Matakuliah::with('jurusan')->get();
        return view('matakuliah.print', compact('matakuliahs'));
    }

    // PRINT EXCEL
    public function exportExcel()
    {
        $fileName = 'matakuliahs.csv';

        $headers = [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => 'attachment; filename="' . $fileName . '"',
        ];

        $callback = function () {
            $file = fopen('php://output', 'w');

            // Tambahkan BOM agar karakter UTF-8 bisa terbaca baik di Excel
            fprintf($file, chr(0xEF) . chr(0xBB) . chr(0xBF));

            // Beritahu Excel bahwa pemisah kolom adalah titik koma (;)
            fwrite($file, "sep=;\n");

            // Header kolom
            fputcsv($file, [
                'ID',
                'Nama Matakuliah',
                'SKS',
                'Jurusan'
            ], ';');

            $matakuliahs = Matakuliah::with('jurusan')->get();

            foreach ($matakuliahs as $item) {
                fputcsv($file, [
                    $item->id_matakuliah,
                    $item->nama_matakuliah,
                    $item->sks,
                    $item->jurusan->nama_jurusan ?? '-',
                ], ';');
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }
}
