# Jawaban Pertanyaan Modul 10

## Bab 3 - Halaman Home (basic controller)

### Soal 1: Penjelasan kode
**Perintah `php artisan make:controller HomeController`** membuat file `app/Http/Controllers/HomeController.php` berisi class kosong yang meng-extend `Controller`.

**Route** (`routes/web.php`):
```php
use App\Http\Controllers\HomeController;
Route::get('home', [HomeController::class, 'index'])->name('home');
```
- `Route::get('home', ...)`: menangani request GET ke URL `/home`.
- `[HomeController::class, 'index']`: meneruskan request ke method `index` di class `HomeController`.
- `->name('home')`: memberi nama route agar bisa dipanggil lewat `route('home')`.
- `use App\Http\Controllers\HomeController;`: meng-impor class agar bisa ditulis singkat.

**Controller** (`HomeController.php`):
```php
function index()
{
    $pageTitle = 'Home';
    return view('home', ['pageTitle' => $pageTitle]);
}
```
- `$pageTitle` menyimpan judul halaman.
- `view('home', [...])` menampilkan file `resources/views/home.blade.php` dan mengirim variabel `$pageTitle` ke view lewat array (passing data to views).

**View** (`home.blade.php`):
- `@vite('resources/sass/app.scss')` dan `@vite('resources/js/app.js')` memuat CSS dan JavaScript Bootstrap hasil Vite.
- `<title>{{ $pageTitle }}</title>` dan `<h4>{{ $pageTitle }}</h4>` menampilkan variabel dari controller. Tanda `{{ }}` adalah sintaks Blade untuk mencetak variabel (otomatis di-escape).
- `<nav class="navbar ...">` adalah navbar Bootstrap. Tautannya memakai `route('home')`, `route('employees.index')`, dan `route('profile')` agar URL dibuat dari nama route.
- Atribut `data-bs-toggle="collapse"` dan `data-bs-target` pada tombol navbar-toggler membuat menu bisa dibuka/tutup pada layar sempit (butuh JavaScript Bootstrap).
- Kelas `nav-link active` menandai menu Home sebagai halaman aktif.
- Kotak `bg-light rounded-3 border` dengan ikon `bi-house-fill` menampilkan teks "Well done! this is Home."

### Soal 2: Tombol Home di welcome.blade.php
```html
<a class="btn btn-dark" href="{{ route('home') }}">Home</a>
```
Atribut `href` yang semula kosong diganti `{{ route('home') }}` sehingga tombol mengarah ke `/home`.

## Bab 4 - Halaman My Profile (single action controller)

### Soal 1: Penjelasan kode
- `php artisan make:controller ProfileController --invokable` membuat controller yang hanya punya method `__invoke`.
- Route: `Route::get('profile', ProfileController::class)->name('profile');`. Karena controller invokable, route cukup menunjuk nama class tanpa nama method. Laravel otomatis memanggil `__invoke`.
- Method `__invoke(Request $request)` mengisi `$pageTitle = 'Profile'` lalu mengembalikan `view('profile', ['pageTitle' => $pageTitle])`.
- `profile.blade.php` memakai struktur yang sama dengan Home: navbar, judul `{{ $pageTitle }}`, dan kotak dengan ikon `bi-person-circle`. Perbedaannya, tidak ada menu navbar yang berstatus `active`.

## Bab 5 - Halaman Employee List (resource controller)

### Soal 1: Penjelasan kode
- `php artisan make:controller EmployeeController --resource` membuat controller dengan 7 method kerangka CRUD: `index`, `create`, `store`, `show`, `edit`, `update`, `destroy`.
- `Route::resource('employees', EmployeeController::class);` mendaftarkan 7 route sekaligus, dengan nama berawalan `employees.`.
- Method `index()` mengirim `$pageTitle = 'Employee List'` ke view `employee.index`. Titik pada nama view menggantikan garis miring, jadi file-nya `resources/views/employee/index.blade.php`.
- View `employee/index.blade.php` menampilkan tabel Bootstrap (`table-bordered table-hover table-striped`) berisi tiga data contoh. Tombol di kolom terakhir memanggil `route('employees.show')`, `route('employees.edit')`, dan `route('employees.destroy')` dengan parameter `employee` berisi id.
- Tombol hapus dibungkus form `POST` dengan `@csrf` (token keamanan) dan `@method('delete')` (HTML form hanya mengenal GET/POST, jadi method DELETE ditiru lewat input tersembunyi `_method`).
- Tombol Create Employee mengarah ke `route('employees.create')`.

