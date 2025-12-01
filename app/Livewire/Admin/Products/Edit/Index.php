<?php

namespace App\Livewire\Admin\Products\Edit;

use Livewire\Component;
use Livewire\WithFileUploads;
use Illuminate\Validation\Rule;
use App\Repositories\Contracts\ProductRepositoryInterface;
use Illuminate\Support\Str;

class Index extends Component
{
    use WithFileUploads;

    public $productId;
    public $p_code;
    public $title = '';
    public $short_title = '';
    public $short_desc = '';
    public $full_desc = '';
    public $price = 0;
    public $discount = 0;
    public $special = false;
    public $discount_duration = '';
    public $stock = 0;
    public $meta_title = '';
    public $meta_desc = '';
    public $slug = '';
    public $category = '';
    public $vendor = '';
    public $photos = [];
    public $oldPhotos = [];
    public $coverIndex = null;

    protected ProductRepositoryInterface $products;

    public function boot(ProductRepositoryInterface $products)
    {
        $this->products = $products;
    }

    public function mount(string $p_code)
    {












        $product = $this->products->findByCode($p_code);
        abort_if(!$product, 404);

        $this->productId = $product->id;
        $this->p_code = $product->p_code;

        $this->title = $product->name;
        $this->short_title = $product->short_title;
        $this->short_desc = $product->short_description;
        $this->full_desc = $product->long_description;
        $this->price = $product->price;
        $this->discount = $product->discount;
        $this->special = (bool)$product->featured;
        $this->discount_duration = $product->discount_duration;
        $this->stock = $product->stock;
        $this->meta_title = optional($product->seo)->meta_title ?? '';
        $this->meta_desc = optional($product->seo)->meta_description ?? '';
        $this->slug = optional($product->seo)->slug ?? '';
        $this->category = $product->category_id;
        $this->vendor = $product->seller_id;

        $this->oldPhotos = $product->images
            ->where('size', 'large')
            ->map(fn($img) => [
                'id' => $img->id,
                'path' => $img->path,
                'is_cover' => $img->is_cover,
            ])
            ->values()
            ->toArray();

        if ($cover = collect($this->oldPhotos)->firstWhere('is_cover', true)) {
            $this->coverIndex = 'old-' . $cover['id'];
        }
    }

    protected function rules()
    {
        $seoId = optional(optional($this->products->findByCode($this->p_code))->seo)->id;

        return [
            'title' => [
                'required',
                'string',
                'min:3',
                'max:255',
                Rule::unique('products', 'name')->ignore($this->productId),
            ],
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
            'slug' => [
                'required',
                'string',
                Rule::unique('seo_items', 'slug')->ignore($seoId),
            ],
            'photos' => empty($this->oldPhotos) ? 'required|array|min:1' : 'nullable|array',
            'photos.*' => 'image|max:2048',
            'coverIndex' => ['required', function ($attribute, $value, $fail) {
                if ($value) {
                    if (str_starts_with($value, 'new-')) {
                        $index = (int)str_replace('new-', '', $value);
                        if (!isset($this->photos[$index])) {
                            $fail('کاور انتخاب شده معتبر نیست.');
                        }
                    } elseif (str_starts_with($value, 'old-')) {
                        $id = (int)str_replace('old-', '', $value);
                        if (!collect($this->oldPhotos)->pluck('id')->contains($id)) {
                            $fail('کاور انتخاب شده معتبر نیست.');
                        }
                    } else {
                        $fail('کاور انتخاب شده معتبر نیست.');
                    }
                }
            }],
        ];
    }

