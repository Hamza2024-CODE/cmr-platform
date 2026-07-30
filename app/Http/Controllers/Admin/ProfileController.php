<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class ProfileController extends Controller
{
    /**
     * Display current user profile settings form.
     */
    public function index()
    {
        $user = auth()->user()->load(['wilaya', 'institution', 'roles']);
        return view('admin.profile.index', compact('user'));
    }

    /**
     * Update user profile information, avatar, and password.
     */
    public function update(Request $request)
    {
        /** @var \App\Models\User $user */
        $user = auth()->user();

        $request->validate([
            'name'             => 'required|string|max:100',
            'email'            => 'required|email|max:150|unique:users,email,' . $user->id,
            'avatar'           => 'nullable|image|mimes:png,jpg,jpeg,webp,svg|max:5120',
            'current_password' => 'nullable|required_with:new_password|string',
            'new_password'     => 'nullable|string|min:6|confirmed',
        ], [
            'name.required'             => 'اسم المستخدم مطلوب.',
            'email.required'            => 'البريد الإلكتروني مطلوب.',
            'email.unique'              => 'هذا البريد الإلكتروني مستخدم بالفعل للحساب آخر.',
            'avatar.image'              => 'يجب أن يكون الملف المرفوع صورة رسمية.',
            'avatar.max'                => 'حجم الصورة الشخصية يجب ألا يتجاوز 5 ميغابايت.',
            'current_password.required_with' => 'يجب إدخال كلمة السر الحالية لتتمكن من تغييرها.',
            'new_password.min'          => 'كلمة السر الجديدة يجب أن تتكون من 6 أحرف على الأقل.',
            'new_password.confirmed'    => 'تأكيد كلمة السر الجديدة غير متطابق.',
        ]);

        // 1. Password Update Logic
        if ($request->filled('new_password')) {
            if (!Hash::check($request->current_password, $user->password)) {
                return back()->with('error', 'كلمة السر الحالية غير صحيحة. يرجى التثبت والمحاولة مجدداً.');
            }
            $user->password = Hash::make($request->new_password);
        }

        // 2. Avatar File Upload Logic
        if ($request->hasFile('avatar')) {
            $file = $request->file('avatar');
            $fileName = 'avatar_' . $user->id . '_' . time() . '.' . $file->getClientOriginalExtension();
            
            if (!file_exists(public_path('uploads/avatars'))) {
                mkdir(public_path('uploads/avatars'), 0777, true);
            }
            
            $file->move(public_path('uploads/avatars'), $fileName);
            $user->avatar = '/uploads/avatars/' . $fileName;
        }

        // 3. Info Update Logic
        $user->name = $request->name;
        $user->email = $request->email;
        $user->save();

        return back()->with('success', 'تم تحديث معلومات حسابك والصورة الشخصية وكلمة المرور بنجاح.');
    }
}
