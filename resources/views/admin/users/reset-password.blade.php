@extends('layouts.app')

@section('title', 'Reset Password')
@section('page-title', 'Reset Password User')

@section('content')
    <div class="page-header">
        <h1>Reset Password</h1>
        <p>Reset password untuk akun {{ $user->name }}</p>
    </div>

    <div class="card" style="max-width:500px">
        <div style="display:flex; align-items:center; gap:12px; margin-bottom:24px; padding:16px; background:var(--primary-light); border-radius:10px">
            <div class="user-avatar" style="width:40px; height:40px; background:var(--primary); border-radius:50%; display:flex; align-items:center; justify-content:center; color:white; font-weight:700; font-size:16px; flex-shrink:0">
                {{ strtoupper(substr($user->name, 0, 1)) }}
            </div>
            <div>
                <div style="font-weight:700; font-size:14px">{{ $user->name }}</div>
                <div style="font-size:12px; color:var(--text-muted)">{{ $user->email }}</div>
            </div>
        </div>

        <form method="POST" action="{{ route('admin.users.reset-password.update', $user->id) }}">
            @csrf
            <div class="form-group">
            <label class="form-label">Password Baru</label>
            <div style="position:relative">
                <input type="password" name="password" id="password" class="form-control"
                    placeholder="Minimal 6 karakter" required style="padding-right:42px">
                <button type="button" onclick="togglePass('password', 'icon1')"
                    style="position:absolute; right:14px; top:50%; transform:translateY(-50%); background:none; border:none; cursor:pointer; color:var(--text-muted); font-size:15px; padding:0">
                    <i class="bi bi-eye-fill" id="icon1"></i>
                </button>
            </div>
        </div>

        <div class="form-group">
            <label class="form-label">Konfirmasi Password Baru</label>
            <div style="position:relative">
                <input type="password" name="password_confirmation" id="password_confirmation" class="form-control"
                    placeholder="Ulangi password baru" required style="padding-right:42px">
                <button type="button" onclick="togglePass('password_confirmation', 'icon2')"
                    style="position:absolute; right:14px; top:50%; transform:translateY(-50%); background:none; border:none; cursor:pointer; color:var(--text-muted); font-size:15px; padding:0">
                    <i class="bi bi-eye-fill" id="icon2"></i>
                </button>
            </div>
        </div>
         <div style="display:flex; gap:10px; margin-top:8px">
            <button type="submit" class="btn btn-primary">
                <i class="bi bi-shield-lock-fill"></i> Reset Password
            </button>
            <a href="{{ route('admin.users.index') }}" class="btn btn-secondary">Batal</a>
        </div>
        </form>
    </div>

    @push('scripts')
    <script>
        function togglePass(inputId, iconId) {
            const input = document.getElementById(inputId);
            const icon  = document.getElementById(iconId);
            if (input.type === 'password') {
                input.type = 'text';
                icon.className = 'bi bi-eye-slash-fill';
            } else {
                input.type = 'password';
                icon.className = 'bi bi-eye-fill';
            }
        }
    </script>
    @endpush
@endsection