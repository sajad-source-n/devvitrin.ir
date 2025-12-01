<div class="container">

    <link rel="stylesheet" href="{{ asset('layouts/client/css/auth.css') }}">

    <style>
        :root {
            --red: #ff0033;
            --red-light: #ff4d4d;
            --red-dark: #d1001f;
            --border-red: rgba(255, 0, 0, 0.2);
            --shadow-red: rgba(255, 0, 0, 0.15);
            --radius: 1rem;
            --transition: all 0.3s ease;
            --font-main: "Vazirmatn", sans-serif;
        }


        /* ------------------- ساختار اصلی ------------------- */
        .container {
            display: flex;
            flex-wrap: wrap;
            gap: 2rem;
            justify-content: center;
            align-items: flex-start;
            width: 100%;
            max-width: 1100px;
            margin: 3rem auto;
            padding: 0 1rem;
        }

        /* ------------------- کارت‌ها ------------------- */
        .payment-section,
        .summary-section {
            background: #fff;
            border-radius: var(--radius);
            padding: 2rem;
            border: 1px solid var(--border-red);
            box-shadow: 0 4px 25px var(--shadow-red);
            transition: var(--transition);
            min-width: 320px;
        }


        .payment-section {
            width: 600px;
        }


        .summary-section {
            width: 30%;
        }


        .payment-section:hover,
        .summary-section:hover {
            box-shadow: 0 0 35px rgba(255, 0, 0, 0.25);
            transform: translateY(-3px);
        }

        /* ------------------- عناوین ------------------- */
        h2, h3 {
            color: var(--red-dark);
            text-align: center;
            text-shadow: 0 0 10px rgba(255, 0, 0, 0.25);
            margin-bottom: 1.5rem;
        }

        /* ------------------- دکمه‌ها ------------------- */
        .btn {
            width: 100%;
            background: linear-gradient(90deg, var(--red), var(--red-light));
            color: #fff;
            border: none;
            padding: 1rem;
            border-radius: 0.6rem;
            font-weight: bold;
            cursor: pointer;
            transition: var(--transition);
            font-size: 1rem;
            box-shadow: 0 0 15px rgba(255, 0, 0, 0.4);
        }

        .btn:hover {
            background: linear-gradient(90deg, #ff1a1a, var(--red-light));
            transform: scale(1.03);
            box-shadow: 0 0 25px rgba(255, 0, 0, 0.5);
        }

        /* ------------------- آدرس‌ها ------------------- */
        .address-list {
            display: flex;
            flex-direction: column;
            gap: 1rem;
            margin-bottom: 1.5rem;
        }

        .address-item {
            border: 1.5px solid rgba(200, 0, 0, 0.3);
            border-radius: 0.6rem;
            padding: 1rem;
            cursor: pointer;
            transition: var(--transition);
            background: #fff;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .address-item.active {
            border-color: var(--red);
            background: rgba(255, 235, 235, 0.6);
            box-shadow: 0 0 15px rgba(255, 0, 0, 0.3);
        }

        .edit-btn {
            background: #fff;
            border: 1px solid var(--red);
            color: var(--red);
            border-radius: 0.4rem;
            padding: 0.3rem 0.7rem;
            font-size: 0.85rem;
            cursor: pointer;
            transition: var(--transition);
        }

        .edit-btn:hover {
            background: var(--red);
            color: #fff;
        }

        .add-address-btn {
            background: transparent;
            color: var(--red-dark);
            border: 1.5px dashed var(--red);
            padding: 0.7rem 1rem;
            border-radius: 0.6rem;
            cursor: pointer;
            transition: var(--transition);
            font-weight: 600;
            margin-bottom: 1.5rem;
            font-size: 0.95rem;
        }

        .add-address-btn:hover {
            background: rgba(255, 0, 0, 0.05);
            box-shadow: 0 0 10px rgba(255, 0, 0, 0.25);
        }

        /* ------------------- صورت‌حساب ------------------- */
        .summary-list {
            list-style: none;
            padding: 0;
            margin: 0 0 1rem;
        }

        .summary-list li {
            display: flex;
            justify-content: space-between;
            padding: 0.6rem 0;
            border-bottom: 1px dashed rgba(255, 0, 0, 0.2);
            color: #444;
            font-size: 0.95rem;
        }

        .summary-total {
            text-align: center;
            font-size: 1.2rem;
            font-weight: bold;
            color: var(--red-dark);
            text-shadow: 0 0 10px rgba(255, 0, 0, 0.3);
            margin-top: 1.2rem;
        }

        /* ------------------- روش ارسال ------------------- */
        .shipping-list {
            display: flex;
            flex-direction: column;
            gap: 0.8rem;
            margin-top: 1.5rem;
        }

        .shipping-item {
            border: 1.5px solid rgba(200, 0, 0, 0.3);
            border-radius: 0.6rem;
            padding: 0.9rem;
            cursor: pointer;
            background: #fff;
            transition: var(--transition);
            font-size: 0.95rem;
        }

        .shipping-item.active {
            border-color: var(--red);
            background: rgba(255, 235, 235, 0.5);
            box-shadow: 0 0 15px rgba(255, 0, 0, 0.4);
        }

        /* ------------------- مودال ------------------- */
        .modal {
            display: none;
            position: fixed;
            inset: 0;
            background: rgba(0, 0, 0, 0.6);
            justify-content: center;
            align-items: center;
            z-index: 1000;
        }

        .modal.active {
            display: flex;
            animation: fadeIn 0.4s ease forwards;
        }

        .modal-content {
            background: rgba(255, 255, 255, 0.97);
            padding: 2rem;
            border-radius: var(--radius);
            width: 90%;
            max-width: 420px;
            box-shadow: 0 0 30px rgba(255, 0, 0, 0.3);
            backdrop-filter: blur(10px);
            animation: slideUp 0.4s ease;
        }

        .close-modal {
            background: transparent;
            border: none;
            color: var(--red);
            font-size: 1.6rem;
            cursor: pointer;
            float: left;
            transition: var(--transition);
        }

        .close-modal:hover {
            transform: rotate(90deg);
            color: var(--red-light);
        }

        /* ------------------- فرم ------------------- */
        .form-group {
            margin-bottom: 1.2rem;
        }

        label {
            display: block;
            margin-bottom: 0.4rem;
            color: var(--red-dark);
            font-weight: 600;
            font-size: 0.95rem;
        }

        input[type="text"] {
            width: 100%;
            padding: 0.8rem;
            border-radius: 0.5rem;
            border: 1.5px solid rgba(200, 0, 0, 0.3);
            font-size: 1rem;
            transition: var(--transition);
        }

        input[type="text"]:focus {
            border-color: var(--red);
            box-shadow: 0 0 10px rgba(255, 0, 0, 0.3);
            outline: none;
        }

        /* ------------------- انیمیشن‌ها ------------------- */
        @keyframes fadeIn {
            from {
                opacity: 0;
            }
            to {
                opacity: 1;
            }
        }

        @keyframes slideUp {
            from {
                transform: translateY(40px);
                opacity: 0;
            }
            to {
                transform: translateY(0);
                opacity: 1;
            }
        }

        /* ------------------- واکنش‌گرا ------------------- */
        @media (max-width: 768px) {
            .container {
                flex-direction: column;
                gap: 1.5rem;
                padding: 1rem;
            }

            .payment-section,
            .summary-section {
                width: 100%;
                min-width: auto;
            }

            .btn {
                font-size: 0.95rem;
            }
        }
    </style>


    <livewire:clint.invoice.payment-form.index/>


    <livewire:clint.invoice.invoice-form.index/>


    <livewire:clint.home.support/>


</div>
