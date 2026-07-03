<?php

namespace App\Http\Controllers\EO;

use App\Http\Controllers\Controller;
use App\Models\Event;
use App\Models\PesertaEvent;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class CsvUploadController extends Controller
{
    public function showForm(Event $event)
    {
        return view('eo.csv-upload', compact('event'));
    }

    public function upload(Request $request, Event $event)
    {
        $request->validate([
            'csv_file' => 'required|file|mimes:csv,txt|max:5120',
        ]);

        $file = $request->file('csv_file');
        $handle = fopen($file->getPathname(), 'r');

        $header = fgetcsv($handle);
        $header = array_map('trim', $header);

        $expectedHeaders = ['id_pendaftaran', 'nama_peserta', 'gender', 'usia', 'kategori', 'ukuran_jersey', 'waktu_daftar'];
        $missing = array_diff($expectedHeaders, $header);

        if (!empty($missing)) {
            fclose($handle);
            return back()->withErrors(['csv_file' => 'Kolom tidak sesuai: ' . implode(', ', $missing)]);
        }

        DB::beginTransaction();
        try {
            $count = 0;
            while (($row = fgetcsv($handle)) !== false) {
                if (count($row) < count($header)) continue;

                $data = array_combine($header, $row);

                PesertaEvent::updateOrCreate(
                    ['id_event' => $event->id, 'id_pendaftaran' => trim($data['id_pendaftaran'])],
                    [
                        'nama_peserta' => trim($data['nama_peserta']),
                        'gender' => trim($data['gender']),
                        'usia' => (int) trim($data['usia']),
                        'kategori' => trim($data['kategori']),
                        'ukuran_jersey' => trim($data['ukuran_jersey']),
                        'waktu_daftar' => trim($data['waktu_daftar']),
                    ]
                );
                $count++;
            }

            DB::commit();
            fclose($handle);

            return back()->with('success', "Berhasil mengimpor {$count} data peserta.");
        } catch (\Exception $e) {
            DB::rollBack();
            fclose($handle);
            return back()->withErrors(['csv_file' => 'Gagal mengimpor: ' . $e->getMessage()]);
        }
    }
}