### Soal 2: Route yang dihasilkan
Jalankan `php artisan route:list --except-vendor`, lalu screenshot hasilnya. Route yang dihasilkan `Route::resource('employees', ...)`:

| Method | URI | Nama | Method controller |
|---|---|---|---|
| GET, HEAD | employees | employees.index | index |
| GET, HEAD | employees/create | employees.create | create |
| POST | employees | employees.store | store |
| GET, HEAD | employees/{employee} | employees.show | show |
| GET, HEAD | employees/{employee}/edit | employees.edit | edit |
| PUT, PATCH | employees/{employee} | employees.update | update |
| DELETE | employees/{employee} | employees.destroy | destroy |

Di luar itu, `route:list` juga menampilkan route `/` (welcome), `home`, dan `profile` dari bab sebelumnya.

## Bab 6 - Halaman Create Employee

### Soal 1: Penjelasan kode
- `create()` mengirim `$pageTitle = 'Create Employee'` ke view `employee.create` dengan `compact('pageTitle')`, yang setara dengan `['pageTitle' => $pageTitle]`.
- `create.blade.php` berisi form `method="POST"` dengan `action="{{ route('employees.store') }}"`, empat input (firstName, lastName, email, age), tombol Cancel (kembali ke daftar), dan tombol Save (submit).
- `store(Request $request)`:
  - `$messages` berisi pesan error buatan sendiri. `:Attribute` diganti nama field berhuruf awal besar, `:attribute` berhuruf kecil.
  - `Validator::make($request->all(), [...], $messages)` memeriksa input. firstName dan lastName wajib diisi (`required`), email wajib dan berformat email (`required|email`), age wajib dan berupa angka (`required|numeric`).
  - Jika `$validator->fails()`, pengguna dikembalikan ke form dengan `redirect()->back()`. `withErrors($validator)` membawa pesan error dan `withInput()` membawa isian sebelumnya.
  - Jika lolos, `return $request->all();` menampilkan data form dalam format JSON.
- `use Illuminate\Support\Facades\Validator;` diperlukan agar facade Validator dikenali.

### Soal 2: Passing Data to Views
Di `EmployeeController`:
```php
public function create()
{
    $pageTitle = 'Create Employee';
    return view('employee.create', compact('pageTitle'));
}
```
Variabel `$pageTitle` dikirim dari controller ke view, lalu dipakai di `create.blade.php` lewat `<title>{{ $pageTitle }}</title>`. Hal yang sama terjadi pada `index()` untuk view `employee.index`.

### Soal 3: CSRF Protection
Di `create.blade.php`, directive `@csrf` berada tepat di dalam tag `<form>`:
```html
<form action="{{ route('employees.store') }}" method="POST">
    @csrf
```
Blade mengubahnya menjadi `<input type="hidden" name="_token" value="...">`. (Bukti: buka View Page Source atau Inspect pada form.) Laravel menolak POST tanpa token valid. Buktinya, kirim POST tanpa token dengan curl:
```
curl -i -X POST http://localhost:8000/employees -d "firstName=Siti&lastName=Aminah&email=siti@example.com&age=22"
```
Hasilnya status `419 Page Expired`. Sebaliknya, ketika form di-submit lewat browser dengan `@csrf`, request diterima dan data tampil dalam JSON beserta `_token`. Pada Laravel 13 pengujian harus lewat curl/Postman karena request same-origin dari browser diterima lewat header `Sec-Fetch-Site`.

### Soal 4: Displaying the Validation Errors
Di `create.blade.php`:
```html
@if ($errors->any())
    @foreach ($errors->all() as $error)
        <div class="alert alert-danger alert-dismissible fade show">
            {{ $error }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endforeach
@endif
```
`$errors` otomatis tersedia di view. `$errors->any()` bernilai true jika ada error, dan `$errors->all()` mengembalikan semua pesan, yang ditampilkan sebagai alert merah. Untuk hasil seperti Gambar 5, isi First Name `Budi`, Last Name kosong, Email `bukan-email`, Age `dua puluh`, lalu klik Save. Muncul tiga alert: "Last name harus diisi.", "Isi email dengan format yang benar", dan "Isi age dengan angka".

### Soal 5: Repopulating Forms
Atribut `value` setiap input memakai helper `old()`:
```html
<input class="form-control" type="text" name="firstName" id="firstName"
       value="{{ old('firstName') }}" placeholder="Enter First Name">
```
Hal yang sama dipasang pada `lastName`, `email`, dan `age`. `withInput()` di controller menyimpan isian ke session, dan `old('nama_field')` membacanya kembali sehingga isian tidak hilang saat muncul error.
