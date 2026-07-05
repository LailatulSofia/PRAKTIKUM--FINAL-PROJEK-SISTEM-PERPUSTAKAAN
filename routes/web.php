<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\PerpustakaanController;
use App\Models\Buku;
use App\Models\Anggota;
use App\Http\Controllers\BukuController;
use App\Http\Controllers\AnggotaController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\SearchController;
use App\Http\Controllers\TransaksiController;

Route::get('/', function () {
    return redirect()->route('login');
});

// Protected routes (dengan auth middleware)
Route::middleware(['auth'])->group(function () {
    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])
        ->middleware(['auth'])
        ->name('dashboard');
 
    // Profile
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
 
    //Search 
    Route::get('/search', [SearchController::class, 'index'])->name('search');
    
    // Buku - CRUD
    Route::resource('buku', BukuController::class);
 
    // Anggota - CRUD
    Route::resource('anggota', AnggotaController::class);
 
    // // Custom route untuk filter kategori
    Route::get('/buku/kategori/{kategori}', [BukuController::class, 'filterKategori'])
         ->name('buku.kategori');

    // Transaksi - CRUD + Custom routes
    Route::resource('transaksi', TransaksiController::class);
    Route::put('/transaksi/{id}/kembalikan', [TransaksiController::class, 'kembalikan'])->name('transaksi.kembalikan');

    Route::patch(
        '/transaksi/{id}/kembalikan',
        [TransaksiController::class, 'kembalikan']
    )->name('transaksi.kembalikan');

// // // ========== TESTING BUKU ==========
 
// // // List all buku
// // Route::get('/buku', function () {
// //     $bukus = Buku::all();
    
// //     $html = '<h1>Daftar Buku</h1>';
// //     $html .= '<a href="/buku/create">Tambah Buku</a><br /><br />';
// //     $html .= '<table border="1" cellpadding="10">';
// //     $html .= '<tr>
// //                 <th>ID</th>
// //                 <th>Kode</th>
// //                 <th>Judul</th>
// //                 <th>Kategori</th>
// //                 <th>Harga</th>
// //                 <th>Stok</th>
// //                 <th>Aksi</th>
// //               </tr>';
    
// //     foreach ($bukus as $buku) {
// //         $html .= '<tr>';
// //         $html .= '<td>' . $buku->id . '</td>';
// //         $html .= '<td>' . $buku->kode_buku . '</td>';
// //         $html .= '<td>' . $buku->judul . '</td>';
// //         $html .= '<td>' . $buku->kategori . '</td>';
// //         $html .= '<td>' . $buku->harga_format . '</td>';
// //         $html .= '<td>' . $buku->stok . '</td>';
// //         $html .= '<td>
// //                     <a href="/buku/' . $buku->id . '">Detail</a> | 
// //                     <a href="/buku/' . $buku->id . '/edit">Edit</a>
// //                   </td>';
// //         $html .= '</tr>';
// //     }
    
// //     $html .= '</table>';
    
// //     return $html;
// // });
 
// // // Show single buku
// // Route::get('/buku/{id}', function ($id) {
// //     $buku = Buku::findOrFail($id);
    
// //     $html = '<h1>Detail Buku</h1>';
// //     $html .= '<a href="/buku">Kembali</a><br /><br />';
// //     $html .= '<table border="1" cellpadding="10">';
// //     $html .= '<tr><th>Field</th><th>Value</th></tr>';
// //     $html .= '<tr><td>ID</td><td>' . $buku->id . '</td></tr>';
// //     $html .= '<tr><td>Kode Buku</td><td>' . $buku->kode_buku . '</td></tr>';
// //     $html .= '<tr><td>Judul</td><td>' . $buku->judul . '</td></tr>';
// //     $html .= '<tr><td>Kategori</td><td>' . $buku->kategori . '</td></tr>';
// //     $html .= '<tr><td>Pengarang</td><td>' . $buku->pengarang . '</td></tr>';
// //     $html .= '<tr><td>Penerbit</td><td>' . $buku->penerbit . '</td></tr>';
// //     $html .= '<tr><td>Tahun</td><td>' . $buku->tahun_terbit . '</td></tr>';
// //     $html .= '<tr><td>ISBN</td><td>' . $buku->isbn . '</td></tr>';
// //     $html .= '<tr><td>Harga</td><td>' . $buku->harga_format . '</td></tr>';
// //     $html .= '<tr><td>Stok</td><td>' . $buku->stok . '</td></tr>';
// //     $html .= '<tr><td>Tersedia?</td><td>' . ($buku->tersedia ? 'Ya' : 'Tidak') . '</td></tr>';
// //     $html .= '<tr><td>Created</td><td>' . $buku->created_at . '</td></tr>';
// //     $html .= '<tr><td>Updated</td><td>' . $buku->updated_at . '</td></tr>';
// //     $html .= '</table>';
    
