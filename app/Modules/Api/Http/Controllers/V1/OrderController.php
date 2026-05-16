<?php

namespace App\Modules\Api\Http\Controllers\V1;

use App\Http\Requests\Api\CreateOrderRequest;
use App\Http\Resources\OrderResource;
use App\Models\Order;
use App\Services\CartService;
use App\Services\OrderService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class OrderController extends BaseApiController
{
    public function __construct(
        protected CartService $cartService,
        protected OrderService $orderService
    ) {}

    public function store(CreateOrderRequest $request): JsonResponse
    {
        $cart = $this->cartService->getOrCreateCart($request->user());
        try {
            $order = $this->orderService->createFromCart($cart, $request->validated());
        } catch (\InvalidArgumentException $e) {
            return $this->error($e->getMessage(), 422);
        }
        return $this->success(new OrderResource($order->load('items')), 'Order created.', 201);
    }

    public function index(Request $request): JsonResponse
    {
        $orders = Order::where('user_id', $request->user()->id)
            ->with(['items:id,order_id,product_id,product_name,sku,quantity,unit_price,total_price'])
            ->orderByDesc('created_at')
            ->paginate($this->perPage($request));
        return $this->success(OrderResource::collection($orders));
    }

    public function show(Request $request, Order $order): JsonResponse
    {
        if ((int) $order->user_id !== (int) $request->user()->id) {
            abort(404);
        }
        $order->load('items');
        return $this->success(new OrderResource($order));
    }
}
