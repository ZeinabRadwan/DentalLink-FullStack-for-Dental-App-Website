<?php

namespace App\Modules\Admin\Http\Controllers;

use App\Models\WishlistItem;
use Illuminate\Http\Request;
use Illuminate\View\View;

class WishlistController extends BaseAdminController
{
    public function index(Request $request): View
    {
        $query = WishlistItem::query()->with(['user:id,name,email', 'product:id,name,slug,price']);

        if ($request->filled('user_id')) {
            $query->where('user_id', $request->user_id);
        }
        if ($request->filled('product_id')) {
            $query->where('product_id', $request->product_id);
        }

        $items = $query->orderByDesc('created_at')->paginate(30)->withQueryString();
        return $this->view('wishlist.index', compact('items'));
    }
}
