<?php

namespace App\Livewire\Admin\State;

use App\Models\Country;
use App\Repositories\Eloquent\StateRepository;
use Livewire\Component;
use Livewire\WithPagination;
class Index extends Component
{
    use WithPagination;

    public $stateId;
    public $name;
    public $countryId;
    public $countries = [];

    protected StateRepository $repository;

    protected $rules = [
        'name' => 'required|string|max:30',
        'countryId' => 'required|integer|exists:countries,id',
    ];

    protected $messages = [
        'name.required' => 'فیلد نام استان ضروری است',
        'name.string' => 'فرمت نام استان اشتباه است',
        'name.max' => 'نام استان نباید بیشتر از ۳۰ کاراکتر باشد',
        'countryId.required' => 'انتخاب کشور ضروری است',
        'countryId.exists' => 'کشور انتخاب‌شده معتبر نیست',
    ];

    public function boot(StateRepository $repository)
    {
        $this->repository = $repository;
    }

    public function mount()
    {


        $this->countries = Country::all();
    }

    public function resetInput()
    {
        $this->reset(['stateId', 'name', 'countryId']);
        $this->dispatch('reset-tab-select');
    }

    public function submit()
    {
        $this->validate();

        $data = [
            'name' => $this->name,
            'country_id' => $this->countryId,
        ];

        if ($this->stateId) {
            $this->repository->update($this->stateId, $data);
            $message = "استان «{$this->name}» با موفقیت ویرایش شد.";
        } else {
            $this->repository->create($data);
            $message = "استان «{$this->name}» با موفقیت ثبت شد.";
        }

        session()->flash('success', $message);
        $this->resetInput();
    }

    public function edit($id)
    {
        $state = $this->repository->find($id);

        $this->stateId   = $state->id;
        $this->name      = $state->name;
        $this->countryId = $state->country_id;

        $this->dispatch('set-tab-select', countryId: $this->countryId);
    }

    public function delete($id)
    {
        $this->repository->delete($id);
        session()->flash('success', 'استان با موفقیت حذف شد.');
        $this->resetInput();
    }

    public function render()
    {
        $states = $this->repository->paginate(5);

        return view('livewire.admin.state.index', compact('states'))
            ->layout('layouts.admin.app');
    }
}
