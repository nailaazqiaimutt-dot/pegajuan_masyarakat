
@extends('layouts.masyarakat')

@section('content')

<div class="page-heading">
    <h1>Profil Saya</h1>
    <p>Kelola informasi akun dan data pribadi Anda.</p>
</div>

<div class="card" style="max-width: 800px; padding: 28px;">

    <div style="display:flex; align-items:center; gap:15px; margin-bottom:25px;">
        <div style="width:65px;height:65px;border-radius:50%;background:#dbeafe;color:#2563eb;display:flex;align-items:center;justify-content:center;font-size:26px;font-weight:bold;">
            {{ strtoupper(substr($user->name ?? 'U', 0, 1)) }}
        </div>

        <div>
            <h2 style="margin:0;">{{ $user->name }}</h2>
            <p style="margin:5px 0;color:#64748b;">
                {{ ucfirst($user->role ?? 'Masyarakat') }}
            </p>
        </div>
    </div>

    @if(session('success'))
        <div class="alert">
            {{ session('success') }}
        </div>
    @endif

    @if($errors->any())
        <div class="alert">
            @foreach($errors->all() as $error)
                <p>{{ $error }}</p>
            @endforeach
        </div>
    @endif

    <form action="{{ route('masyarakat.profil.update') }}" method="POST">
        @csrf
        @method('PUT')

        <div style="margin-bottom:18px;">
            <label>Nama Lengkap</label>
            <input type="text" name="name"
                value="{{ old('name', $user->name) }}"
                required
                style="width:100%;padding:12px;margin-top:8px;border:1px solid #ddd;border-radius:8px;">
        </div>

        <div style="margin-bottom:18px;">
            <label>Username</label>
            <input type="text"
                value="{{ $user->username }}"
                readonly
                style="width:100%;padding:12px;margin-top:8px;border:1px solid #ddd;border-radius:8px;background:#f3f4f6;">
        </div>

        <div style="margin-bottom:18px;">
            <label>Nomor HP</label>
            <input type="text" name="no_hp"
                value="{{ old('no_hp', $user->no_hp) }}"
                style="width:100%;padding:12px;margin-top:8px;border:1px solid #ddd;border-radius:8px;">
        </div>

        <div style="margin-bottom:22px;">
            <label>Alamat</label>
            <textarea name="alamat" rows="4"
                style="width:100%;padding:12px;margin-top:8px;border:1px solid #ddd;border-radius:8px;">{{ old('alamat', $user->alamat) }}</textarea>
        </div>

        <button type="submit"
            style="background:#2563eb;color:white;border:0;padding:12px 24px;border-radius:8px;cursor:pointer;">
            Simpan Perubahan
        </button>
    </form>
</div>

@endsection
