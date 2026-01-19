https://www.youtube.com/watch?v=YT3lXb-pdI0&list=PLhD9eV1m6AvjQnZIU9I4vOxg-tj7extws

# BAGIAN 1
## Tools
- XAMPP: https://www.apachefriends.org/download.html
- download dan install composer: https://getcomposer.org/download/
- nodejs : https://nodejs.org/en/download/current

## Cek Versi
### php: 
`php -v` atau `php --version`
### nodejs: 
`node -v`
### npm: 
`npm -v`
### memmbuat project laravel dengan composer: 
`composer create-project laravel/laravel nama_project`

### membuat database: 
`php artisan migrate`
### menjalankan server php: 
`php artisan serve`

# BAGIAN 2: Memilih UI
Laravel UI: https://github.com/laravel/ui

### perintah untuk menggenerate laravel ui (menggunakan bootstrap)
`composer require laravel/ui`
lalu pilih scaffoldingnya (sekalian fitur autentifikasi)
`php artisan ui bootstrap --auth`
`npm install`
`nmp run dev`


# BAGIAN 3: ROUTING
- folder: routes/web.php
- karakter '/' di routes adalah route utama

### membuat view:
`php artisan make:view nama_view`

### redirect:
```
Route::get("/test", function () {
    //redirect ke halaman dalam 1 domain
    return redirect()->to("/");
    //mengarahkan ke web berbeda
    //return redirect()->away("www.google.com");
});
```

### Route Parameter
```php
Route::get("/pegawai/detail/{id}", function (int $id) {
    return view("pegawai", [$id]);
});
```

### Optional Parameter
- tambahkan tanda tanya (?) setelah parameter
- tambahkan ? sebelum tipe data di fungsi
- diberi nilai default pada parameter fungsi
```
Route::get("/pegawai/detail/{id?}", function (?int $id = null) {
    return view("pegawai", [$id]);
});
```

### Named Route
```
//pembuatan named route
Route::get("/pegawai/cek_absensi/februari", function (int $id) {
    return ("Absensi pegawai pada bulan Februari);
})->('cek_absensi');

//penggunaan named route
Route::get("/test", function(){
    return redirect('cek_absensi');
});
```

### Fallback Route
```
Route::fallback(function(){
    return view('404');
});
```

### ROUTE LIST 
untuk menampilkan seluruh root
jalankan diterminal: `php artisan route:list`


# BAGIAN 4: MODEL DAN MIGRASI
folder model di: `app/models`
folder migrasi ada di: `database/migrations`

### membuat model: `php artisan make:model NamaModel -opsi`
```
php artisan make:model Pegawai -cm
```
opsi: c, cm, cms
    c = controller
    m = migration
    s = seed

### melakukan migrate seluruh tabel di folder database/migrations

`php artisan migrate`

### melakukan migrate dengan nama tabel spesifik
``

### rollback migrasi
```
//melakukan rollback 5 step ke belakang
php artisan migrate:rollback --step=5
```

### mengetahui batch ke berapa
`php artisan migrate:status`
akan menampilkan data status/batch sehingga bisa dimanfaatkan untuk rollback

`php artisan migrate:rollback --batch=3`

### Menambahkan Kolom Baru dan tabel sudah dibuat
- buat dulu migration
`php artisan make:migration add_nip_to_table_pegawais --table=pengawais`
lalu di file migration ditambahkan kolom yang ingin ditambahkan:
```
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('pengawais', function (Blueprint $table) {
            //menambahkan kolom nip setelah nama pegawai
            $table->string('nip')->after('nama_pegawai');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('pengawais', function (Blueprint $table) {
            //menghapus kolom nip jika dirollback
            $table->dropColumn('nip');
        });
    }
};
```

