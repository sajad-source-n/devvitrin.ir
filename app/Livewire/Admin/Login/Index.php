<?php

namespace App\Livewire\Admin\Login;

use Livewire\Component;
use App\Models\Admin;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;

class Index extends Component
{
    public string $email = '';
    public string $password = '';

    protected array $rules = [
        'email' => 'required|string',
        'password' => 'required|string|min:6',
    ];

    protected array $messages = [
        'email.required' => 'وارد کردن ایمیل، موبایل یا نام کاربری الزامی است.',
        'password.required' => 'رمز عبور الزامی است.',
        'password.min' => 'رمز عبور باید حداقل ۶ کاراکتر باشد.',
    ];

    public function login()
    {
        $this->validate();

        // یافتن ادمین بر اساس ایمیل یا موبایل یا نام کاربری
        $admin = Admin::where('email', $this->email)
            ->orWhere('mobile', $this->email)
            ->orWhere('name', $this->email)
            ->first();

        if (! $admin) {
            $this->addError('email', 'کاربری با این مشخصات یافت نشد.');
            return;
        }

        if (! Hash::check($this->password, $admin->password)) {
            $this->addError('password', 'رمز عبور اشتباه است.');
            return;
        }

        // لاگین با گارد admin
        Auth::guard('admin')->login($admin);

        // ایمن‌سازی سشن پس از لاگین
        session()->regenerate();

        return redirect()->route('dashboard');
    }

    public function render()
    {
        return view('livewire.admin.login.index')
            ->layout('layouts.admin.layouts');
    }
}
