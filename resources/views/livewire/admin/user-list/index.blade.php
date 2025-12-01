<div class="wrap">
    <style>
        :root {
            --bg: #0f172a;;
            --card: #111827;
            --muted: #9ca3af;
            --accent: #7c3aed;
            --success: #10b981;
            --danger: #ef4444;
            --radius: 12px;
            --gap: 14px;
            font-family: "Inter", "Vazirmatn", "Segoe UI", Tahoma, sans-serif;
        }

        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body,
        .wrap {
            direction: rtl;
            color: #fff;
            background: var(--bg);
        }

        .wrap {
            width: 100%;
            max-width: 980px;
            background: linear-gradient(180deg, rgba(255, 255, 255, 0.02), rgba(255, 255, 255, 0.01));
            border-radius: 18px;
            padding: 20px;
            box-shadow: 0 6px 30px rgba(2, 6, 23, 0.6);
            border: 1px solid rgba(255, 255, 255, 0.03);
            margin: 20px auto;
        }

        header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 18px;
            flex-wrap: wrap;
            gap: 12px;
        }

        .logo {
            width: 48px;
            height: 48px;
            display: grid;
            place-items: center;
            border-radius: 10px;
            background: linear-gradient(135deg, var(--accent), #4f46e5);
            color: #fff;
            font-weight: 700;
            font-size: 18px;
        }

        h1 {
            font-size: 18px;
            margin: 0;
        }

        .search {
            display: flex;
            align-items: center;
            gap: 10px;
            background: rgba(255, 255, 255, 0.03);
            padding: 10px 14px;
            border-radius: 14px;
            border: 1px solid rgba(255, 255, 255, 0.05);
            transition: all 0.3s ease;
            box-shadow: inset 0 0 0 rgba(124, 58, 237, 0);
            width: 260px;
        }

        .search:focus-within {
            border-color: var(--accent);
            box-shadow: 0 0 14px rgba(124, 58, 237, 0.35),
            inset 0 0 8px rgba(124, 58, 237, 0.2);
            transform: translateY(-1px);
        }

        .search input {
            background: transparent;
            border: none;
            outline: none;
            color: #fff;
            font-size: 15px;
            width: 100%;
            caret-color: var(--accent);
        }

        .search input::placeholder {
            color: rgba(255, 255, 255, 0.4);
            transition: color 0.3s ease;
        }

        .search input:focus::placeholder {
            color: rgba(124, 58, 237, 0.4);
        }

        .search svg {
            color: var(--accent);
            opacity: 0.9;
            transition: transform 0.3s ease;
        }

        .search:focus-within svg {
            transform: rotate(-10deg) scale(1.1);
        }

        .card {
            background: linear-gradient(180deg, rgba(255, 255, 255, 0.01), rgba(255, 255, 255, 0.015));
            padding: 16px;
            border-radius: 12px;
            border: 1px solid rgba(255, 255, 255, 0.02);
        }

        table {
            width: 100%;
            border-collapse: collapse;
            font-size: 14px;
        }

        thead th {
            color: var(--muted);
            text-align: right;
            padding: 12px 8px;
            font-weight: 600;
            font-size: 13px;
            border-bottom: 1px solid rgba(255, 255, 255, 0.05);
        }

        tbody td {
            padding: 12px 8px;
            border-top: 1px solid rgba(255, 255, 255, 0.02);
            vertical-align: middle;
        }

        .user-cell {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .avatar {
            width: 36px;
            height: 36px;
            border-radius: 10px;
            display: grid;
            place-items: center;
            font-weight: 700;
            font-size: 14px;
        }

        .name {
            font-weight: 600;
        }

        .email {
            color: var(--muted);
            font-size: 13px;
        }
    </style>

    <header>
        <div style="display: flex; align-items: center; gap: 10px;">
            <div class="logo">S-F</div>
            <h1>لیست کاربران</h1>
        </div>

        <label class="search">
            <svg class="icon" width="18" height="18" viewBox="0 0 24 24" fill="none"
                 xmlns="http://www.w3.org/2000/svg">
                <path d="M21 21l-4.35-4.35" stroke="currentColor" stroke-width="1.6"
                      stroke-linecap="round" stroke-linejoin="round"/>
                <circle cx="11" cy="11" r="6" stroke="currentColor" stroke-width="1.6"
                        stroke-linecap="round" stroke-linejoin="round"/>
            </svg>

            <input type="search"
                   placeholder="جستجو بر اساس نام، ایمیل یا تلفن..."
                   wire:model.live="search" />
        </label>

    </header>

    <section class="card">
        <h2 style="margin: 0 0 8px 0; font-size: 14px; color: var(--muted)">کاربران</h2>

        <div style="overflow-x: auto;">
            <table>
                <thead>
                <tr>
                    <th>کاربر</th>
                    <th>ایمیل</th>
                    <th>شماره</th>
                    <th>آخرین فعالیت</th>
                </tr>
                </thead>
                <tbody>
                @foreach($users as $user)
                    <tr>
                        <td>
                            <div class="user-cell">

                                {{-- آواتار --}}
                                <div class="avatar"
                                     @if($user->picture)
                                         style="background-image:url('{{ asset($user->picture) }}');
                           background-size:cover;background-position:center;"
                                     @else
                                         style="background:linear-gradient(135deg,#6ee7b7,#34d399);color:#022c22"
                                    @endif
                                >
                                    {{-- اگر عکس نداشت مخفف نام --}}
                                    @unless($user->picture)
                                        {{ strtoupper(mb_substr($user->name, 0, 1)) }}
                                    @endunless
                                </div>

                                <span class="name">{{ $user->name ?? '---' }}</span>
                            </div>
                        </td>

                        <td><span class="email">{{ $user->email ?? '---' }}</span></td>

                        <td><span class="email">{{ $user->mobile ?? '---' }}</span></td>

                        <td>
                            {{ $user->updated_at
                                ? \Morilog\Jalali\Jalalian::fromCarbon($user->updated_at)->ago()
                                : '---'
                            }}
                        </td>

                    </tr>
                @endforeach


                </tbody>
            </table>
        </div>
    </section>
</div>

