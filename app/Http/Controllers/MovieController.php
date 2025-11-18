<?php

namespace App\Http\Controllers;

use App\Exports\MovieExport;
use Maatwebsite\Excel\Facades\Excel;
use App\Models\Movie;
use App\Models\Schedule;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use Yajra\DataTables\Contracts\DataTable;
use Yajra\DataTables\Facades\DataTables;

class MovieController extends Controller
{

    public function home()
    {
        $movies = Movie::where('actived', 1)->orderBy('created_at', 'DESC')->limit(4)->get();
        return view('home', compact('movies'));
    }

    public function homeAllMovie(Request $request)
    {
        $title = $request->search_movie;
        if($title != ""){
            $movies = Movie::where('title', 'LIKE', '%'.$title.'%')->where('actived', 1)->orderBy('created_at', 'DESC')->get();
        }else{
            $movies = Movie::where('actived',1)->orderBy('created_at', 'DESC')->get();
        }

        return view('movies', compact('movies'));    
    }

    public function movieSchedules($movie_id, Request $request)
    {
        $sortPrice = $request['sort-price'];
        if($sortPrice){
            $movie = Movie::where('id', $movie_id)->with(['schedules' => function($q) use($sortPrice) {
                $q->orderBy('price', $sortPrice);
        }, 'schedules.cinema'])->first();
        }else{
        $movie = Movie::where('id', $movie_id)->with(['schedules', 'schedules.cinema'])->first();
        }

        $sortAlfabet = $request['sort-alfabet'];
        if($sortAlfabet == 'ASC'){
            $movie->schedules = $movie->schedules->sortBy(function($schedule){
                return $schedule->cinema->name;
            })->values();
        }elseif($sortAlfabet == 'DESC') {
            $movie->schedules = $movie->schedules->sortByDesc(function($schedule){
                return $schedule->cinema->name;
            })->values();
        }
        
        $seacherCinema = $request['search-cinema'];
        if($seacherCinema){
            $movie->schedules = $movie->schedules->where('cinema_id',$seacherCinema)->values();
        }

        $listCinema = Movie::where('id', $movie_id)->with(['schedules', 'schedules.cinema'])->first();

        return view('schedule.detail-film', compact('movie', 'listCinema'));
    }



    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $movies = Movie::all();
        return view('admin.movie.index', compact('movies'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.movie.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required',
            'duration' => 'required',
            'genre' => 'required',
            'director' => 'required',
            'age_rating' => 'required|numeric',
            'poster' => 'required',
            'description' => 'required|min:10',
        ], [
            'title.required' => 'Judul Film wajib diisi.',
            'duration.required' => 'Durasi wajib diisi.',
            'genre' => 'gendre wajib di isi',
            'age_rating.required' => 'Usia minimal wajib di isi.',
            'age_rating.numeric' => 'Usia minimal wajib di isi degan angka.',
            'poster.required' => 'Poster file wajib di isi.',
            'poster.mimes' => 'Poster file harus berupa jpg/jpeg/png/svg/webp.',
            'description.required' => 'description wajib di isi.',
            'description.min' => 'description wajib di sis minimal 10.'
        ]);

        $gambar = $request->file('poster');
        $namaGambar = Str::random(5) . "poster." . $gambar->getClientOriginalExtension();
        $path = $gambar->storeAs("poster", $namaGambar, "public");

