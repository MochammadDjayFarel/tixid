<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Promo;
use Yajra\DataTables\Contracts\DataTable;
use Yajra\DataTables\Facades\DataTables;

class PromoController extends Controller
{
    public function index()
    {
        $promos = Promo::all();
        return view('staff.promo.index', compact('promos'));
    }

    public function create()
    {
        return view('staff.promo.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'promo_code' => 'required|string|max:50|unique:promos,promo_code',
            'type' => 'required|in:rupiah,percent',
            'discount' => [
                'required',
                'numeric',
                function ($attribute, $value, $fail) use ($request) {
                    if ($request->type == 'rupiah' && $value < 1000) {
                        $fail('Potongan rupiah minimal Rp 1.000.');
                    }
                    if ($request->type == 'percent' && $value > 100) {
                        $fail('Potongan persen maksimal 100%.');
                    }
                }
            ],
            'actived' => 'required|boolean',
        ]);

        Promo::create($request->all());

        return redirect()->route('staff.promos.index')->with('success', 'Promo berhasil ditambahkan');
    }

    public function edit(Promo $promo, $id)
    {
        $promo = Promo::findOrFail($id);
        return view('staff.promo.edit', compact('promo'));
    }

    public function update(Request $request, Promo $promo, $id)
    {
            $request->validate([
            'promo_code' => 'required|string|max:50',
            'discount'   => 'required|integer|min:1',
            'type'       => 'required|in:percent,rupiah',
        ]);

        if ($request->type === 'rupiah' && $request->discount < 1000) {
            return back()->withErrors(['discount' => 'Potongan rupiah minimal Rp 1.000']);
        }

        if ($request->type === 'percent' && $request->discount > 100) {
            return back()->withErrors(['discount' => 'Potongan persen maksimal 100%']);
        }

        $promo = Promo::findOrFail($id);
        $promo->update([
            'promo_code' => $request->promo_code,
            'discount'   => $request->discount,
            'type'       => $request->type,
        ]);

        return redirect()->route('staff.promos.index')->with('success', 'Promo berhasil diperbarui');
    }

    public function destroy(Promo $promo, $id)
    {
        $deletData = Promo::where('id', $id)->delete();
            if($deletData){
                return redirect()->route('staff.promos.index')->with('success', 'Berhasil menhapus data bioskop');
            }else{
                return redirect()->back()->with('failed', 'Gagal silahkan coba lagi');
            }
    }

    public function toggle($id)
    {
        $promo = Promo::findOrFail($id);
        $promo->actived = !$promo->actived; // jika aktif jadi nonaktif, sebaliknya
        $promo->save();

        return redirect()->route('staff.promos.index')->with('success', 'Status promo berhasil diubah');
    }



    public function trash()
    {
        $promo = Promo::onlyTrashed()->get();
        return view('staff.promo.trash', compact('promo'));
    }

    public function restore($id)
    {
        $promo = Promo::onlyTrashed()->find($id);

        $promo ->restore();
        return redirect()->route('staff.schedules.index')->with('success', 'Berhasil mengembalikan data');
    }

    public function deletePermanent($id)
    {
        $promo = Promo::onlyTrashed()->find($id);

        $promo->forceDelete();
        return redirect()->back()->with('success', 'Berhasil menghapus Data Selamanya');
    }

        public function dataForDatatables()
    {
        $promo = Promo::query();

        return DataTables::of($promo)
            ->addIndexColumn()
            ->addColumn('diskon', function($data){
                if($data->type == 'rupiah'){
                    return 'Rp'. number_format($data->discount, 0, ',', '.');
                }else{
                    return $data->discount . '%';
                }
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
                $btnEdit = '<a href="'.Route('staff.promos.edit', $data['id']) .'" class="btn btn-primary ms-3">Edit</a>';
                $btnDelete = '<form  action="' . Route('staff.promos.delete', $data['id']) .'" method="POST">' .
                                csrf_field() .
                                method_field('DELETE') .
                                '<button  type="submit" class="btn btn-danger ms-3">Hapus</button>
                            </form>';
                $btnNonAktif = '';
                if ($data->actived == 1) {
                    // perbaikan: from -> form
                    $btnNonAktif = '<form class="ms-2" action="'.Route('staff.promos.toggle', $data['id']).'" method="post" onsubmit="return confirm(\'Non-Aktifkan film ini?\')">'. 
                    csrf_field(). 
                    method_field('PATCH') .
                    '<button type="submit" class="btn btn-warning">Non-aktif</button>
                    </form>';
                }else {
                $btnNonAktif = '<form action="'. route('staff.promos.toggle', $data->id) .'" method="POST" class="d-inline ms-2" onsubmit="return confirm(\'Aktifkan kembali film ini?\')">' .
                                csrf_field() .
                                method_field('PATCH') .
                                '<button type="submit" class="btn btn-success">Aktifkan</button>' .
                            '</form>';
            }

                return '<div class="d-flex justify-content-center">'. $btnDelete . $btnNonAktif . $btnEdit  .'</div>';
            })
            // perbaikan: gunakan rawColumns dan tutup dengan make(true)
            ->rawColumns(['diskon', 'activedBadge', 'buttons'])
            ->make(true);
    }


}
