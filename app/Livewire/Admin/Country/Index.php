<?php

namespace App\Livewire\Admin\Country;

use Livewire\Component;
use Livewire\WithPagination;
use App\Repositories\Contracts\CountryRepositoryInterface;

class Index extends Component
{
    use WithPagination;

    public $name;
    public $countryId;

    protected $rules = [
        'name' => 'required|string|max:30',
    ];

    protected $messages = [
        'name.required' => 'فیلد ضروری است',
        'name.string'   => 'فرمت اشتباه است',
        'name.max'      => 'تعداد کاراکتر زیاد است',
    ];

    protected CountryRepositoryInterface $repository;

    public function boot(CountryRepositoryInterface $repository)
    {
        $this->repository = $repository;
    }

    public function submit()
    {
        $this->validate();

        if ($this->countryId) {
            $this->repository->update($this->countryId, ['name' => $this->name]);
            $message = "کشور «{$this->name}» با موفقیت ویرایش شد ✏️";
        } else {
            $this->repository->create(['name' => $this->name]);
            $message = "کشور «{$this->name}» با موفقیت ثبت شد ✅";
        }

        session()->flash('success', $message);

        $this->resetInput();
    }


    public function edit($id)
    {
        $country = $this->repository->findById($id);
        $this->countryId = $country->id;
        $this->name = $country->name;
    }

    public function delete($id)
    {
        $this->repository->delete($id);
        session()->flash('success', 'کشور با موفقیت حذف شد 🗑️');
        $this->resetInput();
    }

    private function resetInput()
    {
        $this->reset(['countryId', 'name']);
    }

    public function render()
    {
        $countries = $this->repository->paginate(13);

        return view('livewire.admin.country.index', compact('countries'))
            ->layout('layouts.admin.app');
    }
}
