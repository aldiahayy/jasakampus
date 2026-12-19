<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'JasaKampus')</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="{{ asset('css/jk-motion.css') }}?v=3">
    <style>
        /* Latar statis ringan tanpa orb, blur, atau animasi idle */
        .jk-bg-stage.jk-stage-lite::before,
        .jk-bg-stage.jk-stage-lite::after {
            content: none;
            animation: none;
        }

        .jk-bg-stage.jk-stage-lite .jk-bg-dots {
            opacity: 0.55;
        }

        /* Wrapper penuh: selalu pas & tepat di tengah layar */
        .jk-auth-page {
            box-sizing: border-box;
            min-height: 100vh;
            min-height: 100dvh;
            width: 100%;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 32px 20px;
        }

        /* Lebar default proporsional di laptop & layar besar */
        .jk-auth-container {
            width: 100%;
            max-width: 480px;
            margin: 0 auto;
        }

        @media (min-width: 1440px) {
            .jk-auth-container {
                max-width: 520px;
            }
        }

        /* Card tunggal dengan proporsi lega & garis aksen tipis di atas */
        .jk-auth-card {
            position: relative;
            overflow: hidden;
            box-sizing: border-box;
            width: 100%;
            background: #ffffff;
            border: 1px solid rgba(122, 28, 51, 0.12);
            border-radius: 22px;
            padding: 36px 36px;
            box-shadow: 0 18px 40px -20px rgba(59, 11, 23, 0.22);
            transition:
                transform 0.26s cubic-bezier(0.22, 1, 0.36, 1),
                box-shadow 0.26s cubic-bezier(0.22, 1, 0.36, 1),
                border-color 0.2s ease;
        }

        .jk-auth-card::before {
            content: "";
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
            background: linear-gradient(90deg, var(--jk-maroon, #7a1c33), var(--jk-gold, #e8a838));
        }

        .jk-auth-card:hover {
            transform: translateY(-3px);
            border-color: rgba(122, 28, 51, 0.24);
            box-shadow: 0 24px 48px -20px rgba(59, 11, 23, 0.28);
        }

        /* Pengaman otomatis: netralkan sisa wrapper card lama (hilangkan double card) */
        .jk-auth-card>div.bg-white.border,
        .jk-auth-card>div.bg-white.rounded-2xl,
        .jk-auth-card>div.max-w-md.bg-white,
        .jk-auth-card>div.rounded-2xl.border {
            max-width: 100% !important;
            width: 100% !important;
            padding: 0 !important;
            margin: 0 !important;
            border: none !important;
            border-radius: 0 !important;
            box-shadow: none !important;
            background: transparent !important;
        }

        /* Skala input & tombol seragam di ke-5 halaman auth */
        .jk-auth-card .jk-input,
        .jk-auth-card .jk-select,
        .jk-auth-card input[type="text"],
        .jk-auth-card input[type="email"],
        .jk-auth-card input[type="password"],
        .jk-auth-card input[type="tel"],
        .jk-auth-card select {
            padding: 12px 16px;
            font-size: 15px;
            border-radius: 12px;
        }

        .jk-auth-card .jk-btn-primary,
        .jk-auth-card .jk-btn-outline,
        .jk-auth-card button[type="submit"] {
            padding: 12px 20px;
            font-size: 15px;
            border-radius: 12px;
        }

        @media (max-width: 480px) {
            .jk-auth-page {
                padding: 20px 14px;
            }

            .jk-auth-card {
                padding: 28px 20px;
                border-radius: 18px;
            }
        }
    </style>
    @stack('styles')
</head>

<body class="font-sans antialiased text-gray-800">

    {{-- Latar statis minimalis --}}
    <div class="jk-bg-stage jk-stage-lite" aria-hidden="true">
        <div class="jk-bg-dots"></div>
    </div>

    <main class="jk-auth-page relative z-10">
        {{-- jk-enter dipisah di pembungkus agar hover .jk-auth-card tetap jalan --}}
        <div class="jk-enter jk-auth-container">
            <div class="jk-auth-card">
                @yield('content')
            </div>
        </div>
    </main>

    <script>
        function jkTogglePassword(inputId, btn) {
            var input = document.getElementById(inputId);
            if (!input) return;
            var show = input.type === 'password';
            input.type = show ? 'text' : 'password';
            btn.textContent = show ? 'Sembunyikan' : 'Lihat';
        }
    </script>
    @stack('scripts')
</body>

</html>