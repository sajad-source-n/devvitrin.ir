<?php

namespace App\Livewire\Admin\Story;

use Livewire\Component;
use Livewire\WithFileUploads;
use App\Models\Story;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\File;
use Livewire\WithPagination;

class Index extends Component
{
    use WithFileUploads, WithPagination;

    public $title;
    public $cover;
    public $video;


    protected $messages = [
        'title.required' => 'عنوان استوری الزامی است.',
        'title.string' => 'عنوان باید از نوع متن باشد.',
        'title.max' => 'عنوان نمی‌تواند بیشتر از ۲۵۵ کاراکتر باشد.',

        'cover.required' => 'تصویر کاور الزامی است.',
        'cover.image' => 'فایل کاور باید یک تصویر معتبر باشد.',
        'cover.mimes' => 'فرمت تصویر باید یکی از jpg، jpeg یا png باشد.',
        'cover.max' => 'حجم تصویر نباید بیشتر از ۲ مگابایت باشد.',

        'video.required' => 'ویدیو الزامی است.',
        'video.mimes' => 'ویدیو باید یکی از فرمت‌های mp4، avi، mov یا webm باشد.',
        'video.max' => 'حجم ویدیو نباید بیشتر از ۵۰ مگابایت باشد.',
    ];

    public function mount()
    {


        $this->loadStories();
    }


    private function loadStories()
    {
        $this->stories = Story::latest()->get();
    }

    public function updatedCover()
    {
        $this->validateOnly('cover', [
            'cover' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ], $this->messages);
    }
    public function toggleActive($storyId)
    {
        $story = Story::find($storyId);

        if ($story) {
            $story->is_active = !$story->is_active;
            $story->save();
        }
    }


    public function updatedVideo()
    {
        $this->validateOnly('video', [
            'video' => 'nullable|mimes:mp4,avi,mov,webm|max:51200',
        ], $this->messages);
    }

    public function submit()
    {
        $this->save();
    }

    public function save()
    {
        $validated = $this->validate([
            'title' => ['required', 'string', 'max:255'],
            'cover' => ['required', 'image', 'mimes:jpg,jpeg,png', 'max:2048'],
            'video' => ['required', 'mimes:mp4,avi,mov,webm', 'max:51200'],
        ], $this->messages);

        $adminId = auth()->id() ?? 1;
        $unique = Str::random(6) . '-' . time();

        $photoPath = "story/{$adminId}/photo";
        $videoPath = "story/{$adminId}/video";

        $coverName = "cover-{$unique}." . $this->cover->getClientOriginalExtension();
        $videoName = "video-{$unique}." . $this->video->getClientOriginalExtension();

        $this->cover->storeAs($photoPath, $coverName, 'public_uploads');
        $this->video->storeAs($videoPath, $videoName, 'public_uploads');

        $coverFullPath = "{$photoPath}/{$coverName}";
        $videoFullPath = "{$videoPath}/{$videoName}";


        $story = Story::create([
            'admin_id' => $adminId,
            'title' => $validated['title'],
            'cover_path' => $coverFullPath,
            'video_path' => $videoFullPath,
        ]);


        $this->loadStories();


        $this->reset(['title', 'cover', 'video']);


        session()->flash('success', '✅ استوری با موفقیت ذخیره شد.');

        $this->dispatch('$refresh');
    }

    public function removeCover()
    {
        if ($this->cover) {
            try {

                $tmpPath = storage_path('app/livewire-tmp/' . $this->cover->getFilename());
                if (file_exists($tmpPath)) {
                    @unlink($tmpPath);
                }
            } catch (\Throwable $e) {

            }


            $this->reset('cover');


            session()->flash('info', '🧹 تصویر کاور حذف شد.');
        }
    }


    public function removeVideo()
    {
        if ($this->video) {
            try {
                $tmpPath = storage_path('app/livewire-tmp/' . $this->video->getFilename());
                if (file_exists($tmpPath)) {
                    @unlink($tmpPath);
                }
            } catch (\Throwable $e) {

            }

            $this->reset('video');
            session()->flash('info', '🧹 ویدیو حذف شد.');
        }
    }


    public function delete($id)
    {
        $story = Story::find($id);

        if (!$story) {
            session()->flash('error', '❌ استوری یافت نشد.');
            return;
        }


        foreach (['cover_path', 'video_path'] as $path) {
            if ($story->$path && File::exists(public_path($story->$path))) {
                File::delete(public_path($story->$path));
            }
        }

        $story->delete();


        $this->stories = $this->stories->reject(fn($item) => $item->id === $id);

        session()->flash('success', '🗑️ استوری با موفقیت حذف شد.');
    }

    public function render()
    {
        return view('livewire.admin.story.index', [
            'stories' => Story::latest()->paginate(4),
        ])->layout('layouts.admin.app');
    }

}
