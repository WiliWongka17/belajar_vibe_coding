<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>Portal Pengumuman</title>
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="bg-slate-900 text-white min-h-screen flex flex-col items-center justify-center p-4">
        <div class="max-w-4xl w-full text-center space-y-8">
            <h1 class="text-5xl font-bold bg-gradient-to-r from-blue-400 to-emerald-400 bg-clip-text text-transparent pb-2">
                Pengumuman Kelulusan 2026
            </h1>

            <!-- Countdown -->
            <div id="countdown" class="grid grid-cols-4 gap-4 text-2xl font-mono">
                <div class="bg-slate-800 p-4 rounded-xl shadow-lg border border-slate-700">
                    <span id="days">00</span>
                    <div class="text-xs uppercase text-slate-400">Hari</div>
                </div>
                <div class="bg-slate-800 p-4 rounded-xl shadow-lg border border-slate-700">
                    <span id="hours">00</span>
                    <div class="text-xs uppercase text-slate-400">Jam</div>
                </div>
                <div class="bg-slate-800 p-4 rounded-xl shadow-lg border border-slate-700">
                    <span id="minutes">00</span>
                    <div class="text-xs uppercase text-slate-400">Menit</div>
                </div>
                <div class="bg-slate-800 p-4 rounded-xl shadow-lg border border-slate-700">
                    <span id="seconds">00</span>
                    <div class="text-xs uppercase text-slate-400">Detik</div>
                </div>
            </div>

            <!-- Search Form -->
            <div id="search-section" class="hidden space-y-6">
                <form action="{{ route('search') }}" method="POST" class="flex gap-2 max-w-md mx-auto">
                    @csrf
                    <input type="text" name="nis" placeholder="Masukkan NIS" required
                        class="flex-1 bg-slate-800 border border-slate-700 rounded-lg px-4 py-2 focus:ring-2 focus:ring-blue-500 outline-none text-white">
                    <button type="submit" class="bg-blue-600 hover:bg-blue-700 px-6 py-2 rounded-lg font-semibold transition-colors">
                        Cari
                    </button>
                </form>

                @if(isset($searched))
                    <div class="bg-slate-800 p-8 rounded-2xl border border-slate-700 max-w-md mx-auto shadow-2xl">
                        @if($student)
                            <h2 class="text-3xl font-bold text-emerald-400 mb-2">Selamat!</h2>
                            <div class="h-px bg-slate-700 w-16 mx-auto mb-4"></div>
                            <p class="text-xl font-semibold">{{ $student->name }}</p>
                            <p class="text-slate-400 mb-6">{{ $student->class }}</p>
                            <div class="p-4 bg-emerald-900/40 text-emerald-400 rounded-xl font-black tracking-widest border border-emerald-500/30">
                                ANDA DINYATAKAN LULUS
                            </div>
                        @else
                            <div class="text-rose-500 mb-4">
                                <svg class="w-16 h-16 mx-auto" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path>
                                </svg>
                            </div>
                            <h2 class="text-2xl font-bold text-rose-400">Data Tidak Ditemukan</h2>
                            <p class="text-slate-400 mt-2">Pastikan NIS yang Anda masukkan sudah benar.</p>
                        @endif
                    </div>
                @endif
            </div>

            <div class="pt-20">
                <a href="{{ route('login') }}" class="text-slate-500 hover:text-blue-400 transition-colors text-sm font-medium flex items-center justify-center gap-2">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h7a3 3 0 013 3v1" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"></path></svg>
                    Login Admin
                </a>
            </div>
        </div>

        <script>
            const countdownDate = new Date("{{ $countdownDate }}").getTime();
            
            const x = setInterval(function() {
                const now = new Date().getTime();
                const distance = countdownDate - now;

                if (distance < 0) {
                    clearInterval(x);
                    document.getElementById("countdown").classList.add("hidden");
                    document.getElementById("search-section").classList.remove("hidden");
                } else {
                    const days = Math.floor(distance / (1000 * 60 * 60 * 24));
                    const hours = Math.floor((distance % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
                    const minutes = Math.floor((distance % (1000 * 60 * 60)) / (1000 * 60));
                    const seconds = Math.floor((distance % (1000 * 60)) / 1000);

                    document.getElementById("days").innerHTML = days.toString().padStart(2, '0');
                    document.getElementById("hours").innerHTML = hours.toString().padStart(2, '0');
                    document.getElementById("minutes").innerHTML = minutes.toString().padStart(2, '0');
                    document.getElementById("seconds").innerHTML = seconds.toString().padStart(2, '0');
                }
            }, 1000);

            @if(isset($searched))
                document.getElementById("countdown").classList.add("hidden");
                document.getElementById("search-section").classList.remove("hidden");
            @endif
        </script>
    </body>
</html>
