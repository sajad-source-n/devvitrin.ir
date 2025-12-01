<?php

namespace App\Livewire\Clint\Home\Story;

use Livewire\Component;
use App\Models\Story;

class Index extends Component
{
    public $stories;
    public $openStoryId = null;

    public function mount()
    {
        $this->stories = Story::select('id', 'title', 'cover_path', 'video_path')
            ->where('is_active', true)
            ->latest()
            ->get();
    }

    public function open($id)
    {
        $this->openStoryId = $id;
        $this->dispatch('story-opened', id: $id);
    }

    public function close()
    {
        $this->openStoryId = null;
        $this->dispatch('story-closed');
    }

    public function render()
    {
        return view('livewire.clint.home.story.index', [
            'stories' => $this->stories,
            'openStoryId' => $this->openStoryId,
        ])->layout('layouts.client.app');
    }
}
