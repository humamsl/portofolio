@extends('admin.layouts.app')
@section('title', 'Akun')

@section('content')
    <div class="grid gap-6 lg:grid-cols-2">
        <form method="POST" action="{{ route('admin.account.update') }}" class="card self-start">
            @csrf
            @method('PUT')
            <div class="card-head"><h2>Data login</h2></div>
            <div class="form-grid">
                @foreach ([['name', 'Nama', 'text', $user->name, 'name'], ['email', 'Email', 'email', $user->email, 'username'], ['account_password', 'Password saat ini', 'password', null, 'current-password']] as [$name, $label, $type, $value, $auto])
                    <div class="field">
                        <label class="label" for="{{ $name }}">{{ $label }}</label>
                        <input type="{{ $type }}" id="{{ $name }}" name="{{ $name }}" value="{{ $type === 'password' ? '' : old($name, $value) }}" class="input" autocomplete="{{ $auto }}" required>
                        @error($name, 'account')<p class="error">{{ $message }}</p>@enderror
                    </div>
                @endforeach
            </div>
            <div class="card-footer"><button class="btn btn-primary">Simpan akun</button></div>
        </form>

        <form method="POST" action="{{ route('admin.account.password') }}" class="card self-start">
            @csrf
            @method('PUT')
            <div class="card-head"><h2>Ganti password</h2></div>
            <div class="form-grid">
                @foreach ([['current_password', 'Password saat ini', 'current-password'], ['password', 'Password baru', 'new-password'], ['password_confirmation', 'Ulangi password baru', 'new-password']] as [$name, $label, $auto])
                    <div class="field">
                        <label class="label" for="{{ $name }}">{{ $label }}</label>
                        <input type="password" id="{{ $name }}" name="{{ $name }}" class="input" autocomplete="{{ $auto }}" required>
                        @error($name, 'password')<p class="error">{{ $message }}</p>@enderror
                    </div>
                @endforeach
                <p class="help">Minimal 10 karakter, mengandung huruf dan angka.</p>
            </div>
            <div class="card-footer"><button class="btn btn-primary">Ganti password</button></div>
        </form>
    </div>
@endsection
