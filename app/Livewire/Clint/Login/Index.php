<?php

namespace App\Livewire\Clint\Login; // اگر پوشه‌تان "Clint" هست نام را تغییر ندهید.

use Livewire\Component;
use App\Models\User;
use Laravel\Socialite\Facades\Socialite;
use App\Notifications\SendSmsNotification;
use Illuminate\Support\Facades\{Cache, Auth, Log, App};
use Illuminate\Support\Str;

class Index extends Component
{
    public int $step = 1;
    public string $mobile = '';
    public array $otp = ['', '', '', '', '', ''];
    public ?User $user = null;

    protected array $rules = [
        'mobile' => ['required', 'regex:/^09\d{9}$/'],
    ];

    protected array $messages = [
        'mobile.required' => 'شماره موبایل الزامی است.',
        'mobile.regex' => 'شماره موبایل معتبر نیست (باید با 09 شروع شود).',
    ];

    public function mount()
    {
        if (Auth::check()) {
            $this->redirect(route('home'), navigate: true);
        }
    }


    public function submit()
    {
        if ($this->step === 1) {
            $this->validate();

            // ایجاد یا بازیابی کاربر بر اساس موبایل
            $this->user = User::firstOrCreate(['mobile' => $this->mobile]);
            session(['mobile' => $this->mobile]);

            $otpCode = (string) rand(100000, 999999);
            Cache::put('otp_' . $this->user->mobile, $otpCode, now()->addMinutes(5));

            try {
                if (App::environment('local')) {
                    Log::info("OTP for {$this->user->mobile}: {$otpCode}");
                } else {
                    // ارسال پیامک
                    $this->user->notify(new SendSmsNotification($otpCode));
                }

                $this->step = 2;
                session()->flash('message', 'کد تأیید برای شما ارسال شد.');
            } catch (\Throwable $e) {
                Log::error('OTP send error: ' . $e->getMessage());
                session()->flash('error', 'خطا در ارسال پیامک: ' . $e->getMessage());
            }

        } elseif ($this->step === 2) {
            $this->verifyOtp();
        }
    }

    public function verifyOtp()
    {
        // اگر $this->user خالی است، تلاش کنیم از سشن بارگیری کنیم
        $this->user = $this->user ?? User::where('mobile', session('mobile'))->first();

        if (! $this->user) {
            session()->flash('error', 'کاربر یافت نشد.');
            $this->step = 1;
            return;
        }

        $entered = implode('', $this->otp);
        $stored = Cache::get('otp_' . $this->user->mobile);

        Log::info("OTP check for {$this->user->mobile} | entered={$entered} | stored={$stored}");

        if ($stored && hash_equals($stored, $entered)) {
            Cache::forget('otp_' . $this->user->mobile);

            $isNewUser = $this->user->wasRecentlyCreated ?? false;

            Auth::guard('web')->login($this->user);

            session()->regenerate();

            // در صورت نیاز می‌توان روی مسیر متفاوتی ریدایرکت کرد
            return redirect()->route('home');
        }

        $this->otp = ['', '', '', '', '', ''];
        session()->flash('error', 'کد وارد شده اشتباه است یا منقضی شده.');
    }

    public function resendOtp()
    {
        $this->user = $this->user ?? User::where('mobile', session('mobile'))->first();

        if (! $this->user) {
            session()->flash('error', 'کاربر یافت نشد.');
            return;
        }

        $otpCode = (string) rand(100000, 999999);
        Cache::put('otp_' . $this->user->mobile, $otpCode, now()->addMinutes(5));

        try {
            if (App::environment('local')) {
                Log::info("Resent OTP for {$this->user->mobile}: {$otpCode}");
            } else {
                $this->user->notify(new SendSmsNotification($otpCode));
            }

            session()->flash('message', 'کد جدید ارسال شد ✅');

            // Livewire 3: استفاده از dispatchBrowserEvent برای به‌صدا درآوردن JS
            $this->dispatchBrowserEvent('otp-resent');

        } catch (\Throwable $e) {
            Log::error('Resend OTP error: ' . $e->getMessage());
            session()->flash('error', 'خطا در ارسال پیامک: ' . $e->getMessage());
        }
    }

    public function updatedOtp($value, $index)
    {
        // وقتی همه خانه‌ها پر شدند، اعتبارسنجی را انجام بده
        if (collect($this->otp)->every(fn($digit) => $digit !== '')) {
            $this->verifyOtp();
        }
    }

    public function redirectToProvider()
    {
        // ساده‌تر: خود Socialite redirect را برمی‌گردانیم (امن و استاندارد)
        return Socialite::driver('google')->redirect();
    }
public function handleToProvider()
    {
        try {
            $googleUser = Socialite::driver('google')->user();

            $googleId = $googleUser->getId();
            $email = $googleUser->getEmail();
            $name = $googleUser->getName();
            $avatarUrl = $googleUser->getAvatar();

            if (! $email) {
                session()->flash('error', 'حساب گوگل شما ایمیل معتبری ندارد.');
                return redirect()->route('login');
            }

            // اول سعی کن بر اساس ایمیل کاربر را پیدا کنی
            $user = User::where('email', $email)->first();

            // در صورت نبودن کاربر با ایمیل، ممکن است کاربری با google_id موجود باشد
            if (! $user && $googleId) {
                $user = User::where('google_id', $googleId)->first();
            }

            if ($user) {
                $user->fill([
                    'name' => $name ?? $user->name,
                    'google_id' => $googleId,
                    'picture' => $avatarUrl ?? $user->picture,
                ]);

                if ($user->isDirty()) {
                    $user->save();
                }
            } else {
                $user = User::create([
                    'name' => $name ?? 'کاربر گوگل',
                    'email' => $email,
                    'google_id' => $googleId,
                    'picture' => $avatarUrl ?? null,
                    'mobile' => null,
                    'password' => bcrypt(Str::random(16)),
                ]);
            }

            // **اینجا با $user لاگین می‌کنیم، نه با $this->user**
            Auth::guard('web')->login($user);

            session()->regenerate();

            return redirect()->route('home');

        } catch (\Throwable $e) {
            Log::error('Google login failed: ' . $e->getMessage());
            session()->flash('error', 'ورود با گوگل با خطا مواجه شد.');
            return redirect()->route('login');
        }
    }


    public function render()
    {
        return view('livewire.clint.login.index')->layout('layouts.client.app');
    }
}
