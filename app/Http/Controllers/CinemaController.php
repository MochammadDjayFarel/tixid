<?php

namespace App\Http\Controllers;

use App\Exports\CinemaExport;
use Maatwebsite\Excel\Facades\Excel;
use App\Models\Cinema;
use App\Models\Movie;
use App\Models\Schedule;
use Illuminate\Http\Request;
use Yajra\DataTables\Contracts\DataTable;
use Yajra\DataTables\Facades\DataTables;

class CinemaController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $cinema = Cinema::all();
        return view('admin.cinema.index', compact('cinema'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.cinema.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' =>'required',
            'location' => 'required|min:10'
        ],[
            'name.required' => 'Nama Bioskop Harus diisi',
            'location.required' => 'Lokasi Bioskop Hasrus diisi',
            'location.min' => 'Lokasi harus diisi minimal 10 karakter'
        ]);

        $createData = Cinema::create([
            'name' => $request->name,
            'location' => $request->location
        ]);

        if ($createData) {
            return redirect()->route('admin.cinema.index')->with('success', 'Berhasil Membuat Data');
        }else {
            return redirect()->back()->with('error', 'Gagal membuat data');
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(Cinema $cinema)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $cinema = Cinema::find($id);
        return view('admin.cinema.edit', compact('cinema'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Cinema $cinema, $id)
    {
        $request->validate([
            'name' => 'required|min:3',
            'location' => 'required|min:10',
        ],[
            'name.required' => 'Nama Bioskop Harus Diisi',
            'name.min' => 'Nama Bioskop Harus Diisi minimal 3 karakter',
            'location.required' => 'Lokasi wajib diisi',
            'location.min' => 'Lokasi wajib diisi minimal 10 karakter',
        ]);

        $updateData = Cinema::where('id', $id)->update([
            'name' => $request->name,
            'location' => $request->location
        ]);

        if ($updateData){
            return redirect()->route('admin.cinema.index')->with('success', 'Berhasil mengubah data');
        }else{
            return redirect()->back()->with('failed', 'Gagal silahkan coba lagi');
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Cinema $cinema, $id)
    {
        $deletData = Cinema::where('id', $id)->delete();
        if($deletData){
            return redirect()->route('admin.cinema.index')->with('success', 'Berhasil menhapus data bioskop');
        }else{
            return redirect()->back()->with('failed', 'Gagal silahkan coba lagi');
        }
    }

    public function exportExcel()
        {
            $filleName ='data-film.xlsx';
            return Excel::download(new CinemaExport, $filleName);
        }

    public function trash()
    {
        $cinema = Cinema::onlyTrashed()->get();
        return view('admin.cinema.trash', compact('cinema'));
    }

    public function restore($id)
    {
        $cinema = Cinema::onlyTrashed()->find($id);

        $cinema ->restore();
        return redirect()->route('admin.cinema.index')->with('success', 'Berhasil mengembalikan data');
    }

    public function dataForDatatables()
    {
        $cinema = Cinema::query();

        return DataTables::of($cinema)
            ->addIndexColumn()

            ->addColumn('buttons', function($data) {
                $json = htmlspecialchars($data->toJson(), ENT_QUOTES, 'UTF-8');
                $btnEdit = '<a href="'.Route('admin.cinema.edit', $data['id']) .'" class="btn btn-primary ms-3">Edit</a>';
                $btnDelete = '<form  action="' . Route('admin.cinema.delete', $data['id']) .'" method="POST">' .
                                csrf_field() .
                                method_field('DELETE') .
                                '<button  type="submit" class="btn btn-danger ms-3">Hapus</button>
                            </form>';

                return '<div class="d-flex justify-content-center">' . $btnDelete . $btnEdit  .'</div>';
            })
            // perbaikan: gunakan rawColumns dan tutup dengan make(true)
            ->rawColumns(['buttons'])
            ->make(true);
    }

    public function listCinema()
    {
        $cinemas = Cinema::all();
        return view('schedule.cinemas', compact('cinemas'));
    }

    public function cinemaSchedule($cinema_id)
    {
        $schedules = Schedule::where('cinema_id', $cinema_id)->with('movie')->whereHas('movie', function($q){
            $q->where('actived', 1);
        })->get();
        return view('schedule.cinemas-schedule', compact('schedules'));
    }
}