// //     return $html;
// // });
 
// // // ========== TESTING ANGGOTA ==========
 
// // // List all anggota
// // Route::get('/anggota', function () {
// //     $anggotas = Anggota::all();
    
// //     $html = '<h1>Daftar Anggota</h1>';
// //     $html .= '<table border="1" cellpadding="10">';
// //     $html .= '<tr>
// //                 <th>ID</th>
// //                 <th>Kode</th>
// //                 <th>Nama</th>
// //                 <th>Email</th>
// //                 <th>Umur</th>
// //                 <th>Status</th>
// //                 <th>Aksi</th>
// //               </tr>';
    
// //     foreach ($anggotas as $anggota) {
// //         $html .= '<tr>';
// //         $html .= '<td>' . $anggota->id . '</td>';
// //         $html .= '<td>' . $anggota->kode_anggota . '</td>';
// //         $html .= '<td>' . $anggota->nama . '</td>';
// //         $html .= '<td>' . $anggota->email . '</td>';
// //         $html .= '<td>' . $anggota->umur . ' tahun</td>';
// //         $html .= '<td>' . $anggota->status . '</td>';
// //         $html .= '<td><a href="/anggota/' . $anggota->id . '">Detail</a></td>';
// //         $html .= '</tr>';
// //     }
    
// //     $html .= '</table>';
    
// //     return $html;
// // });
 
// // // Show single anggota
// // Route::get('/anggota/{id}', function ($id) {
// //     $anggota = Anggota::findOrFail($id);
    
// //     $html = '<h1>Detail Anggota</h1>';
// //     $html .= '<a href="/anggota">Kembali</a><br /><br />';
// //     $html .= '<table border="1" cellpadding="10">';
// //     $html .= '<tr><th>Field</th><th>Value</th></tr>';
// //     $html .= '<tr><td>Kode Anggota</td><td>' . $anggota->kode_anggota . '</td></tr>';
// //     $html .= '<tr><td>Nama</td><td>' . $anggota->nama . '</td></tr>';
// //     $html .= '<tr><td>Email</td><td>' . $anggota->email . '</td></tr>';
// //     $html .= '<tr><td>Telepon</td><td>' . $anggota->telepon . '</td></tr>';
// //     $html .= '<tr><td>Alamat</td><td>' . $anggota->alamat . '</td></tr>';
// //     $html .= '<tr><td>Tanggal Lahir</td><td>' . $anggota->tanggal_lahir->format('d-m-Y') . '</td></tr>';
// //     $html .= '<tr><td>Umur</td><td>' . $anggota->umur . ' tahun</td></tr>';
// //     $html .= '<tr><td>Jenis Kelamin</td><td>' . $anggota->jenis_kelamin . '</td></tr>';
// //     $html .= '<tr><td>Pekerjaan</td><td>' . $anggota->pekerjaan . '</td></tr>';
// //     $html .= '<tr><td>Tanggal Daftar</td><td>' . $anggota->tanggal_daftar->format('d-m-Y') . '</td></tr>';
// //     $html .= '<tr><td>Lama Anggota</td><td>' . $anggota->lama_anggota . ' hari</td></tr>';
// //     $html .= '<tr><td>Status</td><td>' . $anggota->status . '</td></tr>';
// //     $html .= '</table>';
    
// //     return $html;
// // });
 
// // Testing Scope & Query
// Route::get('/test-query', function () {
//     $html = '<h1>Testing Query Eloquent</h1>';
    
//     // Buku tersedia
//     $tersedia = Buku::tersedia()->get();
//     $html .= '<h3>Buku Tersedia (Stok > 0): ' . $tersedia->count() . '</h3>';
//     $html .= '<ul>';
//     foreach ($tersedia as $buku) {
//         $html .= '<li>' . $buku->judul . ' (Stok: ' . $buku->stok . ')</li>';
//     }
//     $html .= '</ul>';
    
