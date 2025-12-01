<div class="page-container">

    <div class="card">
        @if (session()->has('admin_password'))

            <style>
                .admin-box {
                    background: #e6f0ff;
                    border: 1px solid #bcd4ff;
                    padding: 20px;
                    border-radius: 18px;
                    margin-bottom: 20px;
                    position: relative;
                    overflow: hidden;
                    box-shadow: 0 4px 12px rgba(0,0,0,0.1);
                    animation: boxFade 0.6s ease;
                }

                @keyframes boxFade {
                    from { opacity: 0; transform: translateY(10px); }
                    to   { opacity: 1; transform: translateY(0); }
                }

                .admin-box-bg {
                    position: absolute;
                    inset: 0;
                    background: linear-gradient(135deg, #dcebff, #f0f6ff);
                    opacity: 0.5;
                    animation: bgPulse 3s infinite alternate;
                }

                @keyframes bgPulse {
                    from { opacity: 0.35; }
                    to   { opacity: 0.65; }
                }

                .admin-title {
                    font-size: 20px;
                    font-weight: bold;
                    color: #0d47a1;
                    margin-bottom: 10px;
                    display: flex;
                    align-items: center;
                    gap: 8px;
                }

                .admin-info {
                    color: #0d3c8b;
                    font-size: 15px;
                    line-height: 1.9;
                    position: relative;
                    z-index: 2;
                }

                .admin-password {
                    background: white;
                    border: 1px solid #bcd4ff;
                    padding: 3px 8px;
                    border-radius: 8px;
                    cursor: pointer;
                    display: inline-block;
                    transition: 0.2s;
                }
                .admin-password:hover {
                    background: #f6f9ff;
                }

                .copy-btn {
                    background: #1e63d3;
                    color: white;
                    border: none;
                    padding: 8px 15px;
                    border-radius: 10px;
                    cursor: pointer;
                    font-size: 14px;
                    margin-top: 12px;
                    transition: 0.2s;
                    box-shadow: 0 3px 10px rgba(0,0,0,0.15);
                }
                .copy-btn:hover {
                    background: #0f4cb5;
                }
                .copy-btn:active {
                    transform: scale(0.96);
                }

                .copy-msg {
                    color: green;
                    font-size: 14px;
                    margin-top: 8px;
                    opacity: 0;
                    transition: opacity 0.3s ease;
                }
                .copy-msg.show {
                    opacity: 1;
                }
            </style>

            <div
                class="admin-box"
                x-data="{
        copied:false,
        copyAll() {
            const data = `نام: {{ session('admin_password.name') }}
ایمیل: {{ session('admin_password.email') }}
پسورد: {{ session('admin_password.password') }}`;
            navigator.clipboard.writeText(data);
            this.copied = true;
            setTimeout(() => this.copied = false, 2000);
        }
    }"
            >
                <div class="admin-box-bg"></div>

                <div class="admin-title">
                    ادمین جدید ساخته شد
                </div>

                <div class="admin-info">
                    <div><strong>نام:</strong> {{ session('admin_password.name') }}</div>
                    <div><strong>ایمیل:</strong> {{ session('admin_password.email') }}</div>

                    <div style="margin-top:10px;">
                        <strong>پسورد:</strong>
                        <span class="admin-password">
                {{ session('admin_password.password') }}
            </span>
                    </div>

                    <button class="copy-btn" @click="copyAll()">
                        کپی تمام اطلاعات
                    </button>

                    <div class="copy-msg" :class="copied ? 'show' : ''">
                        ✔ همه اطلاعات کپی شد!
                    </div>
                </div>
            </div>

        @endif



        <h1 class="title">افزودن ادمین</h1>

        <form wire:submit.prevent="submit">

            {{-- نام و ایمیل --}}
            <div class="form-grid">

                <div class="form-group">
                    <label>نام</label>
                    <input type="text" wire:model.defer="name">
                    @error('name') <small style="color:#dd4b4e " class="te xt-red">{{ $message }}</small> @enderror
                </div>

                <div class="form-group">
                    <label>ایمیل</label>
                    <input type="email" wire:model.defer="email">
                    @error('email') <small style="color:#dd4b4e " class="t ext-red">{{ $message }}</small> @enderror
                </div>

            </div>


            {{-- انتخاب نقش (Role) --}}
            <div class="form-group">
                <label>انتخاب نقش</label>

                <select wire:model.defer="role_selected">


                <option value="">یک نقش انتخاب کنید...</option>
                    @foreach($roles as $role)
                        <option value="{{ $role->name }}">{{ $role->name }}</option>
                    @endforeach
                </select>

                @error('role_selected')
                 <small style="color:#dd4b4e " class="text-red">{{ $message }}</small>
                @enderror
            </div>


            {{-- انتخاب دسترسی‌ها (Permissions) --}}
            <div class="form-group">
                <label>انتخاب دسترسی‌ها</label>

                <select wire:model.defer="permissions_selected" multiple>

                @foreach($permissions as $permission)
                        <option value="{{ $permission->name }}">{{ $permission->name }}</option>
                    @endforeach
                </select>

                @error('permissions_selected')
                 <small style="color:#dd4b4e " class="text-red">{{ $message }}</small>
                @enderror
            </div>

            <button class="btn-primary" type="submit">افزودن ادمین</button>
        </form>
    </div>


    {{-- اگر مودال فعال بود --}}
    @if($showRolesModal)
        <div class="modal-backdrop">

            <div class="modal-box">

                {{-- اسم کاربر --}}
                <p class="user-name">نام کاربر: {{ $selected_admin->name ?? '---' }}</p>



                @error('selected_admin_roles')  <small style="color:#dd4b4e #dd4b4e" class="text-red">{{ $message }}</small> @enderror

                <hr>

                {{-- دسترسی‌ها --}}
                <label>دسترسی‌های کاربر</label>
                <ul class="roles-list">
                    @forelse($selected_admin_permissions as $p)
                        <li class="role-item system">{{ $p }}</li>
                    @empty
                        <li class="role-item" style="color:#f87171;">بدون دسترسی</li>
                    @endforelse
                </ul>

                <button wire:click="$set('showRolesModal', false)" class="btn-close">بستن</button>

            </div>
        </div>
    @endif


    {{-- لیست ادمین‌ها --}}
    <div class="card">
        <h2 class="title">لیست ادمین‌ها</h2>

        <table class="table">
            <thead>
            <tr>
                <th>نام</th>
                <th>ایمیل</th>
                <th>اقدامات</th>

            </tr>
            </thead>

            <tbody>
            @forelse($admins as $admin)
                <tr>
                    <td>{{ $admin->name }}</td>
                    <td>{{ $admin->email }}</td>
                    <td>
                        <button
                            wire:click="delete({{ $admin->id }})"
                            class="btn-delete"
                        >
                            حذف
                        </button>
                    </td>

                    <td>
                        <button wire:click="openRolesModal({{ $admin->id }})"
                                class="btn-primary" style="padding:6px 10px; font-size:13px;">
                            مدیریت
                        </button>
                    </td>
                </tr>

            @empty
                <tr>
                    <td colspan="4" class="text-center" style="padding:20px">
                        هیچ ادمینی ثبت نشده است
                    </td>
                </tr>
            @endforelse
            </tbody>
        </table>
    </div>



