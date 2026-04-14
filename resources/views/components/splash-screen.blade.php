<div id="splash-screen" class="fixed inset-0 z-[9999] flex flex-col items-center justify-center transition-all duration-1000 ease-in-out bg-[#FAF7F2]">
    
    <div class="absolute top-[-10%] left-[-10%] w-72 h-72 bg-[#f59e0b]/10 rounded-full blur-3xl"></div>
    <div class="absolute bottom-[-10%] right-[-10%] w-72 h-72 bg-[#d97706]/10 rounded-full blur-3xl"></div>

    <div class="relative flex flex-col items-center">
        <div class="relative mb-10">
            <div class="absolute inset-0 rounded-3xl bg-[#f59e0b] animate-ping opacity-20"></div>
            
            <div class="relative w-28 h-28 md:w-32 md:h-32 bg-gradient-to-br from-[#2c1a0e] to-[#452c1e] rounded-[2.5rem] shadow-[0_20px_50px_rgba(44,26,14,0.3)] flex items-center justify-center overflow-hidden transform hover:scale-105 transition-transform duration-500">
                <i class="fas fa-couch text-[#f59e0b] text-5xl md:text-6xl animate-pulse"></i>
            </div>
        </div>

        <div class="text-center space-y-2 opacity-0 translate-y-4 transition-all duration-700 ease-out" id="splash-text">
            <h1 class="text-3xl md:text-4xl font-bold tracking-tight text-[#2c1a0e]">
                Loka<span class="text-[#f59e0b]">Furniture</span>
            </h1>
            <p class="text-[10px] font-bold uppercase tracking-[0.3em] text-[#8c6a4a]">
                Kenyamanan di Setiap Sudut
            </p>
        </div>

        <div class="mt-10 w-40 h-1 bg-[#eaddcf] rounded-full overflow-hidden shadow-inner">
            <div id="progress-bar" class="h-full bg-gradient-to-r from-[#f59e0b] to-[#d97706] transition-all duration-1000 ease-out" style="width: 0%"></div>
        </div>
        
        <p class="mt-4 text-[9px] font-medium text-[#8c6a4a]/60 italic animate-pulse" id="loading-msg">
            Menyiapkan katalog eksklusif...
        </p>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const splash = document.getElementById('splash-screen');
        const progressBar = document.getElementById('progress-bar');
        const splashText = document.getElementById('splash-text');
        
        // Mencegah scroll saat loading
        document.body.style.overflow = 'hidden';

        // Munculkan teks setelah logo
        setTimeout(() => {
            splashText.classList.remove('opacity-0', 'translate-y-4');
        }, 300);

        // Simulasi progress yang lebih smooth
        let width = 0;
        const interval = setInterval(() => {
            if (width >= 100) {
                clearInterval(interval);
            } else {
                width += Math.random() * 30;
                if(width > 100) width = 100;
                progressBar.style.width = width + '%';
            }
        }, 200);

        // Sembunyikan Splash Screen
        window.addEventListener('load', function() {
            setTimeout(() => {
                // Tahap 1: Fade out konten
                splash.style.opacity = '0';
                splash.style.transform = 'scale(1.1)'; // Efek zoom out saat hilang
                
                setTimeout(() => {
                    splash.style.display = 'none';
                    document.body.style.overflow = 'auto'; // Aktifkan scroll kembali
                }, 1000); 
            }, 1200); // Beri waktu user menikmati estetikanya
        });
    });
</script>

<style>
    /* Tambahan animasi custom jika diperlukan */
    @keyframes pulse-soft {
        0%, 100% { transform: scale(1); }
        50% { transform: scale(1.05); }
    }
    .animate-pulse-soft {
        animation: pulse-soft 3s infinite ease-in-out;
    }
</style>