    protected function messages()
    {
        return [
            'title.required' => 'عنوان محصول الزامی است.',
            'title.min' => 'عنوان باید حداقل ۳ کاراکتر باشد.',
            'title.max' => 'عنوان نمی‌تواند بیش از ۲۵۵ کاراکتر باشد.',
            'title.unique' => 'محصولی با این عنوان قبلاً ثبت شده است.',

            'short_title.required' => 'عنوان کوتاه الزامی است.',
            'short_title.max' => 'عنوان کوتاه نمی‌تواند بیش از ۱۰۰ کاراکتر باشد.',

            'short_desc.max' => 'توضیح کوتاه نمی‌تواند بیش از ۵۰۰ کاراکتر باشد.',
            'full_desc.min' => 'توضیحات کامل باید حداقل ۲۰ کاراکتر باشد.',

            'price.required' => 'قیمت الزامی است.',
            'price.numeric' => 'قیمت باید عددی باشد.',
            'price.min' => 'حداقل قیمت ۱۰۰۰ تومان است.',

            'discount.integer' => 'درصد تخفیف باید عدد صحیح باشد.',
            'discount.min' => 'درصد تخفیف نمی‌تواند کمتر از ۰ باشد.',
            'discount.max' => 'درصد تخفیف نمی‌تواند بیشتر از ۹۰ باشد.',

            'discount_duration.date_format' => 'تاریخ پایان تخفیف باید به فرمت YYYY-MM-DD وارد شود.',

            'stock.integer' => 'تعداد موجودی باید عدد صحیح باشد.',
            'stock.min' => 'موجودی نمی‌تواند منفی باشد.',

            'category.required' => 'انتخاب دسته‌بندی الزامی است.',
            'category.exists' => 'دسته‌بندی انتخاب‌شده معتبر نیست.',

            'vendor.exists' => 'فروشنده انتخاب‌شده معتبر نیست.',

            'meta_title.required' => 'عنوان متا الزامی است.',
            'meta_title.max' => 'عنوان متا نمی‌تواند بیش از ۷۰ کاراکتر باشد.',

            'meta_desc.required' => 'توضیح متا الزامی است.',
            'meta_desc.max' => 'توضیح متا نمی‌تواند بیش از ۲۰۰ کاراکتر باشد.',

            'slug.required' => 'اسلاگ الزامی است.',
            'slug.unique' => 'این اسلاگ قبلاً استفاده شده است.',

            'photos.required' => 'بارگذاری حداقل یک تصویر الزامی است.',
            'photos.*.image' => 'هر فایل باید تصویر باشد.',
            'photos.*.max' => 'حجم هر تصویر نباید بیشتر از ۲ مگابایت باشد.',

            'coverIndex.required' => 'انتخاب تصویر کاور الزامی است.',
        ];
    }

    public function updatedTitle()
    {
        if (!empty($this->title)) {
            $slug = mb_strtolower($this->title, 'UTF-8');
            $slug = preg_replace('/\s+/u', '-', $slug);
            $slug = preg_replace('/[^آ-یa-z0-9\-]+/u', '', $slug);
            $slug = preg_replace('/-+/', '-', $slug);
            $this->slug = trim($slug, '-');
        }
    }

    public function setCover(string $key)
    {
        $this->coverIndex = $key;
    }

    public function unsetCover()
    {
        $this->coverIndex = null;
    }

    public function removePhoto($index)
    {
        unset($this->photos[$index]);
        $this->photos = array_values($this->photos);
        if ($this->coverIndex === 'new-' . $index) {
            $this->coverIndex = null;
        }
    }

    public function finalPrice(): float
    {
        return $this->products->finalPrice($this->price, $this->discount);
    }

    public function removeOldPhoto(int $id)
    {
        if ($this->products->deleteImage($id)) {
            $this->oldPhotos = array_values(array_filter(
                $this->oldPhotos,
                fn($photo) => $photo['id'] != $id
            ));
            if ($this->coverIndex === 'old-' . $id) {
                $this->coverIndex = null;
            }
        }
    }

    public function save()
    {
        $this->validate();

        $product = $this->products->findByCode($this->p_code);
        if (!$product) {
            session()->flash('error', 'محصول یافت نشد.');
            return;
        }

        $data = $this->only([
            'title', 'short_title', 'short_desc', 'full_desc',
            'price', 'discount', 'special', 'discount_duration',
            'stock', 'category', 'vendor'
        ]);

        $seo = [
            'meta_title' => $this->meta_title,
            'meta_desc' => $this->meta_desc,
            'slug' => $this->slug,
        ];

        $this->products->updateProduct($product, $data);
        $this->products->updateSeo($product, $seo);
        $this->products->saveImages($product, $this->photos, $this->title, $this->coverIndex);
        $this->products->setCoverImage($product, $this->coverIndex);

        session()->flash('message', 'محصول با موفقیت ویرایش شد ✅');
        return redirect()->route('ProductsShow');
    }

    public function render()
    {
        return view('livewire.admin.products.edit.index', [
            'categories' => \App\Models\Category::all(),
            'vendors' => \App\Models\Seller::all(),
        ])->layout('layouts.admin.app');
    }
}
