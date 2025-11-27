<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Expense Tracker')</title>

    <!-- Tailwind -->
    <script src="https://cdn.tailwindcss.com"></script>

    <!-- Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">

    <style>
        * {
            font-family: "Poppins", sans-serif;
        }

        body {
            margin: 0;
            padding: 0;
            background: radial-gradient(circle at top, #0d1b2a, #000812);
            color: #e9fcff;
            min-height: 100vh;
            transition: background 0.35s ease, color 0.35s ease;
        }

        /* Glass Card */
        .glass-card {
            background: rgba(255, 255, 255, 0.05);
            border: 1px solid rgba(0, 255, 255, 0.12);
            backdrop-filter: blur(12px);
            border-radius: 22px;
            box-shadow: 0 0 40px rgba(0, 255, 255, 0.12);
        }

        /* Dark Mode */
        .dark {
            background: radial-gradient(circle at top, #02050b, #000000);
            color: #c7f7ff;
        }

        .toggle-btn {
            position: fixed;
            top: 20px;
            right: 20px;
            background: linear-gradient(to right, #00f5ff, #00ffa3);
            padding: 10px 22px;
            font-weight: 700;
            border-radius: 12px;
            color: #001;
            cursor: pointer;
            z-index: 50;
            transition: 0.2s;
            box-shadow: 0 0 12px rgba(0,255,255,0.3);
        }

        .toggle-btn:hover {
            transform: scale(1.05);
            opacity: 0.9;
        }
    </style>
</head>

<body>

    <!-- Dark Mode Button -->
    <button id="toggleDark" class="toggle-btn">🌙 Dark</button>

    <!-- Wrapper -->
    <div class="w-full max-w-[1000px] mx-auto py-12 px-6">
        @yield('content')
    </div>

    <script>
        const btn = document.getElementById('toggleDark');

        btn.addEventListener('click', () => {
            document.body.classList.toggle('dark');

            btn.textContent = document.body.classList.contains('dark')
                ? '☀️ Light'
                : '🌙 Dark';
        });
    </script>

</body>
</html>
