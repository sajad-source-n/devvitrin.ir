<?php

namespace App\Livewire\Clint\Invoice\PaymentForm;

use App\Traits\ZibalPayment;
use Livewire\Component;
use App\Models\{City, State, Address, DeliveryMethod};

class Index extends Component
{

    public $states = [];
    public $cities = [];
    public $deliveryMethods = [];
    public $selectedState = null;
    public $selectedCity = null;
    public $selectedAddress = null;
    public $selectedDelivery = null;
    public $address;
    public $postal;
    public $showModal = false;
    public $editMode = false;
    public $editId = null;


    public function mount()
    {
        $this->states = State::all();
        $this->deliveryMethods = DeliveryMethod::all();

        if ($this->selectedState) {
            $this->loadCities($this->selectedState);
        }
    }

    public function selectDelivery($id)
    {
        $this->selectedDelivery = $id;

        $method = DeliveryMethod::find($id);
        $price = $method ? $method->price : 0;

        // ارسال قیمت ارسال به فرم فاکتور
        $this->dispatch('shippingPriceUpdated', price: $price);
    }

    public function updatedSelectedDelivery($value)
    {
        $method = DeliveryMethod::find($value);
        $price = $method ? $method->price : 0;

        $this->dispatch('shippingPriceUpdated', price: $price);
    }

    public function openModal()
    {
        $this->reset([
            'selectedState',
            'selectedCity',
            'address',
            'postal',
            'cities',
            'editMode',
            'editId'
        ]);

        $this->showModal = true;
    }


    public function closeModal()
    {
        $this->showModal = false;
    }


    public function loadCities($stateId)
    {
        $this->selectedState = $stateId;
        $this->cities = City::where('state_id', $stateId)->get();
        $this->selectedCity = null;
    }


    public function saveAddress()
    {
        $this->validate([
            'selectedState' => 'required|exists:states,id',
            'selectedCity' => 'required|exists:cities,id',
            'address' => 'required|string|max:255',
            'postal' => 'required|digits:10',
        ], [
            'selectedState.required' => 'لطفاً استان را انتخاب کنید.',
            'selectedCity.required' => 'لطفاً شهر را انتخاب کنید.',
            'address.required' => 'آدرس را وارد کنید.',
            'postal.required' => 'کد پستی الزامی است.',
            'postal.digits' => 'کد پستی باید ۱۰ رقم باشد.',
        ]);

        if ($this->editMode && $this->editId) {

            $address = Address::where('user_id', auth()->id())
                ->findOrFail($this->editId);

            $address->update([
                'state_id' => $this->selectedState,
                'city_id' => $this->selectedCity,
                'address' => $this->address,
                'postal_code' => $this->postal,
            ]);

            session()->flash('success', '✏️ آدرس با موفقیت ویرایش شد.');
        } else {

            Address::create([
                'user_id' => auth()->id(),
                'country_id' => 1, // اگر کشور ثابت است
                'state_id' => $this->selectedState,
                'city_id' => $this->selectedCity,
                'address' => $this->address,
                'postal_code' => $this->postal,
            ]);

            session()->flash('success', '✅ آدرس با موفقیت ذخیره شد.');
        }

        $this->closeModal();
    }


    public function editAddress($id)
    {
        $address = Address::where('user_id', auth()->id())
            ->findOrFail($id);

        $this->editId = $id;
        $this->editMode = true;
        $this->selectedState = $address->state_id;
        $this->loadCities($address->state_id);
        $this->selectedCity = $address->city_id;
        $this->address = $address->address;
        $this->postal = $address->postal_code;
        $this->showModal = true;
    }







    public function render()
    {
        $addresses = Address::where('user_id', auth()->id())
            ->with(['state', 'city'])
            ->get();

        return view('livewire.clint.invoice.payment-form.index', [
            'addresses' => $addresses,
        ])->layout('layouts.client.app');
    }
}
