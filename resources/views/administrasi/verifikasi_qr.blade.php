<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Validasi Surat Tugas LPPM AMIK Taruna</title>
    <link rel="icon" type="image/png" href="{{ asset('img/lppmlogo.png') }}">
    <link rel="shortcut icon" href="{{ asset('favicon.ico') }}">
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background: radial-gradient(circle at top right, #f8fafc, #eff6ff);
        }
        .main-card {
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.04), 0 0 0 1px rgba(0, 0, 0, 0.01);
        }
        .logo-container {
            filter: drop-shadow(0 4px 6px rgba(0,0,0,0.05));
        }
    </style>
</head>
<body class="antialiased text-slate-800">

<div class="max-w-xl mx-auto min-h-screen flex flex-col justify-center p-6 py-12">

    <div class="flex flex-col items-center mb-10">
        <div class="bg-white p-4 rounded-[2rem] shadow-xl shadow-blue-100/50 mb-4 border border-slate-50 logo-container">
            <img src="{{ asset('img/lppmlogo.png') }}" alt="Logo LPPM AMIK Taruna" class="h-16 w-auto object-contain">
        </div>
        <div class="text-center">
            <h2 class="text-[10px] font-extrabold uppercase tracking-[0.4em] text-slate-400">LPPM AMIK Taruna</h2>
            <p class="text-[9px] text-blue-500 font-bold uppercase mt-1 tracking-widest">Verification Gateway</p>
        </div>
    </div>

    <div class="main-card bg-white rounded-[3rem] overflow-hidden border border-white">

        <div class="p-8 pb-6 text-center border-b border-slate-50">
            <div class="flex justify-center mb-4">
                <div class="bg-emerald-50 text-emerald-700 px-5 py-2 rounded-full border border-emerald-100 flex items-center space-x-2">
                    <span class="relative flex h-2 w-2">
                        <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-emerald-400 opacity-75"></span>
                        <span class="relative inline-flex rounded-full h-2 w-2 bg-emerald-500"></span>
                    </span>
                    <span class="text-[10px] font-black uppercase tracking-[0.2em]">Dokumen Terverifikasi</span>
                </div>
            </div>
            <h1 class="text-2xl font-extrabold text-slate-950 tracking-tight leading-tight">Validasi Dokumen Digital</h1>
            <p class="text-xs text-slate-400 mt-2 font-medium tracking-wide">Sistem Informasi LPPM AMIK Taruna Probolinggo</p>
        </div>

        <div class="p-8 space-y-8">

            <div class="grid grid-cols-2 gap-px bg-slate-100 rounded-2xl overflow-hidden border border-slate-100 shadow-inner">
                <div class="bg-white p-5 space-y-1">
                    <p class="text-[9px] font-bold text-slate-400 uppercase tracking-widest">Nomor Surat</p>
                    <p class="text-xs font-bold text-slate-900 break-all leading-tight">{{ $proposal->nomor_surat_tugas }}</p>
                </div>
                <div class="bg-white p-5 space-y-1">
                    <p class="text-[9px] font-bold text-slate-400 uppercase tracking-widest">Tanggal Validasi</p>
                    <p class="text-xs font-bold text-slate-800 leading-tight">{{ $proposal->updated_at->isoFormat('D MMMM Y') }}</p>
                </div>
            </div>

            <div class="space-y-6">
                <div class="text-center group">
                    <p class="text-[10px] font-bold text-slate-400 uppercase tracking-[0.2em] mb-3">Diberikan Kepada</p>
                    <div class="flex flex-col items-center">
                        <div class="w-12 h-12 rounded-full bg-slate-900 text-white flex items-center justify-center font-bold text-xl mb-3 shadow-lg">
                            {{ substr($proposal->user->name, 0, 1) }}
                        </div>
                        <h3 class="text-xl font-extrabold text-slate-950 leading-tight tracking-tight">
                            {{ $proposal->user->name }}
                        </h3>
                    </div>
                </div>

                <div class="relative group">
                    <p class="text-[10px] font-bold text-slate-400 uppercase tracking-[0.2em] mb-2 text-center">Judul Kegiatan</p>
                    <div class="bg-slate-50/50 p-6 rounded-2xl border border-slate-100 shadow-inner text-center">
                        <p class="text-slate-600 leading-relaxed font-semibold italic text-sm">
                            "{{ $proposal->judul }}"
                        </p>
                    </div>
                </div>

                <div class="flex justify-center">
                    <span class="px-4 py-1.5 bg-blue-50 text-blue-600 rounded-xl text-[10px] font-black uppercase tracking-widest border border-blue-100">
                        {{ $proposal->jenis }}
                    </span>
                </div>
            </div>

            <div class="mt-10 p-6 bg-slate-950 rounded-[2rem] text-slate-100 relative overflow-hidden">
                <i class="fas fa-shield-check absolute -right-6 -bottom-6 text-7xl text-slate-800 opacity-40"></i>

                <div class="relative z-10 text-center">
                    <p class="text-[10px] font-bold text-slate-400 uppercase tracking-[0.2em] mb-4">Pengesah Dokumen</p>
                    <div class="space-y-1">
                        <p class="text-base font-bold text-white">{{ $proposal->nama_penandatangan }}</p>
                        <p class="text-[11px] text-slate-400 font-medium">NUPTK. {{ $proposal->nidn_penandatangan }}</p>
                    </div>

                    <div class="mt-6 flex items-center justify-center space-x-2 text-emerald-400 text-[10px] font-mono italic">
                        <i class="fas fa-fingerprint text-sm"></i>
                        <span class="tracking-tighter uppercase">E-Signature Secured & Verified</span>
                    </div>
                </div>
            </div>
        </div>

        <div class="bg-slate-50/80 p-6 text-center border-t border-slate-100">
            <p class="text-[10px] text-slate-400 font-bold leading-relaxed uppercase tracking-widest italic">
                Authenticity Guarantee System <br>
                &copy; {{ date('Y') }} AMIK Taruna Probolinggo
            </p>
        </div>
    </div>

    <div class="mt-10 text-center">
        <a href="https://amiktaruna.ac.id" class="text-slate-400 hover:text-blue-600 transition-all text-xs font-bold uppercase tracking-widest flex items-center justify-center group">
            <i class="fas fa-globe mr-2 group-hover:rotate-12 transition-transform"></i> Website Kampus
        </a>
    </div>
</div>

</body>
</html>
