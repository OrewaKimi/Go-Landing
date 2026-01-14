<?php
// ====================================
// app/Http/Controllers/Admin/AdminSettingsController.php
// ====================================

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class AdminSettingsController extends Controller
{
    public function __construct()
    {
        $this->middleware(['auth', 'admin']);
    }

    /**
     * Display settings page
     */
    public function index()
    {
        $user = Auth::user();

        return view('admin.settings.index', compact('user'));
    }

    /**
     * Update profile settings
     */
    public function updateProfile(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => ['required', 'email', 'max:255', Rule::unique('users')->ignore(Auth::id())],
            'phone' => 'nullable|string|max:20',
            'bio' => 'nullable|string|max:500',
            'website' => 'nullable|url|max:255',
            'avatar' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
        ]);

        $user = Auth::user();
        $data = $request->only(['name', 'email', 'phone', 'bio', 'website']);

        // Handle avatar upload
        if ($request->hasFile('avatar')) {
            // Delete old avatar
            if ($user->avatar && Storage::disk('public')->exists($user->avatar)) {
                Storage::disk('public')->delete($user->avatar);
            }

            $avatar = $request->file('avatar');
            $avatarName = 'avatar_' . $user->id . '_' . time() . '.' . $avatar->getClientOriginalExtension();
            $avatarPath = $avatar->storeAs('avatars', $avatarName, 'public');
            $data['avatar'] = $avatarPath;
        }

        $user->update($data);

        return back()->with('success', 'Profil berhasil diperbarui');
    }

    /**
     * Update password
     */
    public function updatePassword(Request $request)
    {
        $request->validate([
            'current_password' => 'required',
            'password' => 'required|string|min:8|confirmed',
        ]);

        $user = Auth::user();

        // Check current password
        if (!Hash::check($request->current_password, $user->password)) {
            return back()->withErrors(['current_password' => 'Password saat ini tidak cocok']);
        }

        $user->update([
            'password' => Hash::make($request->password)
        ]);

        return back()->with('success', 'Password berhasil diperbarui');
    }

    /**
     * Update store settings
     */
    public function updateStore(Request $request)
    {
        $request->validate([
            'store_name' => 'required|string|max:255',
            'store_description' => 'nullable|string|max:1000',
            'store_address' => 'nullable|string|max:500',
            'store_phone' => 'nullable|string|max:20',
            'store_email' => 'nullable|email|max:255',
            'social_facebook' => 'nullable|url|max:255',
            'social_instagram' => 'nullable|url|max:255',
            'social_twitter' => 'nullable|url|max:255',
            'social_linkedin' => 'nullable|url|max:255',
        ]);

        $user = Auth::user();

        // Store settings in user meta or create a separate settings table
        // For demo, we'll store in user table or create meta fields
        $settings = [
            'store_name' => $request->store_name,
            'store_description' => $request->store_description,
            'store_address' => $request->store_address,
            'store_phone' => $request->store_phone,
            'store_email' => $request->store_email,
            'social_facebook' => $request->social_facebook,
            'social_instagram' => $request->social_instagram,
            'social_twitter' => $request->social_twitter,
            'social_linkedin' => $request->social_linkedin,
        ];

        // In a real app, you'd save this to a settings table or user meta
        // For now, we'll just simulate saving
        $user->update([
            'name' => $request->store_name, // Use store name as display name
            'settings' => json_encode($settings) // Store as JSON in a settings field
        ]);

        return back()->with('success', 'Pengaturan toko berhasil diperbarui');
    }

    /**
     * Update notification settings
     */
    public function updateNotifications(Request $request)
    {
        $request->validate([
            'email_orders' => 'boolean',
            'email_reviews' => 'boolean',
            'email_marketing' => 'boolean',
            'sms_orders' => 'boolean',
            'sms_updates' => 'boolean',
        ]);

        $user = Auth::user();

        $notificationSettings = [
            'email_orders' => $request->boolean('email_orders'),
            'email_reviews' => $request->boolean('email_reviews'),
            'email_marketing' => $request->boolean('email_marketing'),
            'sms_orders' => $request->boolean('sms_orders'),
            'sms_updates' => $request->boolean('sms_updates'),
        ];

        // Save notification settings
        $user->update([
            'notification_settings' => json_encode($notificationSettings)
        ]);

        return back()->with('success', 'Pengaturan notifikasi berhasil diperbarui');
    }

    /**
     * Update payment settings
     */
    public function updatePayment(Request $request)
    {
        $request->validate([
            'bank_name' => 'required_if:payment_method,bank_transfer|string|max:255',
            'account_number' => 'required_if:payment_method,bank_transfer|string|max:50',
            'account_holder' => 'required_if:payment_method,bank_transfer|string|max:255',
            'e_wallet_type' => 'required_if:payment_method,e_wallet|in:dana,ovo,gopay,linkaja',
            'e_wallet_number' => 'required_if:payment_method,e_wallet|string|max:50',
        ]);

        $user = Auth::user();

        $paymentSettings = [
            'bank_name' => $request->bank_name,
            'account_number' => $request->account_number,
            'account_holder' => $request->account_holder,
            'e_wallet_type' => $request->e_wallet_type,
            'e_wallet_number' => $request->e_wallet_number,
        ];

        // Save payment settings
        $user->update([
            'payment_settings' => json_encode($paymentSettings)
        ]);

        return back()->with('success', 'Pengaturan pembayaran berhasil diperbarui');
    }

    /**
     * Delete account
     */
    public function deleteAccount(Request $request)
    {
        $request->validate([
            'password' => 'required',
            'confirm_delete' => 'required|accepted',
        ]);

        $user = Auth::user();

        // Check password
        if (!Hash::check($request->password, $user->password)) {
            return back()->withErrors(['password' => 'Password tidak cocok']);
        }

        // Check if user has active products or orders
        $hasActiveProducts = \App\Models\Product::where('created_by', $user->id)->where('is_active', true)->exists();
        $hasPendingOrders = \App\Models\Order::whereHas('items', function($query) use ($user) {
            $query->whereIn('product_id', \App\Models\Product::where('created_by', $user->id)->pluck('id'));
        })->where('status', 'pending')->exists();

        if ($hasActiveProducts || $hasPendingOrders) {
            return back()->with('error', 'Tidak dapat menghapus akun karena masih ada produk aktif atau pesanan pending');
        }

        // Logout and delete account
        Auth::logout();

        // In a real app, you'd soft delete or anonymize data
        $user->delete();

        return redirect('/')->with('success', 'Akun berhasil dihapus');
    }
}