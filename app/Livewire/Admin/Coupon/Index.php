<?php

namespace App\Livewire\Admin\Coupon;

use App\Models\Coupons;
use Livewire\Component;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

class Index extends Component
{
    /** 🧩 متغیرهای فرم */
    public $code;
    public $type = 'percent';
    public $value;
    public $limit;
    public $min_purchase;
    public $expire_date;
    public $is_active = true;

    /** وضعیت کوپن‌ها */
    public $couponsStates = [];

    // قوانین اعتبارسنجی
    protected function rules()
    {
        return [
            'code' => [
                'required',
                'string',
                'min:3',
                'max:50',
                Rule::unique('coupons', 'code'),
            ],
            'value' => 'required|numeric|min:1|max:1000000',
            'limit' => 'required|integer|min:1|max:10000',
            'min_purchase' => 'nullable|numeric|min:0|max:100000000',
            'expire_date' => 'required|string',
        ];
    }

    protected $messages = [
        'code.required' => 'لطفاً کد تخفیف را وارد کنید.',
        'code.unique' => 'این کد قبلاً ثبت شده است.',
        'code.min' => 'کد تخفیف حداقل باید ۳ کاراکتر باشد.',
        'value.required' => 'مقدار تخفیف را وارد کنید.',
        'limit.required' => 'تعداد مجاز استفاده الزامی است.',
        'expire_date.required' => 'تاریخ انقضا را وارد کنید.',
    ];

    public function mount()
    {



        $this->couponsStates = Coupons::pluck('is_active', 'id')->toArray();
    }

    public function save()
    {
        $this->expire_date = $this->convertToEnglishNumbers($this->expire_date);
        $this->expire_date = str_replace('-', '/', $this->expire_date);

        if (!preg_match('/^(13|14)\d{2}\/(0[1-9]|1[0-2])\/(0[1-9]|[12]\d|3[01])$/', $this->expire_date)) {
            $this->addError('expire_date', 'فرمت تاریخ باید به صورت 1404/12/29 باشد.');
            return;
        }

        [$year, $month, $day] = explode('/', $this->expire_date);
        if ($year < 1300 || $year > 1500) {
            $this->addError('expire_date', 'سال وارد شده معتبر نیست.');
            return;
        }

        try {
            $gregorianDate = \Morilog\Jalali\Jalalian::fromFormat('Y/m/d', $this->expire_date)->toCarbon()->startOfDay();
        } catch (\Exception $e) {
            $this->addError('expire_date', 'تاریخ وارد شده معتبر نیست.');
            return;
        }

        if ($gregorianDate->isBefore(now()->startOfDay())) {
            $this->addError('expire_date', 'تاریخ انقضا باید امروز یا بعد از امروز باشد.');
            return;
        }

        $this->validate();

        $this->type = $this->value > 100 ? 'fixed' : 'percent';

        Coupons::create([
            'code'         => trim($this->code),
            'type'         => $this->type,
            'value'        => $this->value,
            'limit'        => $this->limit,
            'min_purchase' => $this->min_purchase ?: 0,
            'expires_at'   => $gregorianDate->toDateString(),
            'is_active'    => $this->is_active,
            'user_id'      => Auth::id() ?? 1,
        ]);

        // 🩵 بعد از ذخیره کوپن، آرایه‌ی وضعیت‌ها رو بروزرسانی کن
        $this->couponsStates = Coupons::pluck('is_active', 'id')->toArray();

        // پاک‌سازی فرم
        $this->reset(['code', 'value', 'limit', 'min_purchase', 'expire_date']);

        $this->dispatch('$refresh');
    }

    public function deleteCoupon($id)
    {
        // حذف کوپن در دیتابیس
        $coupon = \App\Models\Coupons::find($id);
        if ($coupon) {
            $coupon->delete();
        }

        // حذف از لیست فعلی بدون رفرش کل صفحه
        $this->coupons = \App\Models\Coupons::latest()->get();

        // حذف از state تا خطا نده
        unset($this->couponsStates[$id]);

        // نمایش نوتیف کوتاه (اختیاری)
        session()->flash('message', 'کد تخفیف با موفقیت حذف شد ✅');
    }

    /** تغییر وضعیت فعال/غیرفعال کوپن */
    public function toggleStatus($id)
    {
        $coupon = Coupons::find($id);
        if (!$coupon) return;

        $coupon->is_active = !$coupon->is_active;
        $coupon->save();

        $this->couponsStates[$id] = $coupon->is_active;
    }

    /** تبدیل اعداد فارسی به انگلیسی */
    private function convertToEnglishNumbers($string)
    {
        $persian = ['۰', '۱', '۲', '۳', '۴', '۵', '۶', '۷', '۸', '۹'];
        $arabic = ['٠', '١', '٢', '٣', '٤', '٥', '٦', '٧', '٨', '٩'];
        $english = range(0, 9);

        $string = str_replace($persian, $english, $string);
        return str_replace($arabic, $english, $string);
    }

    public function render()
    {
        $coupons = Coupons::latest()->get();
        return view('livewire.admin.coupon.index', compact('coupons'))
            ->layout('layouts.admin.app');
    }
}