        $CreateData = Movie::create([
            'title' => $request->title,
            'duration' => $request->duration,
            'genre' => $request->genre,
            'age_rating' => $request->age_rating,
            'director' => $request->director,
            'poster' => $path,
            'description' => $request->description,
            'actived' => 1
        ]);
        if($CreateData){
            return redirect()->route('admin.movies.index')->with('success', "Berhasil tambah data");
        }else{
            return redirect()->back()->with('error', 'Gagal silahkan coba lagi');
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(Movie $movie)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $movies = Movie::find($id);
        return view('admin.movie.edit', compact('movies'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Movie $movie, $id)
    {
                $request->validate([
            'title' => 'required',
            'duration' => 'required',
            'genre' => 'required',
            'director' => 'required',
            'age_rating' => 'required|numeric',
            'description' => 'required|min:10',
        ], [
            'title.required' => 'Judul Film wajib diisi.',
            'duration.required' => 'Durasi wajib diisi.',
            'genre' => 'gendre wajib di isi',
            'age_rating.required' => 'Usia minimal wajib di isi.',
            'age_rating.numeric' => 'Usia minimal wajib di isi degan angka.',
            'poster.mimes' => 'Poster file harus berupa jpg/jpeg/png/svg/webp.',
            'description.required' => 'description wajib di isi.',
            'description.min' => 'description wajib di sis minimal 10.'
        ]);

        $movie = Movie::find($id);

        if ($request->file('poster')) {
            $fileSebelumnya = storage_path("app/public/" . $movie['poster']);
            if(file_exists($fileSebelumnya)){
                unlink($fileSebelumnya);
            }

        $gambar = $request->file('poster');
        $namaGambar = Str::random(10) . "poster." . $gambar->getClientOriginalExtension();
        $path = $gambar->storeAs("poster", $namaGambar, "public");

        }

        $updateData = Movie::where('id', $id)->update([
            'title' => $request->title,
            'duration' => $request->duration,
            'genre' => $request->genre,
            'age_rating' => $request->age_rating,
            'director' => $request->director,
            'poster' => $path ?? $movie['poster'],
            'description' => $request->description,
            'actived' => 1
        ]);
        if($updateData){
            return redirect()->route('admin.movies.index')->with('success', "Berhasil ubah data");
        }else{
            return redirect()->back()->with('error', 'Gagal silahkan coba lagi');
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Movie $movie, $id)
    {
            $deletData = Movie::where('id', $id)->delete();
            if($deletData){
                return redirect()->route('admin.movies.index')->with('success', 'Berhasil menhapus data bioskop');
            }else{
                return redirect()->back()->with('failed', 'Gagal silahkan coba lagi');
            }
    }

    public function toggle($id)
    {
        $movie = Movie::findOrFail($id);
        $movie->actived = $movie->actived ? 0 : 1;
        $movie->save();

        return redirect()->back()->with('success', 'Status film berhasil diubah.');
    }

    public function exportExcel()
    {
        $filleName ='data-film.xlsx';
        return Excel::download(new MovieExport, $filleName);
    }

        public function trash()
    {
        $movie = Movie::onlyTrashed()->get();
        return view('admin.movie.trash', compact('movie'));
    }

    public function restore($id)
    {
        $movie = Movie::onlyTrashed()->find($id);

        $movie ->restore();
        return redirect()->route('admin.movies.index')->with('success', 'Berhasil mengembalikan data');
    }

    public function deletePermanent($id)
    {
        $movie = Movie::onlyTrashed()->find($id);

        $movie->forceDelete();
        return redirect()->back()->with('success', 'Berhasil menghapus Data Selamanya');
    }

    public function dataForDatatables()
    {
        $movie = Movie::query();

        return DataTables::of($movie)
            ->addIndexColumn()
            ->addColumn('imgPoster', function($data){
                $urlImage = Asset('storage'). "/" . $data['poster'];
                // perbaikan: src harus pakai = setelah src dan tambahkan atribut alt/width bila perlu
                return '<img src="'. $urlImage .'" width="80" alt="poster">';
            })
            ->addColumn('activedBadge', function($data){
                if($data->actived == 1) {
                    return '<span class="badge badge-success">Aktif</span>';
                }else{
                    // perbaikan: penulisan span dan text
                    return '<span class="badge badge-warning">Non Aktif</span>';
                }
            })
            ->addColumn('buttons', function($data) {
                $json = htmlspecialchars($data->toJson(), ENT_QUOTES, 'UTF-8');
                $btnDetail = ' <button type="submit" class="btn btn-secondary" onclick="showModal('.$data.')">Detail</button>';
                $btnEdit = '<a href="'.Route('admin.movies.edit', $data['id']) .'" class="btn btn-primary ms-3">Edit</a>';
                $btnDelete = '<form  action="' . Route('admin.movies.delete', $data['id']) .'" method="POST">' .
                                csrf_field() .
                                method_field('DELETE') .
                                '<button  type="submit" class="btn btn-danger ms-3">Hapus</button>
                            </form>';
                $btnNonAktif = '';
                if ($data->actived == 1) {
                    // perbaikan: from -> form
                    $btnNonAktif = '<form class="ms-2" action="'.Route('admin.movies.toggle', $data['id']).'" method="post" onsubmit="return confirm(\'Non-Aktifkan film ini?\')">'. 
                    csrf_field(). 
                    method_field('PATCH') .
                    '<button type="submit" class="btn btn-warning">Non-aktif</button>
                    </form>';
                }else {
                $btnNonAktif = '<form action="'. route('admin.movies.toggle', $data->id) .'" method="POST" class="d-inline ms-2" onsubmit="return confirm(\'Aktifkan kembali film ini?\')">' .
                                csrf_field() .
                                method_field('PATCH') .
                                '<button type="submit" class="btn btn-success">Aktifkan</button>' .
                            '</form>';
            }

                return '<div class="d-flex justify-content-center">'. $btnDetail . $btnDelete . $btnNonAktif . $btnEdit  .'</div>';
            })
            // perbaikan: gunakan rawColumns dan tutup dengan make(true)
            ->rawColumns(['imgPoster', 'activedBadge', 'buttons'])
            ->make(true);
    }

        public function dataChart()
    {
        $movieActive = Movie::where('actived', 1)->count();
        $movieNonActive = Movie::where('actived', 0)->count();

        $labels = ['Film Aktif', 'film Non-Aktif'];
        $data = [$movieActive, $movieNonActive];

        return response()->json([
            'labels' => $labels,
            'data' => $data
        ]);
        // dd($ticket);
    }
}


