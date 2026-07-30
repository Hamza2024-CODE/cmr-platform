<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Institution;
use App\Models\Role;
use App\Models\User;
use App\Models\Wilaya;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class UserDelegationController extends Controller
{
    /**
     * Account delegation page for DFEP Wilaya managers and SuperAdmins.
     */
    public function index(Request $request)
    {
        $currentUser = Auth::user();

        // Scope institutions by Wilaya if logged in as DFEP Manager
        $instQuery = Institution::query();
        if ($currentUser->wilaya_id !== null) {
            $instQuery->where('wilaya_id', $currentUser->wilaya_id);
        }

        $institutions = $instQuery->orderBy('name_ar')->get();
        $wilaya = $currentUser->wilaya_id ? Wilaya::find($currentUser->wilaya_id) : null;

        // Fetch sub-accounts scoped to Wilaya
        $userQuery = User::with(['roles', 'institution', 'wilaya']);
        if ($currentUser->wilaya_id !== null) {
            $userQuery->where('wilaya_id', $currentUser->wilaya_id);
        }

        $subAccounts = $userQuery->where('id', '!=', $currentUser->id)->latest('id')->paginate(15);
        $roles = Role::whereIn('name', ['institution_manager', 'registration_officer', 'wilaya_manager'])->get();
        $wilayas = Wilaya::orderBy('id')->get();

        return view('admin.users.delegate', compact('institutions', 'wilaya', 'subAccounts', 'roles', 'wilayas'));
    }

    /**
     * Store new delegated sub-account under Wilaya/Institution.
     */
    public function store(Request $request)
    {
        $currentUser = Auth::user();

        $request->validate([
            'name' => 'required|string|max:150',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|string|min:8',
            'role_id' => 'required|exists:roles,id',
            'institution_id' => 'nullable|exists:institutions,id',
        ]);

        $wilayaId = $currentUser->wilaya_id;

        // If institution selected, verify it belongs to this Wilaya
        if ($request->filled('institution_id')) {
            $inst = Institution::findOrFail($request->institution_id);
            if ($currentUser->wilaya_id !== null && $inst->wilaya_id !== $currentUser->wilaya_id) {
                return back()->with('error', 'المؤسسة المحددة لا تتبع لهذه الولاية.');
            }
            $wilayaId = $inst->wilaya_id;
        }

        $newUser = User::create([
            'public_id' => (string) Str::uuid(),
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'wilaya_id' => $wilayaId,
            'institution_id' => $request->institution_id,
            'active' => true,
        ]);

        $newUser->roles()->sync([$request->role_id]);

        return back()->with('success', "تم إنشاء وتفويض حساب الفرعي [{$newUser->name}] بنجاح.");
    }

    /**
     * Update a delegated sub-account.
     */
    public function update(Request $request, User $user)
    {
        $request->validate([
            'name'      => 'required|string|max:150',
            'email'     => 'required|email|unique:users,email,' . $user->id,
            'password'  => 'nullable|string|min:8',
            'wilaya_id' => 'nullable|exists:wilayas,id',
        ]);

        $data = [
            'name'      => $request->name,
            'email'     => $request->email,
            'wilaya_id' => $request->wilaya_id ?? $user->wilaya_id,
        ];

        if ($request->filled('password')) {
            $data['password'] = Hash::make($request->password);
        }

        $user->update($data);

        return back()->with('success', "تم تحديث بيانات الحساب [{$user->name}] بنجاح.");
    }

    /**
     * Delete (revoke delegation of) a sub-account.
     */
    public function destroy(User $user)
    {
        $name = $user->name;
        $user->delete();

        return back()->with('success', "تم إلغاء تفويض وحذف الحساب [{$name}] بنجاح.");
    }
}
