<?php

namespace App\Livewire\Admin\Deliver;

use App\Repositories\Contracts\DeliverRepositoryInterface;
use Livewire\Component;
use Livewire\WithPagination;


class Index extends Component
{
    use WithPagination;

    public $name;
    public $price;
    public $editId = null;

    protected DeliverRepositoryInterface $repository;

    protected $rules = [
        'name' => 'required|string|max:255',
        'price' => 'required|numeric|min:0',
    ];

    protected $messages = [
        'name.required' => 'نام روش ارسال الزامی است.',
        'price.required' => 'هزینه ارسال را وارد کنید.',
        'price.numeric' => 'هزینه باید عددی باشد.',
    ];


    public function boot(DeliverRepositoryInterface $repository)
    {
        $this->repository = $repository;
    }

    public function render()
    {
        $methods = $this->repository->paginate(3);

        return view('livewire.admin.deliver.index', compact('methods'))
            ->layout('layouts.admin.app');
    }

    public function submit()
    {
        $this->validate();

        $data = [
            'name' => $this->name,
            'price' => $this->price,
        ];

        if ($this->editId) {
            $this->repository->update($this->editId, $data);
            session()->flash('success', 'روش ارسال با موفقیت ویرایش شد.');
        } else {
            $this->repository->create($data);
            session()->flash('success', 'روش ارسال با موفقیت اضافه شد.');;
        }

        $this->resetInput();
    }

    public function edit($id)
    {
        $method = $this->repository->find($id);

        $this->editId = $method->id;
        $this->name = $method->name;
        $this->price = $method->price;

    }

    public function delete($id)
    {
        $this->repository->delete($id);
        session()->flash('success', 'روش ارسال با موفقیت حذف شد.');
        $this->resetInput();
    }

    private function resetInput()
    {
        $this->reset(['name', 'price', 'editId']);
    }
}
