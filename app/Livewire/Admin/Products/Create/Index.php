<?php

namespace App\Livewire\Admin\Products\Create;

use App\Models\Category;
use App\Models\Seller;
use App\Models\ProductImage;
use App\Traits\Making;
use Livewire\Component;
use Livewire\WithFileUploads;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\DB;
use App\Repositories\Contracts\ProductCRepositoryInterface;

class Index extends Component
{
    use WithFileUploads, Making;

    public $title, $short_title, $short_desc, $full_desc;
    public $price, $discount, $discount_duration, $stock, $category, $vendor, $special = false;
    public $meta_title, $meta_desc, $slug, $p_code;
    public $photos = [];
    public $coverIndex = 0;
    protected ProductCRepositoryInterface $products;

    public function boot(ProductCRepositoryInterface $products)
    {
        $this->products = $products;
    }

    public function rules()
    {
        return [
            'title' => 'required|string|min:3|max:255',
            'short_title' => 'required|string|max:100',
            'short_desc' => 'nullable|string|max:500',
            'full_desc' => 'nullable|string|min:20',
            'price' => 'required|numeric|min:1000',
            'discount' => 'nullable|integer|min:0|max:90',
            'discount_duration' => 'nullable|date_format:Y-m-d',
            'stock' => 'nullable|integer|min:0',
            'category' => ['required', Rule::exists('categories', 'id')],
            'vendor' => ['nullable', Rule::exists('sellers', 'id')],
            'meta_title' => 'required|string|max:70',
            'meta_desc' => 'required|string|max:200',
            'slug' => 'required|string|unique:seo_items,slug',
            'p_code' => 'nullable|string|unique:products,p_code',
            'photos' => 'required|array|min:1',
            'photos.*' => 'image|max:2048',
            'coverIndex' => 'required|integer|min:0',
        ];
    }

    public function messages()
    {
        return [
            'title.required' => 'عنوان محصول الزامی است.',
            'title.min' => 'عنوان باید حداقل :min کاراکتر باشد.',
            'title.max' => 'عنوان نمی‌تواند بیشتر از :max کاراکتر باشد.',
            'short_title.required' => 'عنوان کوتاه الزامی است.',
            'short_title.max' => 'عنوان کوتاه نمی‌تواند بیشتر از :max کاراکتر باشد.',
            'short_desc.required' => 'توضیح کوتاه الزامی است.',
            'short_desc.max' => 'توضیح کوتاه نمی‌تواند بیشتر از :max کاراکتر باشد.',
            'full_desc.required' => 'توضیح کامل الزامی است.',
            'full_desc.min' => 'توضیح کامل باید حداقل :min کاراکتر باشد.',
            'price.required' => 'قیمت الزامی است.',
            'price.numeric' => 'قیمت باید عددی باشد.',
            'price.min' => 'قیمت باید حداقل :min تومان باشد.',
            'discount.integer' => 'تخفیف باید عدد صحیح باشد.',
            'discount.min' => 'تخفیف نمی‌تواند کمتر از :min باشد.',
            'discount.max' => 'تخفیف نمی‌تواند بیشتر از :max درصد باشد.',
            'discount_duration.date' => 'تاریخ پایان تخفیف معتبر نیست.',
            'stock.integer' => 'موجودی باید عدد صحیح باشد.',
            'stock.min' => 'موجودی نمی‌تواند منفی باشد.',
            'category.required' => 'انتخاب دسته‌بندی الزامی است.',
            'category.exists' => 'دسته‌بندی انتخاب‌شده معتبر نیست.',
            'vendor.exists' => 'فروشنده انتخاب‌شده معتبر نیست.',
            'meta_title.required' => 'متا عنوان الزامی است.',
            'meta_title.max' => 'متا عنوان نمی‌تواند بیشتر از :max کاراکتر باشد.',
            'meta_desc.required' => 'متا توضیحات الزامی است.',
            'meta_desc.max' => 'متا توضیحات نمی‌تواند بیشتر از :max کاراکتر باشد.',
            'slug.required' => 'اسلاگ الزامی است.',
            'slug.unique' => 'این اسلاگ قبلا استفاده شده است.',
            'p_code.unique' => 'کد محصول تکراری است.',
            'photos.required' => 'بارگذاری حداقل یک تصویر الزامی است.',
            'photos.array' => 'فرمت تصاویر معتبر نیست.',
            'photos.min' => 'باید حداقل یک تصویر بارگذاری شود.',
            'photos.*.image' => 'فایل بارگذاری شده باید تصویر باشد.',
            'photos.*.max' => 'حجم هر تصویر نمی‌تواند بیشتر از 2 مگابایت باشد.',
            'coverIndex.required' => 'باید یک تصویر به عنوان کاور انتخاب کنید.',
            'coverIndex.integer' => 'کاور معتبر نیست.',
            'coverIndex.min' => 'کاور معتبر نیست.',
        ];
    }

