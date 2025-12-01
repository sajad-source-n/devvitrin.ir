<?php

namespace App\Livewire\Admin\City;

use App\Repositories\Eloquent\CityRepository;
use Livewire\Component;
use Livewire\WithPagination;
use App\Models\State;
use App\Repositories\Contracts\CityRepositoryInterface;

class Index extends Component
{
    use WithPagination;

    public $cityId;
    public $name;
    public $stateId;
    public $states = [];

    protected CityRepository $repository;

    protected $rules = [
        'name' => 'required|string|max:30',
        'stateId' => 'required|integer|exists:states,id',
    ];

    protected $messages = [
        'name.required' => 'فیلد نام شهر ضروری است',
        'name.string' => 'فرمت نام شهر اشتباه است',
        'name.max' => 'نام شهر نباید بیشتر از ۳۰ کاراکتر باشد',
        'stateId.required' => 'انتخاب استان ضروری است',
        'stateId.exists' => 'استان انتخاب‌شده معتبر نیست',
    ];

    public function boot(CityRepository $repository)
    {
        $this->repository = $repository;
    }
    public function resetInput()
    {
        $this->reset(['cityId', 'name', 'stateId']);
    }

    public function mount()
    {
        $this->states = State::all();
    }

    public function submit()
    {
        $this->validate();

        if ($this->cityId) {
            $this->repository->update($this->cityId, [
                'name' => $this->name,
                'state_id' => $this->stateId,
            ]);
            $message = "شهر «{$this->name}» با موفقیت ویرایش شد.";
        } else {
            $this->repository->create([
                'name' => $this->name,
                'state_id' => $this->stateId,
            ]);
            $message = "شهر «{$this->name}» با موفقیت ثبت شد.";
            $this->resetInput();
        }

        session()->flash('success', $message);
        $this->reset(['cityId', 'name', 'stateId']);
    }

    public function edit($id)
    {
        $city = $this->repository->find($id);

        $this->cityId  = $city->id;
        $this->name    = $city->name;
        $this->stateId = $city->state_id;
    }

    public function delete($id)
    {
        $this->repository->delete($id);
        session()->flash('success', 'شهر با موفقیت حذف شد.');
        $this->resetInput();
    }

    public function render()
    {
        $cities = $this->repository->paginate(5);

        return view('livewire.admin.city.index', compact('cities'))
            ->layout('layouts.admin.app');
    }
}
