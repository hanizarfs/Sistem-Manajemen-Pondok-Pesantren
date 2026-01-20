<?php

use App\Http\Controllers\Web\LogActivityController;
use App\Http\Controllers\Web\HomeController;
use App\Http\Controllers\Web\SantriController;
use App\Http\Controllers\AlumniController;
use App\Http\Controllers\CapaianSantriController;
use App\Http\Controllers\JadwalPelajaranController;
use App\Http\Controllers\Web\UserController;
use App\Http\Controllers\PengasuhController;
use App\Http\Controllers\PengajarController;
use App\Http\Controllers\KamarController;
use App\Http\Controllers\KelasController;
use App\Http\Controllers\MasterCapaianController;
use App\Http\Controllers\MataPelajaranController;
use App\Http\Controllers\NilaiMataPelajaranController;
use App\Http\Controllers\NilaiTahsinController;
use App\Http\Controllers\PelanggaranSantriController;
use App\Http\Controllers\PerizinanSantriController;
use App\Http\Controllers\ProfilController;
use App\Http\Controllers\ProgramController;
use App\Http\Controllers\RoomController;
use App\Http\Controllers\SuratKeluarController;
use App\Http\Controllers\SuratMasukController;
use App\Http\Controllers\TahunPelajaranController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use App\Exports\PengasuhExport;
use App\Http\Controllers\KehadiranController;
use App\Http\Controllers\RapotController;
use Maatwebsite\Excel\Facades\Excel;
/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

/**
 * Tell router to ignore current things if storage file is serve and exists
 */
if( preg_match("/^\/storage\/.*$/", $_SERVER['REQUEST_URI']) ) {
    $urlPath = strtok($_SERVER['REQUEST_URI'], '?');
    $basedir = dirname(__DIR__);

    do {
        // Actual path        
        $filepath = $basedir.'/'.$urlPath;
        if(! file_exists($filepath) ) {
            // Replaced as storage
            $path = preg_replace('/^\/storage/', "storage/app/public", $urlPath);
            $filepath = $basedir.'/'.$path;
            if(! file_exists($filepath) ) {
                break;
            }
        }

        header('content-Type: '. mime_content_type($filepath));
        readfile($filepath);
        die;
    } while(0);

    // If not exists, abort    
    abort(404);
}


Route::get('/', function () {
    return redirect()->route('home');
});

Auth::routes([
    'register' => false,
    'reset' => false,
    'verify' => false
]);

Route::group(['middleware' => 'auth'], function () {
    Route::get('/linkstorage', function (){
    \Illuminate\Support\Facades\Artisan::call('storage:link');
    echo 'storage linked!';
});
    Route::get('home', [HomeController::class, 'index'])->name('home');
    Route::get('/pengasuh/export', [PengasuhController::class, 'export'])->name('pengasuh.export');
    Route::resource('pengasuh', PengasuhController::class);
    Route::resource('pengajar', PengajarController::class);
    Route::resource('santri', SantriController::class);
    Route::resource('alumni', AlumniController::class);
    Route::get('alumni', [AlumniController::class, 'index'])->name('alumni.index');
    Route::resource('kamar', KamarController::class);
    Route::resource('program', ProgramController::class);
    Route::resource('tahun_pelajarans', TahunPelajaranController::class);
    Route::resource('mastercapaian', MasterCapaianController::class);
    Route::resource('pengguna', UserController::class);
    Route::resource('rooms', RoomController::class);
    Route::resource('perizinansantri', PerizinanSantriController::class);
    Route::resource('pelanggaransantri', PelanggaranSantriController::class);
    Route::resource('suratmasuk', SuratMasukController::class);
    Route::resource('suratkeluar', SuratKeluarController::class);
    Route::resource('matapelajaran', MataPelajaranController::class);
    Route::resource('kelas', KelasController::class);
    Route::resource('jadwal_pelajarans', JadwalPelajaranController::class);
    Route::resource('capaian_santris', CapaianSantriController::class);
    Route::resource('nilai_mata_pelajarans', NilaiMataPelajaranController::class);
    Route::resource('nilai_tahsin', NilaiTahsinController::class);
    Route::resource('profil', ProfilController::class);
    Route::resource('kehadirans', KehadiranController::class);
    Route::get('log-aktivitas', [LogActivityController::class, 'index'])->name('logs.index');
   

    Route::resource('rapot', RapotController::class);
    Route::get('/rapot/download/{id}', [RapotController::class, 'downloadPDF'])->name('rapot.downloadPDF');
    // Route::get('/rapot/download/{id}', [RapotController::class, 'download'])->name('rapot.download');
});
