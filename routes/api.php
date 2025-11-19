<?php

use App\Models\User;
use App\Models\Catatan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Hash;

Route::get('/catatan', function (Request $request) {

    $query = Catatan::with('user');

    if ($request->has('user_id') && $request->input('user_id')) {
        $query->where('user_id', $request->input('user_id'));
    }

    $data = $query->get();

    return response()->json($data);
});

Route::post('/catatan', function (Request $request) {

    if (!$request->input('user_id')) {
        return response()->json([
            'message' => 'user_id wajib diisi'
        ], 400);
    }

    $catatan = new Catatan();
    $catatan->judul = $request->input('judul');
    $catatan->isi = $request->input('isi');
    $catatan->user_id = $request->input('user_id');
    $catatan->save();

    return response()->json($catatan, 201);
});


Route::get('/catatan/{id}', function ($id) {

    $catatan = Catatan::with('user')->find($id);

    if (!$catatan) {
        return response()->json(['message' => 'Catatan tidak ditemukan'], 404);
    }
    return response()->json($catatan);
});

Route::put('/catatan/{id}', function (Request $request, $id) {
    $catatan = Catatan::find($id);

    if ($catatan) {
        $catatan->judul = $request->input('judul');
        $catatan->isi = $request->input('isi');
        $catatan->save();
    } else {
        return response()->json([
            'message' => 'Catatan yang ingin di update tidak ada'
        ], 404);
    }

    return response()->json($catatan);
});

Route::delete('/catatan/{id}', function ($id) {
    $catatan = Catatan::find($id);

    if ($catatan) {
        $catatan->delete();
    } else {
        return response()->json([
            'message' => 'Catatan yang ingin dihapus tidak ada'
        ], 404);
    }

    return response()->json([
        'message' => 'Catatan berhasil dihapus'
    ]);
});

Route::post('/users', function (Request $request) {
    $user = User::create([
        'name' => $request->input('name'),
        'email' => $request->input('email'),
        'password' => Hash::make($request->input('password')),
    ]);

    return response()->json($user, 201);
});

Route::get('/users', function () {
    $users = User::with('catatan')->get();
    return response()->json($users);
});

Route::get('/users/{id}', function ($id) {
    $user = User::with('catatan')->find($id);

    if (!$user) {
        return response()->json(['message' => 'User not found'], 404);
    }
    return response()->json($user);
});

Route::put('/users/{id}', function (Request $request, $id) {
    $user = User::find($id);

    if (!$user) {
        return response()->json(['message' => 'User not found'], 404);
    }

    $user->name = $request->input('name', $user->name);
    $user->email = $request->input('email', $user->email);

    if ($request->has('password') && $request->input('password')) {
        $user->password = Hash::make($request->input('password'));
    }

    $user->save();
    return response()->json($user);
});

Route::delete('/users/{id}', function ($id) {
    $user = User::find($id);

    if (!$user) {
        return response()->json(['message' => 'User not found'], 404);
    }

    $user->delete();
    return response()->json(['message' => 'User deleted successfully']);
});

Route::get('/users/{id}/catatan', function ($id) {
    $user = User::with('catatan')->find($id);

    if (!$user) {
        return response()->json(['message' => 'User tidak ditemukan'], 404);
    }

    return response()->json($user->catatan);
});