lalu setelah melakukan perubahan di file migration yang dimaksud, jalankan perintah:
`php artisan migrate;

### Melakukan Modifikasi Kolom
#### rename cokumen
- buat nama migrasi baru
    ```
    php artisan make:migration rename_nip_to_nik_table_pegawais --table=pegawais
    ```
- lalu di file migrasi yang telah dibuat lakukan hal berikut:
```
```


LEBIH LENGKAP DI DOKUMENTASI


# BAGIAN 5: Seeder
- digunakan untuk mengisi data di tabel

## STEP
### membuat seeder
`php artisan make:seeder PegawaiSeeder`

### buat aturan di Model yang terkait
    contoh:
    ```
        class Pegawai extends Model
    {
        //kolom id tidak bisa diisi manual
        protected $guarded = ['id'];
    }
    ```
### di file seeder
    ```
    class PegawaiSeeder extends Seeder
    {
        /**
        * Run the database seeds.
        */
        public function run(): void
        {
            //
            Pegawais::create([
                'nama_pegawai'=>'Alif Muhammad',
                'nik'=>'1234567890',
                'alamat' => 'Curug',
                'umur'=>38,
                'tanggal_lahir'=>'1987-08-22',
                'tempat_lahir'=>'Bandung',
                'jenis_kelamin'=>'laki-laki'
            ]);
        }
    }

    ```

### lakukan eksekusi
`php artisan db:seed --class=PegawaiSeeder`

## cara menambahkan data dummy menggunakaan Factory
### buat factory: 
`php artisan make:factory NamaFactory`
### buka file factory yang dibuat, kemudian tambahkan faker
```
<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class PegawaiFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'nama_pegawai' => $this->faker->name(),
            'alamat'=>$this->faker->address(),
            'umur'=>$this->faker->numberBetween(18, 60),
            'tanggal_lahir'=>$this->faker->date(),
            'tempat_lahir'=>$this->faker->city(),
            'jenis_kelamin'=>$this->faker->randomElement(['laki-laki', 'perempuan']),
            'nik'=>$this->faker->randomNumber(9),

        ];
    }
}
```

### kemudian tambahkan HasFactory di model yang terkait
```
<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

//tambahkan hasFactory
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Pegawai extends Model
{
    use HasFactory;
    //kolom id tidak bisa diisi manual
    protected $guarded = ['id'];
}

```

### supaya datanya data indonesia pada file .env bagian APP_FAKER_LOCALE=id_ID

### untuk mengeksekusinya:
`php artisan db:seed --class=PegawaiSeed


### mengambil data:
#### seluruh data
```
$pegawai=Pegawai::all();
dd($pegawai->toArray());
```

#### dengan primary key
```
$pegawai=Pegawai::find(primary_key);
dd($pegawai->toArray());
```

#### mencari data berdasarkan kolom tertentu
```
$pegawai = Pegawai::where('nama_pegawai', 'Nurdin')->first();
dd($pegawai->toArray);
```

#### mengambil seluruh data yang terfilter
`$pegawai = Pegawai::where('umur','>', 30)->get();`

#### menghapus berdasarkan id
`Pegawai::where('id', 4)->delete();`
atau 
`Pegawai::destroy(4);`

#### mengupdate data
```
Pegawai::where('id', 2)->update([
    'nama_lengkap' => 'Ahmad Santoso'
]);
```


# BAGIAN 6: Read Data + DataTable
cara melihat url yang disediakan Laravel
`php artisan:List`
7 route dari method resource:
- index
- store
- create
- show
- update
- destroy
- edit

membuat view:
`php artisan make:view pegawai.index`

step:
1. buat route
2. buat view
3. buat controller

## menambahkan datatables
- tambah script datatables:
    - link: https://datatables.net/
    - di simpan di views.layouts.app.blade
    - simpan css di bagian head
    - simpan js di bagian bawah (sebelum tag penutup body) setelah script jquery

    - lalu tambahkan script untuk pemanggilan datatables
    ```
    <script>$(document).ready(function(){
    let table = new DataTable('#myTable');});
    </script>
    ```
    keterangan: myTable adalah id table di html id="myTable" di tag table
    
- tambah script jquery:
    - script bisa didownload di: https://cdnjs.com/libraries/jquery
    - di simpan di views.layouts.app.blade
    - simpan di bagian paling bawah sebelum tag penutup body


# BAGIAN 7: INSERT DATA
- menambahkan navigasi untuk ke page pegawai
- menambahkan tombol tambah/insert pegawai
