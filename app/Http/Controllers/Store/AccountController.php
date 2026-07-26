<?php

namespace App\Http\Controllers\Store;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class AccountController extends Controller
{
    public function profile(Request $request): View
    {
        return view('store.account.profile', ['user' => $request->user()]);
    }

    public function updateProfile(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'phone' => ['nullable', 'string', 'max:30'],
            'avatar' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'remove_avatar' => ['nullable', 'boolean'],
        ]);

        $user = $request->user();
        $data = [
            'name' => $validated['name'],
            'phone' => $validated['phone'] ?? null,
        ];

        if ($request->boolean('remove_avatar') && $user->avatar) {
            $this->deleteAvatarFile($user->avatar);
            $data['avatar'] = null;
        } elseif ($request->hasFile('avatar')) {
            if ($user->avatar) {
                $this->deleteAvatarFile($user->avatar);
            }
            $data['avatar'] = $request->file('avatar')->store('avatars', 'public');
        }

        $user->update($data);

        return redirect()->route('account.profile')->with('status', __('Profile updated.'));
    }

    private function deleteAvatarFile(?string $path): void
    {
        if (! $path || str_starts_with($path, 'http://') || str_starts_with($path, 'https://')) {
            return;
        }

        if (str_starts_with($path, 'images/')) {
            $absolute = public_path($path);
            if (is_file($absolute)) {
                @unlink($absolute);
            }

            return;
        }

        if (Storage::disk('public')->exists($path)) {
            Storage::disk('public')->delete($path);
        }
    }

    public function orders(Request $request): View
    {
        $orders = $request->user()->orders()->with('items')->orderByDesc('created_at')->paginate(10);

        return view('store.account.orders', ['orders' => $orders]);
    }

    public function orderShow(Request $request, Order $order): View|RedirectResponse
    {
        if ((int) $order->user_id !== (int) $request->user()->id) {
            abort(404);
        }
        $order->load('items');

        return view('store.account.order-show', ['order' => $order]);
    }

    public function wishlist(Request $request): View
    {
        $products = $request->user()->wishlistProducts()->with(['category', 'media'])->paginate(12);

        return view('store.account.wishlist', ['products' => $products]);
    }

    public function reviews(Request $request): View
    {
        $reviews = $request->user()->reviews()->with('reviewable')->orderByDesc('created_at')->paginate(10);

        return view('store.account.reviews', ['reviews' => $reviews]);
    }
}
