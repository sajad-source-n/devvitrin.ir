<?php

namespace App\Livewire\Admin\AdminList;

use Livewire\Component;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use App\Models\Admin;
use Illuminate\Support\Facades\Hash;

class Index extends Component
{
    public $roles;
    public $permissions;
    public $admins;

    public $name;
    public $email;
    public $role_selected;
    public $permissions_selected = [];

    public $showRolesModal = false;

    public $selected_admin_id = null;
    public $selected_admin_roles = [];
    public $selected_admin_permissions = [];

    public $selected_admin; // برای نمایش نام ادمین در مودال

    public function mount()
    {
        $this->roles = Role::where('guard_name', 'admin')->select('name')->get();
        $this->permissions = Permission::where('guard_name', 'admin')->select('name')->get();

        $this->loadAdmins();
    }

    public function loadAdmins()
    {
        $this->admins = Admin::with(['roles', 'permissions'])->get();
    }

    public function rules()
    {
        return [
            'name' => 'required|min:2|max:50',
            'email' => 'required|email|unique:admins,email',
            'role_selected' => 'required|string|exists:roles,name',
            'permissions_selected' => 'nullable|array'
        ];
    }

    public function submit()
    {
        $this->validate();

        $password = $this->generateStrongPassword();

        $admin = Admin::create([
            'name' => $this->name,
            'email' => $this->email,
            'password' => Hash::make($password),
        ]);

        // نقش اصلی
        $admin->assignRole($this->role_selected);

//        // در صورت انتخاب دسترسی
//        if (!empty($this->permissions_selected)) {
//            $admin->syncPermissions($this->permissions_selected);
//        }

        $this->resetInput();
        $this->loadAdmins();

        // پیام نمایش اطلاعات
        session()->flash('admin_password', [
            'name' => $admin->name,
            'email' => $admin->email,
            'password' => $password
        ]);
    }

    public function resetInput()
    {
        $this->name = null;
        $this->email = null;
        $this->role_selected = null;
        $this->permissions_selected = [];
    }

    public function generateStrongPassword($length = 24)
    {
        return substr(bin2hex(random_bytes($length)), 0, $length);
    }

    public function openRolesModal($id)
    {
        $this->selected_admin_id = $id;

        $admin = Admin::with(['roles', 'permissions'])->find($id);
        $this->selected_admin = $admin;

        $this->selected_admin_roles = $admin->roles->pluck('name')->toArray();
        $this->selected_admin_permissions = $admin->permissions->pluck('name')->toArray();

        $this->showRolesModal = true;
    }

    public function delete($id)
    {
        Admin::findOrFail($id)->delete();

        $this->loadAdmins();

        session()->flash('success', 'ادمین حذف شد.');
    }

    public function updateRoles()
    {
        $admin = Admin::findOrFail($this->selected_admin_id);

        if (empty($this->selected_admin_roles)) {
            $this->addError('selected_admin_roles', 'حداقل یک نقش باید انتخاب شود.');
            return;
        }

        if (count($this->selected_admin_roles) > 1) {
            $this->addError('selected_admin_roles', 'فقط یک نقش می‌توانید انتخاب کنید.');
            return;
        }

        $admin->syncRoles($this->selected_admin_roles);
        $admin->syncPermissions($this->selected_admin_permissions);

        $this->openRolesModal($admin->id);

        session()->flash('success', 'نقش و دسترسی‌ها بروزرسانی شد.');
    }

    public function render()
    {
        return view('livewire.admin.admin-list.index');
    }
}
