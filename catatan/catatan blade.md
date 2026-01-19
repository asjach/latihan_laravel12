


## bagian utama di folder:
resource/view/layout/app.blade.php


## @extends
menyambungkan file template
`@extends('layout.app')`

## @yield
`@yield('content')`
bagian dari template:
```
@section('content')
//isi section
@endsection

```