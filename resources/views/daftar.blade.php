@extends('layouts.app')

@section('content')
<div class="container py-4">
    <h1>Pendaftaran Kursus</h1>

    @foreach($errors->all() as $e)
        <div class="alert alert-danger">{{ $e }}</div>
    @endforeach

    <form action="{{ route('daftar.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        <select name="course_id" class="form-select mb-2" required>
            @foreach($courses as $c)
                <option value="{{ $c->id }}">{{ $c->code }} - {{ $c->title ?? $c->name }}</option>
            @endforeach
        </select>
        <input name="name" class="form-control mb-2" placeholder="Nama" value="{{ old('name') }}" required>
        <input type="email" name="email" class="form-control mb-2" placeholder="Email" value="{{ old('email') }}" required>
        <input name="username" class="form-control mb-2" placeholder="Username" value="{{ old('username') }}" required>
<input type="password" name="password" class="form-control mb-2" placeholder="Password (min. 8)" required>
<input type="password" name="password_confirmation" class="form-control mb-2" placeholder="Ulangi Password" required>
        <input name="phone" class="form-control mb-2" placeholder="No. HP" value="{{ old('phone') }}" required>
        <input type="file" name="photo" class="form-control mb-2" accept=".jpg,.jpeg,.png,.webp">
        <button class="btn btn-success">Daftar</button>
    </form>
</div>
@endsection