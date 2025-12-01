<div>
    <style>
        /* Dark Neon Gaming Theme */
        :root {
            --bg: #090c10;
            --card: rgba(18, 25, 35, 0.85);
            --muted: #9aa4ae;
            --accent: #6ee7b7;
            --accent-2: #60a5fa;
            --accent-glow: #22d3ee;
            --danger: #fb7185;
            --glass: rgba(255, 255, 255, 0.05);
            --radius: 16px;
            --shadow: 0 8px 40px rgba(0, 0, 0, 0.75);

        }

        * {
            box-sizing: border-box;
            font-family: 'Vazir', sans-serif;
        }

        body {

            margin: 0;
            height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            background: radial-gradient(circle at 20% 30%, rgba(110, 231, 183, 0.1), transparent 50%),
            radial-gradient(circle at 80% 70%, rgba(96, 165, 250, 0.1), transparent 50%),
            linear-gradient(180deg, #0b0f13, #0f1720);
            color: #e6eef6;

            overflow: hidden;
        }

        body::before {
            content: "";
            position: absolute;
            inset: 0;
            background: linear-gradient(90deg, #6ee7b7, #60a5fa, #7c3aed, #fb7185, #6ee7b7);
            background-size: 400% 400%;
            animation: rgbFlow 20s ease infinite;
            mix-blend-mode: overlay;
            opacity: 0.25;
        }

        @keyframes rgbFlow {
            0% {
                background-position: 0% 50%;
            }
            50% {
                background-position: 100% 50%;
            }
            100% {
                background-position: 0% 50%;
            }
        }

        /* Card Styling */
        .card {
            width: 100%;
            max-width: 420px;
            background: var(--card);
            border: 1px solid rgba(255, 255, 255, 0.06);
            border-radius: var(--radius);
            padding: 34px 28px 40px;
            box-shadow: var(--shadow);
            backdrop-filter: blur(12px);
            position: relative;
            z-index: 3;
            animation: fadeIn 0.9s ease both;
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 12px;
            margin-bottom: 22px;
        }

        .logo {
            width: 50px;
            height: 50px;
            border-radius: 14px;
            background: linear-gradient(135deg, var(--accent), var(--accent-2));
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 700;
            color: #042027;
            font-size: 18px;
            box-shadow: 0 6px 20px rgba(96, 165, 250, 0.15);
        }

        h1 {
            font-size: 21px;
            margin: 0;
            font-weight: 600;
        }

        p.lead {
            margin: 4px 0 0;
            color: var(--muted);
            font-size: 13px;
        }

        form {
            margin-top: 20px;
        }

        label {
            display: block;
            font-size: 13px;
            color: var(--muted);
            margin-bottom: 8px;
        }

        .field {
            margin-bottom: 18px;
        }

        .input {
            width: 100%;
            padding: 12px 14px;
            border-radius: 12px;
            border: 1px solid rgba(255, 255, 255, 0.07);
            background: var(--glass);
            color: inherit;
            font-size: 14px;
            outline: none;
            transition: all .18s ease;
            box-shadow: inset 0 0 0 0 var(--accent);
        }

        .input:hover {
            border-color: rgba(255, 255, 255, 0.1);
        }

        .input:focus {
            border-color: var(--accent-glow);
            box-shadow: 0 0 10px rgba(110, 231, 183, 0.2), inset 0 0 0 1px var(--accent-glow);
            transform: translateY(-1px);
        }

        .password-wrap {
            position: relative;
        }

        .toggle-pw {
            position: absolute;
            top: 50%;
            transform: translateY(-50%);
            left: 10px;
            background: none;
            border: none;
            color: var(--muted);
            cursor: pointer;
            font-size: 13px;
            transition: color .15s;
        }

        .toggle-pw:hover {
            color: var(--accent);
        }

        .btn {
            width: 100%;
            padding: 13px;
            border-radius: 12px;
            border: none;
            background: linear-gradient(90deg, var(--accent), var(--accent-2));
            color: #042027;
            font-weight: 700;
            font-size: 15px;
            cursor: pointer;
            margin-top: 12px;
            box-shadow: 0 8px 30px rgba(96, 165, 250, 0.2);
            transition: all .15s ease-in-out;
        }

        .btn:hover {
            transform: translateY(-1px);
            box-shadow: 0 10px 40px rgba(96, 165, 250, 0.35);
        }

        .btn:active {
            transform: translateY(1px);
            opacity: 0.9;
        }

        .error {
            color: var(--danger);
            font-size: 13px;
            margin-top: 8px;
            opacity: 0.9;
        }

        .muted-center {
            color: var(--muted);
            font-size: 13px;
            text-align: center;
            margin-top: 14px;
        }

        @media (max-width: 740px) {
            .card {
                max-width: 90%;
                padding: 26px;
            }
        }
    </style>
    <main class="card" role="main" aria-labelledby="title">
        <header class="brand">
            <div class="logo">SF</div>
            <div style="flex:1">
                <h1 id="title">درود به پنل مدیریت خوش آمدید</h1>

            </div>
        </header>

        <form wire:submit.prevent="login" id="loginForm">
            <div class="field">
                <label for="email">ایمیل یا نام کاربری</label>
                <input id="email" name="email" type="text" class="input"
                       placeholder="name@example.com"
                       wire:model.defer="email"
                       autocomplete="username" required>
                @error('email')
                <div class="error">{{ $message }}</div> @enderror
            </div>

            <div class="field password-wrap">
                <label for="password">رمز عبور</label>
                <input id="password" name="password" type="password" class="input"
                       wire:model.defer="password"
                       autocomplete="current-password" required>
                @error('password')
                <div class="error">{{ $message }}</div> @enderror
            </div>

            <button wire:loading.remove class="btn" id="submitBtn" type="submit">ورود</button>
            <button wire:loading class="btn" id="submitBtn" type="submit">درحال برسی</button>
        </form>

    </main>
</div>