//     // Buku Programming
//     $programming = Buku::kategori('Programming')->get();
//     $html .= '<h3>Buku Programming: ' . $programming->count() . '</h3>';
//     $html .= '<ul>';
//     foreach ($programming as $buku) {
//         $html .= '<li>' . $buku->judul . '</li>';
//     }
//     $html .= '</ul>';
    
//     // Anggota Aktif
//     $aktif = Anggota::aktif()->get();
//     $html .= '<h3>Anggota Aktif: ' . $aktif->count() . '</h3>';
//     $html .= '<ul>';
//     foreach ($aktif as $anggota) {
//         $html .= '<li>' . $anggota->nama . ' (' . $anggota->email . ')</li>';
//     }
//     $html .= '</ul>';
    
//     return $html;
// });
 
// // Route test koneksi database
// Route::get('/test-db', function () {
//     try {
//         DB::connection()->getPdo();
//         $dbName = DB::connection()->getDatabaseName();
        
//         return "Koneksi database berhasil!<br />Database: <strong>{$dbName}</strong>";
//     } catch (\Exception $e) {
//         return "Koneksi database gagal!<br />Error: " . $e->getMessage();
//     }
// });

// // route menggunakan controller
// Route::get('/perpustakaan', [PerpustakaanController::class, 'index']);
// // Route::get('/buku/{id}', [PerpustakaanController::class, 'show']);
// Route::get('/about', [PerpustakaanController::class, 'about']);

// Route::get('/hello', function () {
//     return 'Hello dari Laravel!';
// });

// Route::get('/info', function () {
//     return '<h1>Sistem Perpustakaan</h1><p>Selamat datang!</p>';
// });

// // Route::get('/buku', function () {
// //     return [
// //         'judul' => 'Laravel Programming',
// //         'pengarang' => 'John Doe',
// //         'harga' => 150000
// //     ];
// // });

// // Route dg parameter required
// // Dikomentari karena sudah menggunakan controller
// // Route::get('/buku/{id}', function ($id) {
// //     return "Detail buku dengan ID: " . $id;
// // });

// // Route dg parameter optional
// Route::get('/kategori/{nama?}', function ($nama = 'Semua Kategori') {
//     return "Menampilkan kategori: " . $nama;
// });

// // Route dg multiple parameters
// Route::get('/search/{kategori}/{keyword}', function ($kategori, $keyword) {
//     return "Cari buku kategori: $kategori dengan keyword: $keyword";
// });

// // named route
// // Route::get('/perpustakaan', function () {
// //     return 'Halaman Perpustakaan';
// // })->name('perpus.home');

// // gunakan named route
// // Route::get('/test-route', function () {
// //     $url = route('perpus.home');
// //     return "URL perpustakaan: " . $url;
// // });

// // Dikomentari karena sudah menggunakan controller
// // Route::get('/perpustakaan', function () {
// //     // data untuk dikirim ke view
// //     $nama_sistem = "Sistem Perpustakaan Laravel";
// //     $versi = "12.x";
// //     $total_buku = 5;

// //     $buku_list = [
// //         [
// //             'judul' => 'Pemrograman PHP',
// //             'pengarang' => 'Budi Raharjo',
// //             'harga' => 75000,
// //             'stok' => 10
// //         ],
// //         [
// //             'judul' => 'Laravel Framework',
// //             'pengarang' => 'Andi Nugroho',
// //             'harga' => 125000,
// //             'stok' => 5
// //         ],
// //         [
// //             'judul' => 'MySQL Database',
// //             'pengarang' => 'Siti Aminah',
// //             'harga' => 95000,
// //             'stok' => 0
// //         ],
// //         [
// //             'judul' => 'Web Design',
// //             'pengarang' => 'Dedi Santoso',
// //             'harga' => 85000,
// //             'stok' => 8
// //         ],
// //         [
// //             'judul' => 'JavaScript Modern',
// //             'pengarang' => 'Rina Wijaya',
// //             'harga' => 80000,
// //             'stok' => 12
// //         ]
// //     ];

// //     return view('perpustakaan.index', compact(
// //         'nama_sistem',
// //         'versi',
// //         'total_buku',
// //         'buku_list'
// //     ));
// // });

// // Resource route untuk Buku
// Route::resource('buku', BukuController::class);
 
// // Resource route untuk Anggota (akan dibuat nanti)
// Route::resource('anggota', AnggotaController::class)
//     ->parameters([
//             'anggota' => 'anggota'
//     ]);;

});
 
require __DIR__.'/auth.php';