<?php

namespace App\Http\Controllers;

use App\Exports\UserExport;
use Maatwebsite\Excel\Facades\Excel;
use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Yajra\DataTables\Contracts\DataTable;
use Yajra\DataTables\Facades\DataTables;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Support\Facades\Log;


class UserController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $users = User::wherein('role', ['staff', 'admin'])->get();
        return view('admin.user.index', compact('users'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.user.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
                // Validasi input dari form
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|string|min:8',
        ], [
            'name.required' => 'Nama wajib diisi.',
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Email harus valid.',
            'email.unique' => 'Email sudah terdaftar.',
            'password.required' => 'Password wajib diisi.',
            'password.min' => 'Password minimal 8 karakter.',
        ]);

        // Membuat user baru dengan role 'staff' secara otomatis tanpa input role dari form
        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => 'staff',
        ]);

        // Redirect kembali ke index dengan pesan sukses
        return redirect()->route('admin.users.index')->with('success', 'Staff berhasil ditambahkan.');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
            $user = User::findOrFail($id);
        return view('admin.user.edit', compact('user'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
                $user = User::findOrFail($id);


        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $id,
            'password' => 'nullable|string|min:8',
        ], [
            'name.required' => 'Nama wajib diisi.',
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Email harus valid.',
            'email.unique' => 'Email sudah terdaftar.',
            'password.min' => 'Password minimal 8 karakter.',
        ]);

        // Update data user, role tetap sama karena tidak ada input role
        $user->name = $request->name;
        $user->email = $request->email;
        // Jika password diisi, hash dan update
        if ($request->filled('password')) {
            $user->password = Hash::make($request->password);
        }
        $user->save();

        // Redirect kembali ke index dengan pesan sukses
        return redirect()->route('admin.users.index')->with('success', 'User berhasil diupdate.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $user = \App\Models\User::findOrFail($id);
        $user->delete();
        return redirect()->route('admin.users.index')->with('success', 'User berhasil dihapus!');
    }

    public function singup(Request $request)
    {
                $request->validate([
            'nama_depan'=> 'required|min:3',
            'nama_belakang' => 'required|min:3',

            'email' => 'required|email:dns',
            'password' => 'required|min:8'
        ], [
            'nama_depan.required' => 'nama depan tidak boleh kosong',
            'nama_depan.min' => 'nama harus di isi minimal 3 karakter',
            'nama_belakang.required' => 'nama belakang tidak boleh kosong',
            'nama_belakang.min' => 'nama harus di isi minimal 3 karakter', 
            'email.required' => 'email harus di isi',
            'email.email' => 'harus di isi degan valid',
            'password.required' => 'Pasword harus di isi',
            'password.min' => 'minimal harus di sis 8 lah!!'
        ]);

        $createUser = User::create([
            'name' => $request->nama_depan . " " . $request->nama_belakang,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => 'user'
        ]);

        if($createUser) {
            return redirect()->route('login')->with('oke', 'berhasil membuat akun! silahkan login');
        }else{ return redirect()->back()->with('error','silahkan sisi ulang'); }
    }

    public function login(Request $request)
    {
        
        $request->validate([
        'email' => 'required',
        'password' => 'required'

    ], [
        'email.required' => 'Email Harus Diisi',
        'password.required' => 'Password Harus Diisi'

    ]);

    $data = $request->only(['email', 'password']);

    if(Auth::attempt($data)){
            if(Auth::user()->role == 'admin'){
                return redirect()->route('admin.dashboard')->with('success', 'Login berhasil dilakukan');
            }elseif(Auth::user()->role == 'staff'){
                return redirect()->route('staff.promos.index')->with('login', 'Berhasil Login');
            } else {
                return redirect()->route('home')->with('success', 'Login berhasil dilakukan');
            }
        return redirect()->route('home')->with('success', 'Login berhasil dilakukan');
    } else {
        return redirect()->back()->with('error', 'Gagal login! coba lagi');
    }
    }

    public function logout() {
        Auth::logout();
        return redirect()->route('home')->with('logout', 'Berhasil logout silahkan login kembali untuk aksess lengkap');
    }

    public function exportExcel()
        {
            $filleName ='data-film.xlsx';
            return Excel::download(new UserExport, $filleName);
        }

        // Tampilkan user yang di-trashed (soft deleted)
    public function trash()
    {
        $users = User::onlyTrashed()
                    ->whereIn('role', ['staff', 'admin'])
                    ->get();

        return view('admin.user.trash', compact('users'));
    }

    // Restore user yang di-trashed
    public function restore($id)
    {
        try {
            $user = User::onlyTrashed()->find($id);

            if (! $user) {
                return redirect()->route('admin.users.trash')->with('error', 'Data tidak ditemukan atau sudah dikembalikan.');
            }

            $user->restore();

            return redirect()->route('admin.users.index')->with('success', 'User berhasil dikembalikan.');
        } catch (\Exception $e) {
            Log::error('Restore user error: '.$e->getMessage().' | id: '.$id);
            return redirect()->route('admin.users.trash')->with('error', 'Terjadi kesalahan saat mengembalikan data.');
        }
    }

    // Hapus permanen (force delete)
    public function deletePermanent($id)
    {
        try {
            $user = User::onlyTrashed()->find($id);

            if (! $user) {
                return redirect()->route('admin.users.trash')->with('error', 'Data tidak ditemukan.');
            }

            $user->forceDelete();

            return redirect()->route('admin.users.trash')->with('success', 'User berhasil dihapus permanen.');
        } catch (\Exception $e) {
            Log::error('DeletePermanent user error: '.$e->getMessage().' | id: '.$id);
            return redirect()->route('admin.users.trash')->with('error', 'Terjadi kesalahan saat menghapus permanen.');
        }
    }


    public function dataForDatatables()
    {
        // ambil hanya user dengan role staff/admin
        $users = User::whereIn('role', ['staff', 'admin'])->select(['id','name','email','role'])->getQuery();

        return DataTables::of($users)
            ->addIndexColumn()
            ->addColumn('role_label', function($data) {
                // beri badge untuk role agar tampil rapih
                if ($data->role == 'admin') {
                    return '<span class="badge bg-info">Admin</span>';
                } elseif ($data->role == 'staff') {
                    return '<span class="badge bg-success">Staff</span>';
                }
                return '<span class="badge bg-secondary">'. e($data->role) .'</span>';
            })
            ->addColumn('buttons', function($data) {
                // tombol edit & delete (gunakan route() bukan Route())
                $editUrl = route('admin.users.edit', $data->id);
                $deleteUrl = route('admin.users.delete', $data->id); // sesuaikan jika nama route berbeda

                $btnEdit = '<a href="'. $editUrl .'" class="btn btn-primary btn-sm me-2 ">Edit</a>';

                $btnDelete = '<form action="'. $deleteUrl .'" method="POST" class="d-inline" onsubmit="return confirm(\'Apakah Anda yakin ingin menghapus user ini?\')">' .
                                csrf_field() .
                                method_field('DELETE') .
                                '<button type="submit" class="btn btn-danger btn-sm me-2 mt-3">Delete</button>' .
                            '</form>';

                return '<div class="d-flex align-items-center">'. $btnEdit . $btnDelete .'</div>';
            })
            // jika client meminta order pada DT_RowIndex, terjemahkan ke id
            ->orderColumn('DT_RowIndex', function ($query, $order) {
                $query->orderBy('id', $order);
            })
            ->rawColumns(['role_label', 'buttons']) // kolom yang berisi HTML
            ->make(true);
    }


}
