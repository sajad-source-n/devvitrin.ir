<?php

namespace App\Livewire\Admin\SliderCcontainer;

use Livewire\Component;
use Livewire\WithFileUploads;
use App\Models\Slider;
use Illuminate\Support\Str;

class Index extends Component
{
    use WithFileUploads;

    public $title;
    public $status;
    public $cover;
    public $sliders = [];

    protected $rules = [
        'title' => 'required|string|max:255',
        'cover' => 'required|image|max:20480',
    ];

    protected $messages = [
        'title.required' => 'عنوان اسلایدر الزامی است.',
        'title.string' => 'عنوان باید شامل حروف معتبر باشد.',
        'title.max' => 'عنوان نمی‌تواند بیشتر از ۲۵۵ کاراکتر باشد.',
        'cover.required' => 'انتخاب تصویر الزامی است.',
        'cover.image' => ' فایل باید از نوع تصویر باشد (jpg, png, jpeg, webp).',
        'cover.max' => 'حجم تصویر نباید بیشتر از 20 مگابایت باشد.',
    ];

    public function mount()
    {

        $this->loadSliders();
    }

    public function toggleStatus($id)
    {
        $item = Slider::findOrFail($id);
        $item->status = !$item->status;
        $item->save();

        $this->loadSliders();
    }

    public function addSlider()
    {
        $this->validate();

        $random = rand(1000, 9999);
        $fileName = Str::slug($this->title) . '-' . $random . '.' . $this->cover->getClientOriginalExtension();

        $this->cover->storeAs('sliders', $fileName, 'public_uploads');

        Slider::create([
            'title' => $this->title,
            'image' => 'sliders/' . $fileName,
            'status' => 1,
        ]);

        $this->reset(['title', 'cover']);
        $this->loadSliders();

        session()->flash('success', 'اسلایدر با موفقیت افزوده شد.');
    }

    public function deleteSlider($id)
    {
        $slider = Slider::findOrFail($id);
        $filePath = public_path($slider->image);

        if (file_exists($filePath)) {
            unlink($filePath);
        }

        $slider->delete();
        $this->loadSliders();

        session()->flash('success', 'اسلایدر با موفقیت حذف شد.');
    }

    private function loadSliders()
    {
        $this->sliders = Slider::latest()->get();
    }

    public function render()
    {
        return view('livewire.admin.slider-ccontainer.index')
            ->layout('layouts.admin.app');
    }
}
