# Mini MVC Laravel – Simple Book Management App
[![License: MIT](https://img.shields.io/badge/License-MIT-yellow.svg)](./LICENSE)

Sebuah proyek Laravel sederhana untuk mendemonstrasikan arsitektur MVC berbasis framework,
sebagai perbandingan dengan implementasi PHP Native di repository: [Emvici-PHP](https://github.com/ahmaruff/emvici-php) 

Menggunakan:
- Laravel 12
- SQLite (file-based database)
- 98.css (UI retro Windows 98)

## Tujuan

- Menunjukkan bagaimana konsep MVC diimplementasikan dengan Laravel
- Membandingkan workflow aplikasi Laravel vs PHP native (routing, controller, model, view)
- Menyederhanakan CRUD Book Management untuk pembelajaran
- Memahami struktur project Laravel


## Struktur Project

Karena Laravel memiliki struktur default yang lebih besar, berikut folder penting yang digunakan pada project ini:

```
project/
│
├── app/
│   ├── Http/
│   │    ├── Controllers/
│   │    │   └── BookController.php
│   │    └── Middleware/
│   │
│   ├── Models/
│   │    └── Book.php
│   │
│   └── Providers/
│
├── database/
│   ├── migrations/
│   │    └── 2024_xx_xx_create_books_table.php
│   └── seeders/
│
├── resources/
│   └── views/
│        └── books/
│            ├── index.blade.php
│            ├── create.blade.php
│            ├── show.blade.php
│            ├── edit.blade.php
│
├── routes/
│   └── web.php              # Routing Laravel
│
└── README.md
```


## Arsitektur Inti (Core Architecture)

Walaupun Laravel lebih otomatis, alur request-nya tetap MVC:

### Routing (routes/web.php)
Di Laravel, routing tidak membaca query string manual, tapi menggunakan deklarasi route:

```
Route::resource('books', BookController::class);
```

Laravel otomatis menghasilkan

```
GET /books            → index
GET /books/create     → create
POST /books           → store
GET /books/{id}       → show
GET /books/{id}/edit  → edit
PUT /books/{id}       → update
DELETE /books/{id}    → destroy
```

### Controller – app/Http/Controllers/BookController.php

Controller menangani:
- menerima request
- validasi data
- memanggil Model
- mengembalikan View

```

public function index()
{
    $books = Book::all();
    $data = [
        "books" => $books
    ];
    return view('books.index', $data);
}

```

### Model – app/Models/Book.php

Menggunakan Eloquent ORM, sehingga CRUD lebih sederhana dibandingkan PHP Native.

```
class Book extends Model
{
    protected $fillable = ["title", "author"];
}

```

### View – Blade Templates

View berada di `resources/views/books`. contoh:

```
@extends('layout')

@section('content')
    <h1>All Books</h1>
    @foreach ($books as $book)
        <p>{{ $book->title }}</p>
    @endforeach
@endsection

```

## Flow Request (Alur Kerja Aplikasi)

```
Browser
   ↓
public/index.php  (Laravel HTTP Kernel)
   ↓
Routes (web.php)
   ↓
Controller
   ↓
Model ↔ SQLite via Eloquent
   ↓
Blade View
   ↓
Browser
```

## Perbedaannya dengan PHP Native:

| PHP Native | Laravel Framework | 
| --- | --- |
| Routing manual (?c=...) | Routing otomatis (Route::resource) | 
| Load file controller via require | Autoload + IoC Container | 
| Query SQLite langsung | Eloquent ORM |
| View = require() file PHP | Blade templating engine |
| Manual validation | $request->validate() |


## Menjalankan Aplikasi

### Install Dependencies

```
composer install
```

### Copy .env

```
cp .env.example .env

```

### Jalankan migrate

```
php artisan migrate
```

### Jalankan Dev Server

```
php artisan serve
```

### Akses

```
http://localhost:8000/books
```



## Lisensi

Proyek ini bersifat open-source dan dirilis di bawah **MIT License**.  
Lihat isi lisensinya di sini: [LICENSE](./LICENSE)