    public function updatedPhotos()
    {
        $this->validateOnly('photos.*');

        if (!isset($this->photos[$this->coverIndex])) {
            $this->coverIndex = 0;
        }
    }

    public function updatedTitle($value)
    {
        $this->slug = $this->generateSlug($value);
    }

    private function generateSlug($string)
    {
        $slug = mb_strtolower($string, 'UTF-8');
        $slug = preg_replace('/\s+/u', '-', $slug);
        $slug = preg_replace('/[^آ-یa-z0-9\-]+/u', '', $slug);
        $slug = preg_replace('/-+/', '-', $slug);
        return trim($slug, '-');
    }

    public function setCover($index)
    {
        if (isset($this->photos[$index])) {
            $this->coverIndex = $index;
        }
    }

    public function removePhoto($index)
    {
        if (isset($this->photos[$index])) {
            array_splice($this->photos, $index, 1);
            if ($this->coverIndex === $index || !isset($this->photos[$this->coverIndex])) {
                $this->coverIndex = 0;
            }
        }
    }

    public function deleteImg($imageId)
    {
        $image = ProductImage::find($imageId);

        if ($image) {
            Storage::disk('public')->delete($image->path);
            $image->delete();
            session()->flash('success', 'تصویر با موفقیت حذف شد.');
        } else {
            session()->flash('error', 'تصویر یافت نشد.');
        }
    }


    public function save()
    {
        $this->validate();

        DB::beginTransaction();
        try {
            $product = $this->products->createProduct([
                'title' => $this->title,
                'short_title' => $this->short_title,
                'short_desc' => $this->short_desc,
                'full_desc' => $this->full_desc,
                'price' => $this->price,
                'discount' => $this->discount,
                'discount_duration' => $this->discount_duration,
                'stock' => $this->stock,
                'category' => $this->category,
                'vendor' => $this->vendor,
                'special' => $this->special,
                'p_code' => $this->p_code,
            ]);

            $this->products->uploadImages($product, $this->photos, $this->title, $this->coverIndex);

            $this->products->createSeo($product, [
                'meta_title' => $this->meta_title,
                'meta_desc' => $this->meta_desc,
                'slug' => $this->slug,
            ]);

            Storage::disk('local')->deleteDirectory('livewire-tmp');
            DB::commit();

            $this->reset([
                'title', 'short_title', 'short_desc', 'full_desc',
                'price', 'discount', 'discount_duration', 'stock',
                'category', 'vendor', 'special', 'meta_title',
                'meta_desc', 'slug', 'p_code', 'photos', 'coverIndex'
            ]);

            $this->coverIndex = 0;
            session()->flash('success', 'محصول با موفقیت ثبت شد ✅');
            return redirect()->route('ProductsShow');

        } catch (\Throwable $e) {
            DB::rollBack();
            session()->flash('error', 'خطا در ثبت محصول: ' . $e->getMessage());
        }
    }

    public function finalPrice()
    {
        $price = (int)$this->price;
        $discount = (int)$this->discount;
        return ($price > 0 && $discount > 0)
            ? $price - ($price * ($discount / 100))
            : $price;
    }

    public function render()
    {
        return view('livewire.admin.products.create.index', [
            'categories' => Category::orderBy('name')->get(),
            'vendors' => Seller::orderBy('name')->get(),
        ])->layout('layouts.admin.app');
    }

}
