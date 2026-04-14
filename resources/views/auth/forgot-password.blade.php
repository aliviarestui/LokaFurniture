<x-guest-layout>
<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

<style>
    /* Gunakan CSS yang sama dengan login.blade.php */
    body { font-family: 'Plus Jakarta Sans', sans-serif; background: #fff8f0; }
    .page-wrapper { max-width: 480px; margin: 0 auto; padding: 52px 24px; min-height: 100vh; display: flex; flex-direction: column; justify-content: center; }
    .brand { display: flex; align-items: center; gap: 14px; margin-bottom: 44px; }
    .brand-icon { width: 52px; height: 52px; background: linear-gradient(135deg, #f59e0b, #d97706); border-radius: 16px; display: flex; align-items: center; justify-content: center; box-shadow: 0 8px 24px rgba(245,158,11,0.35); }
    .brand-icon i { font-size: 22px; color: white; }
    .page-title { margin-bottom: 32px; }
    .page-title h2 { font-size: 28px; font-weight: 800; color: #1a0e00; }
    .page-title p { font-size: 14px; color: #7a5a3a; margin-top: 8px; line-height: 1.6; }
    
    .form-group { margin-bottom: 18px; }
    .form-group label { display: block; font-size: 12px; font-weight: 700; color: #4a2e0e; margin-bottom: 7px; text-transform: uppercase; }
    .input-wrapper { position: relative; }
    .input-wrapper i { position: absolute; left: 15px; top: 50%; transform: translateY(-50%); color: #c49050; }
    .input-wrapper input { width: 100%; padding: 13px 14px 13px 44px; border: 1.5px solid #f0dcc8; border-radius: 14px; }
    
    .btn-submit { width: 100%; padding: 15px; background: linear-gradient(135deg, #f59e0b, #d97706); border: none; border-radius: 16px; color: white; font-weight: 800; cursor: pointer; margin-top: 20px; }
    .back-link { display: block; text-align: center; margin-top: 24px; font-size: 13px; color: #d97706; text-decoration: none; font-weight: 700; }
</style>

<div class="page-wrapper">
    <div class="brand">
        <div class="brand-icon"><i class="fas fa-couch"></i></div>
        <div class="brand-text">
            <h1 style="font-size: 20px; font-weight: 800;">LokaFurniture</h1>
        </div>
    </div>

    <div class="page-title">
        <h2>Atur Ulang <span>Password</span> 🔑</h2>
        <p>Jangan khawatir! Masukkan email Anda dan kami akan mengirimkan instruksi pemulihan.</p>
    </div>

    @if(session('status'))
        <div style="background: #ecfdf5; border: 1px solid #10b981; color: #065f46; padding: 12px; border-radius: 12px; margin-bottom: 20px; font-size: 13px;">
            {{ session('status') }}
        </div>
    @endif

    <form method="POST" action="{{ route('password.email') }}">
        @csrf

        <div class="form-group">
            <label for="email">Alamat Email</label>
            <div class="input-wrapper">
                <i class="fas fa-envelope"></i>
                <input type="email" id="email" name="email" value="{{ old('email') }}" placeholder="nama@email.com" required autofocus>
            </div>
            @error('email')
                <p style="color: #dc2626; font-size: 11px; margin-top: 5px;">{{ $message }}</p>
            @enderror
        </div>

        <button type="submit" class="btn-submit">
            KIRIM LINK PEMULIHAN
        </button>

        <a href="{{ route('login') }}" class="back-link">
            <i class="fas fa-arrow-left"></i> Kembali ke Login
        </a>
    </form>
</div>
</x-guest-layout>