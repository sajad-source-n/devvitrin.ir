<div>
    <script src="{{asset('layouts/client/JavaScript/login.js')}}"></script>
    <form wire:submit.prevent="submit">
        <link href="https://fonts.googleapis.com/css2?family=Vazirmatn:wght@400;500;600;700&display=swap"
              rel="stylesheet">
        <style>
            :root {
                --primary: #ef4444;
                --primary-light: #f87171;
                --primary-gradient: linear-gradient(135deg, #ef4444, #f97316);
                --border: #f3d1d1;
                --text: #1f2937;
                --muted: #6b7280;
                --bg: #ffffff;
                --radius: 16px;
                --shadow: 0 8px 25px rgba(239, 68, 68, 0.1);
            }

            body {
                margin: 0;
                font-family: "Vazirmatn", sans-serif;
                background: linear-gradient(160deg, #fff1f2, #ffe4e6);
                display: flex;
                align-items: center;
                justify-content: center;
                min-height: 100vh;
                direction: rtl;
                user-select:none ;
            }

            .auth-box,
            .otp-container {
                background: var(--bg);
                border-radius: var(--radius);
                box-shadow: var(--shadow);
                width: 100%;
                max-width: 390px;
                padding: 38px 30px;
                border: 1px solid var(--border);
                animation: fadeIn 0.6s ease forwards;
            }

            h2 {
                text-align: center;
                margin-bottom: 28px;
                font-size: 26px;
                font-weight: 800;
                letter-spacing: 0.3px;
                background: var(--primary-gradient);
                -webkit-background-clip: text;
                -webkit-text-fill-color: transparent;
                position: relative;
                display: block;
                animation: slideDown 0.6s ease-out;
            }

            h2::after {
                content: "";
                position: absolute;
                bottom: -8px;
                left: 50%;
                transform: translateX(-50%);
                width: 60%;
                height: 3px;
                border-radius: 3px;
                background: var(--primary-gradient);
                animation: slideIn 0.9s ease forwards;
            }

            @keyframes slideIn {
                0% {
                    width: 0;
                    opacity: 0;
                }
                100% {
                    width: 60%;
                    opacity: 1;
                }
            }

            @keyframes slideDown {
                from {
                    opacity: 0;
                    transform: translateY(-10px);
                }
                to {
                    opacity: 1;
                    transform: translateY(0);
                }
            }

            label {
                font-size: 14px;
                color: var(--muted);
                display: block;
                margin-bottom: 6px;
            }

            input[type="text"] {
                width: 100%;
                padding: 12px 14px;
                border: 1px solid var(--border);
                border-radius: var(--radius);
                font-size: 15px;
                background: #fff7f7;
                outline: none;
                transition: all 0.25s ease;

                position: relative;
                right: -14px;
            }

            input[type="text"]:focus {
                border-color: var(--primary);
                background: #fff;
                box-shadow: 0 0 0 3px rgba(239, 68, 68, 0.15);
            }

            .btn {
                width: 100%;
                padding: 13px;
                background: var(--primary-gradient);
                color: #fff;
                border: none;
                border-radius: var(--radius);
                font-size: 15px;
                font-weight: 600;
                cursor: pointer;
                margin-top: 20px;
                transition: all 0.3s ease;
                box-shadow: 0 5px 18px rgba(239, 68, 68, 0.2);
            }

            .btn:hover {
                transform: translateY(-2px);
                box-shadow: 0 8px 25px rgba(239, 68, 68, 0.3);
            }

            .divider {
                text-align: center;
                margin: 24px 0;
                color: var(--muted);
                font-size: 13px;
                position: relative;
            }

            .divider::before,
            .divider::after {
                content: "";
                position: absolute;
                top: 50%;
                width: 40%;
                height: 1px;
                background: var(--border);
            }

            .divider::before {
                right: 0;
            }

            .divider::after {
                left: 0;
            }

            .google-btn {
                display: flex;
                align-items: center;
                justify-content: center;
                gap: 8px;
                padding: 12px;
                border: 1px solid var(--border);
                border-radius: var(--radius);
                cursor: pointer;
                background: #fff;
                color: var(--text);
                font-weight: 500;
                text-decoration: none;
                transition: all 0.3s ease;
            }

            .google-btn:hover {
                background: #fff7f7;
                box-shadow: 0 4px 16px rgba(239, 68, 68, 0.1);
            }

            .google-btn img {
                width: 20px;
                height: 20px;
            }

            /* OTP section */
            .otp-container {
                text-align: center;
                background: linear-gradient(160deg, #fffafa, #fff0f0);
            }

            .otp-container p {
                font-size: 14px;
                color: var(--muted);
                margin-bottom: 20px;
            }

            .otp-inputs {
                display: flex;
                justify-content: center;
                gap: 10px;
                margin: 18px 0 25px;
            }

            .otp-inputs input {

                width: 30px;
                height: 40px;
                font-size: 1.4rem;
                text-align: center;
                border-radius: 12px;
                border: 1px solid var(--border);
                background: #fff7f7;
                color: var(--text);
                transition: all 0.25s ease;
            }

            .otp-inputs input:focus {
                border-color: var(--primary);
                box-shadow: 0 0 10px rgba(239, 68, 68, 0.25);
                transform: scale(1.08);
            }

            .resend {
                font-size: 13px;
                color: var(--muted);
                position: relative;
                top: 10px;

            }

            .resend a {
                color: var(--primary);
                text-decoration: none;
                margin-right: 4px;
                font-weight: 500;
                transition: color 0.2s ease;
            }

            .resend a:hover {
                text-decoration: underline;
                color: #dc2626;
            }

            @media (max-width: 480px) {
                .auth-box, .otp-container {
                    max-width: 90%;
                    padding: 28px 22px;
                }

                .otp-inputs input {
                    width: 40px;
                    height: 48px;
                }

                h2 {
                    font-size: 22px;
                }
            }
        </style>

        @if ($step === 1)
            <div class="auth-box">

                <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css">

                <div class="login-header">
                    <i class="fa-solid fa-right-to-bracket login-icon"></i>
                    <h2>ثبت‌نام / ورود</h2>
                </div>

                <style>
                    .login-header {
                        text-align: center;
                        margin-bottom: 30px;
                        position: relative;
                    }

                    .login-icon {
                        font-size: 52px; /* بزرگ‌تر برای تعادل با عنوان */
                        color: #ef4444;
                        display: block;
                        margin: 0 auto 10px;
                        transition: all 0.35s ease;
                        filter: drop-shadow(0 3px 8px rgba(239, 68, 68, 0.35));
                    }

                    .login-icon:hover {
                        transform: scale(1.18) rotate(4deg);
                        color: #f97316;
                        filter: drop-shadow(0 5px 12px rgba(249, 115, 22, 0.4));
                    }

                    .login-header h2 {
                        font-family: "Vazirmatn", sans-serif;
                        font-size: 24px; /* کمی بزرگ‌تر و خواناتر */
                        color: #1f2937;
                        margin-top: 4px;
                        letter-spacing: -0.4px;
                        position: relative;
                        display: inline-block;
                        font-weight: 600;
                    }

                    .login-header h2::after {
                        content: '';
                        position: absolute;
                        bottom: -6px;
                        left: 50%;
                        transform: translateX(-50%);
                        width: 70%;
                        height: 3px;
                        background: linear-gradient(90deg, #ef4444, #f97316);
                        border-radius: 3px;
                        opacity: 0.9;
                    }
                </style>


                @if (session()->has('error'))
                    <div style="color:red; text-align:center; margin-bottom:10px;">
                        {{ session('error') }}
                    </div>
                @endif

                <label for="mobile">شماره موبایل</label>
                <input wire:model.defer="mobile" id="mobile" type="text" placeholder="0912xxxxxxx" dir="ltr">
                @error('mobile') <span style="color:red; font-size:13px;">{{ $message }}</span> @enderror

                <button type="submit" class="btn">ارسال کد تأیید</button>

                <div class="divider">یا</div>

                <a href="{{ route('gmail') }}" class="google-btn">
                    <img src="https://www.svgrepo.com/show/475656/google-color.svg" alt="Google">
                    ورود با گوگل
                </a>
            </div>
        @endif

        @if ($step === 2)
            <div class="otp-container" x-data="otpHandler(@entangle('otp'))" x-init="init()">
                <h2>تأیید شماره موبایل</h2>
                <p>کد ۶ رقمی ارسال‌شده به {{ $user->mobile }} را وارد کنید</p>

                <div class="otp-inputs" id="otp-inputs">
                    @foreach(range(0, 5) as $index)
                        <input
                            type="text"
                            maxlength="1"
                            inputmode="numeric"
                            class="otp-field"
                            x-model="otp[{{ $index }}]"
                            x-ref="otp{{ $index }}"
                            @keydown="handleKeydown($event, {{ $index }})"
                            @input="handleInput($event, {{ $index }})"
                            wire:key="otp-{{ $index }}"
                        >
                    @endforeach
                </div>

                @if (session()->has('error'))
                    <div style="color:red; text-align:center; margin-bottom:10px;">
                        {{ session('error') }}
                    </div>
                @endif

                <button type="submit" class="btn">تأیید</button>

                <div class="resend" x-data="otpTimer()" x-init="init()">
                    <template x-if="!expired">
                        <div>
                            <span>ارسال مجدد کد تا </span>
                            <span x-text="formattedTime" style="font-weight:600; color:#ef4444;"></span>
                        </div>
                    </template>

                    <template x-if="expired">
                        <div>
                            <span>کد دریافت نکردی؟</span>
                            <a wire:click="resendOtp" style="color:#ef4444; font-weight:600; cursor:pointer;">ارسال مجدد</a>
                        </div>
                    </template>
                </div>
            </div>



        @endif
    </form>
</div>