<style>
    .roles-list {
        max-height: 220px;
        overflow-y: auto;
        padding-right: 6px;
    }

    .roles-list::-webkit-scrollbar {
        width: 6px;
    }

    .roles-list::-webkit-scrollbar-thumb {
        background: #d1d5db;
        border-radius: 4px;
    }

    .roles-list::-webkit-scrollbar-thumb:hover {
        background: #9ca3af;
    }

    body {
        background: #0f172a;
        font-family: "IRANSans", sans-serif;
        padding: 40px;
        color: #e5e7eb;
        min-height: 100vh;
        display: flex;
        justify-content: center;
    }

    .page-container {
        width: 100%;
        max-width: 1500px;
        display: grid;
        gap: 30px;
        grid-template-columns: 1fr 1fr;
    }

    .card {
        background: #111827;
        border: 1px solid rgba(255, 255, 255, 0.08);
        border-radius: 22px;
        padding: 35px;
        backdrop-filter: blur(16px);
        box-shadow: 0 12px 45px rgba(0, 0, 0, 0.55);
    }

    .title {
        margin-bottom: 25px;
        font-size: 22px;
        font-weight: bold;
        color: #f1f5f9;
    }

    .form-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 20px;
        margin-bottom: 20px;
    }

    label { font-size: 14px; margin-bottom: 6px; color: #cbd5e1; }
    input, select {
        width: 100%;
        padding: 12px;
        border-radius: 14px;
        background: rgba(255,255,255,0.06);
        border: 1px solid rgba(255,255,255,0.12);
        color: #e5e7eb;
    }

    select[multiple] { height:150px; padding:10px; }

    .btn-primary {
        width: 100%;
        padding: 14px;
        margin-top: 12px;
        background: #3b82f6;
        color: white;
        border-radius: 14px;
    }

    .table { width: 100%; margin-top: 15px; border-collapse: collapse;}
    .table th, .table td {
        padding: 12px 10px;
        border-bottom: 1px solid rgba(255,255,255,0.08);
    }/* استایل حرفه‌ای برای سلکت multiple */
    .permissions-select {
        width: 100%;
        height: 170px;
        padding: 12px;
        border-radius: 14px;
        background: rgba(255,255,255,0.05);
        border: 1px solid rgba(255,255,255,0.12);
        color: #e2e8f0;
        font-size: 14px;
        outline: none;
        cursor: pointer;
        transition: .2s;
        box-shadow: inset 0 0 10px rgba(0,0,0,0.35);
    }

    /* هنگام فوکوس (کلیک) */
    .permissions-select:focus {
        border-color: #3b82f6;
        box-shadow: 0 0 8px rgba(59,130,246,0.45);
    }

    /* آیتم‌های سلکت */
    .permissions-select option {
        background: #1e293b;
        color: #cbd5e1;
        padding: 8px;
        border-radius: 6px;
        margin: 2px 0;
        cursor: pointer;
    }

    /* آیتم انتخاب شده */
    .permissions-select option:checked {
        background: #3b82f6 !important;
        color: #ffffff !important;
    }

    /* اسکرول زیبا */
    .permissions-select::-webkit-scrollbar {
        width: 6px;
    }

    .permissions-select::-webkit-scrollbar-thumb {
        background: rgba(255,255,255,0.18);
        border-radius: 6px;
    }

    .permissions-select::-webkit-scrollbar-thumb:hover {
        background: rgba(255,255,255,0.28);
    }

</style>
<style>
    .modal-backdrop {
        position: fixed;
        top: 0; left: 0; right:0; bottom:0;
        background: rgba(0,0,0,0.65);
        display: flex;
        align-items: center;
        justify-content: center;
        z-index: 999;
        backdrop-filter: blur(4px);
    }

    .modal-box {
        background: #1e293b; /* دارک آبی */
        padding: 25px;
        border-radius: 16px;
        width: 380px;
        color: #e2e8f0; /* متن روشن */
        box-shadow: 0 8px 35px rgba(0,0,0,0.6);
        border: 1px solid rgba(255,255,255,0.08);
    }

    .modal-title {
        font-size: 20px;
        font-weight: bold;
        margin-bottom: 15px;
        color: #f1f5f9;
        text-align: center;
    }

    .roles-list {
        margin-top: 10px;
        padding: 0;
        list-style: none;
    }

    .role-item {
        background: #0f172a;
        border: 1px solid rgba(255,255,255,0.08);
        padding: 8px 12px;
        font-size: 14px;
        border-radius: 10px;
        margin-bottom: 6px;
        color: #cbd5e1;
    }

    .role-item.system {
        background: rgba(255,255,255,0.05);
        border: 1px solid rgba(255,255,255,0.1);
        color: #e2e8f0;
    }

    .btn-close {
        margin-top: 18px;
        width: 100%;
        background: #ef4444;
        color: white;
        padding: 10px 16px;
        font-size: 15px;
        border-radius: 12px;
        font-weight: bold;
        transition: .2s;
    }

    .btn-close:hover {
        background: #dc2626;
    }

    hr {
        border: none;
        height: 1px;
        background: rgba(255,255,255,0.1);
        margin: 20px 0;
    }
</style>
</div>
