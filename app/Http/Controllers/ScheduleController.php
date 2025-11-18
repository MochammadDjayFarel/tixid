<?php

namespace App\Http\Controllers;

use App\Models\Cinema;
use App\Models\Movie;
use App\Models\Schedule;
use Illuminate\Http\Request;
use Yajra\DataTables\Contracts\DataTable;
use Yajra\DataTables\Facades\DataTables;

class ScheduleController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $cinemas = Cinema::all();
        $movie = Movie::all();

        $schedules = Schedule::with(['cinema', 'movie'])->get();
        return view('staff.schedule.index', compact('cinemas', 'movie', 'schedules'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'cinema_id' => "required",
            'movie_id' => "required",
            'price' => "required|numeric",
            'hours.*' => "required|date_format:H:i"
        ],[
            'cinema_id.required' => 'Bioskop harus diisi',
            'movie_id.required' => 'Film harus diisi',
            'price.required' => 'Harga harus diisi',
            'price.numeric' => 'Harga harus diisi degan angka',
            'hours.*.required' => 'Jam tanyang harus diisi lengkap atau min 1 angka',
            'hours.*.data_format' => 'Jam tanyang harus diisi degan jam:menit'
        ]);

        $hours = Schedule::where('cinema_id', $request->cinema_id)->where('movie_id', $request->movie_id)->value('hours');
        $hoursBefore = $hours ?? [];
        $mergeHours = array_merge($hoursBefore, $request->hours);
        $newHours = array_unique($mergeHours);

        $createData = Schedule::updateOrCreate([
            'cinema_id' => $request->cinema_id,
            'movie_id' => $request->movie_id,
        ], [
            'price' => $request->price,
            'hours' => $newHours,
        ]);

        if($createData){
            return redirect()->route('staff.schedules.index')->with('success', 'Berhasil terkirim');
        }else{
            return redirect()->back()->with('error', 'gagal silahkan coba lagi');
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(Schedule $schedule)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $schedule = Schedule::where('id', $id)->with(['cinema','movie'])->first();
        return view('staff.schedule.edit', compact('schedule'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $request->validate([
            'price' => 'required|numeric',
            'hors' => 'required|date_format:H:1'
        ],[
            'price.required' => 'Harga harus diisi',
            'price.numeric' => 'Harga harus diisi degan angka',
            'hors.required' => 'Jam Tayang harus diisi degan',
            'hors.date_format' => 'Jam  harus diisi degan jam:menit',
        ]);

        $updateData = Schedule::where('id', $id)->update([
            'price' => $request->price,
            'price' => array_unique($request->hours),
        ]);
        if ($updateData){
            return redirect()->route('staff.schedules.index')->with('success', 'Berhasil mengubah data');
        }else{
            return redirect()->back()->with('error', 'Gagal silahkan coba lagi');
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Schedule $schedule, $id)
    {
        $deletData = Schedule::where('id', $id)->delete();
        if($deletData){
            return redirect()->route('staff.schedules.index')->with('success', 'Berhasil menhapus data bioskop');
        }else{
            return redirect()->back()->with('error', 'Gagal silahkan coba lagi');
        }
    }

    public function trash()
    {
        $schedule = Schedule::onlyTrashed()->with(['cinema','movie'])->get();
        return view('staff.schedule.trash', compact('schedule'));
    }

    public function restore($id)
    {
        $schedule = Schedule::onlyTrashed()->find($id);

        $schedule ->restore();
        return redirect()->route('staff.schedules.index')->with('success', 'Berhasil mengembalikan data');
    }

    public function deletePermanent($id)
    {
        $schedule = Schedule::onlyTrashed()->find($id);

        $schedule->forceDelete();
        return redirect()->back()->with('success', 'Berhasil menghapus Data Selamanya');
    }

    public function dataForDatatables()
    {
        // Ambil data dengan relasi
        $schedule = Schedule::with(['cinema', 'movie'])->select('schedules.*');

        return DataTables::of($schedule)
            ->addIndexColumn()

            // Nama Bioskop
            ->addColumn('cinema_name', function ($data) {
                return $data->cinema ? $data->cinema->name : '-';
            })

            // Judul Film
            ->addColumn('movie_title', function ($data) {
                return $data->movie ? $data->movie->title : '-';
            })

            // Harga
            ->addColumn('price_formatted', function ($data) {
                return 'Rp' . number_format($data->price, 0, ',', '.');
            })

            // Jam Tayang (hours)
            ->addColumn('hours_list', function ($data) {
                if (!empty($data->hours)) {
                    $html = '<ul>';
                    foreach ($data->hours as $hour) {
                        $html .= '<li>' . e($hour) . '</li>';
                    }
                    $html .= '</ul>';
                    return $html;
                }
                return '-';
            })

            // Status aktif/nonaktif
            ->addColumn('activedBadge', function ($data) {
                if ($data->actived == 1) {
                    return '<span class="badge bg-success">Aktif</span>';
                } else {
                    return '<span class="badge bg-warning text-dark">Non Aktif</span>';
                }
            })

            // Tombol aksi (Edit, Hapus, Aktif/Non-aktif)
            ->addColumn('buttons', function ($data) {
                $btnEdit = '<a href="' . route('staff.schedules.edit', $data->id) . '" class="btn btn-primary btn-sm ms-1">Edit</a>';

                $btnDelete = '<form action="' . route('staff.schedules.delete', $data->id) . '" method="POST" class="d-inline ms-1" onsubmit="return confirm(\'Yakin ingin menghapus data ini?\')">' .
                    csrf_field() .
                    method_field('DELETE') .
                    '<button type="submit" class="btn btn-danger btn-sm">Hapus</button>' .
                    '</form>';

                return '<div class="d-flex justify-content-center">' . $btnEdit . $btnDelete . '</div>';
            })

            // Izinkan HTML pada kolom tertentu
            ->rawColumns(['hours_list', 'activedBadge', 'buttons'])
            ->make(true);
    }
}
