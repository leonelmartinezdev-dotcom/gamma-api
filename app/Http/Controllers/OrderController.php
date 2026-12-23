<?php

namespace App\Http\Controllers;

use App\Http\Requests\Order\ApproveOrderRequest;
use App\Http\Requests\Order\IndexOrderRequest;
use App\Http\Requests\Order\RejectOrderRequest;
use App\Http\Requests\Order\StoreOrderRequest;
use App\Http\Resources\OrderResource;
use App\Models\Order;
use App\Models\OrderStatus;
use App\Services\OrderService;
use Illuminate\Http\Request;

class OrderController extends Controller
{

    public function __construct(private OrderService $orderService) {}

    public function index(IndexOrderRequest $request)
    {

        $query = Order::query()
            ->with(['sector', 'type', 'status', 'items', 'owner']);

        if ($request->filled('status')) {
            $query->whereHas('status', fn($q) => $q->where('name', $request->status));
        }
        if ($request->filled('sector_id')) {
            $query->where('sector_id', $request->sector_id);
        }

        if ($request->filled('type')) {
            $query->whereHas('type', fn($q) => $q->where('name', $request->type));
        }

        $orders = $query->get();
        return OrderResource::collection($orders);
    }


    public function store(StoreOrderRequest $request)
    {
        $order = $this->orderService->create($request->validated(), $request->user());

        return new OrderResource($order->load(['items', 'sector', 'type', 'status', 'owner']));
    }


    public function reject(RejectOrderRequest $request, Order $order)
    {
        try {
            $order = $this->orderService->changeStatus(OrderStatus::REJECTED, $request->validated(), $request->user(), $order);

            return new OrderResource($order->load(['sector', 'type', 'status', 'items', 'owner']));
        } catch (\Exception $e) {
            return response()->json([
                'message' => $e->getMessage(),
            ], 422);
        }
    }

    public function approve(ApproveOrderRequest $request, Order $order)
    {
        try {
            $order = $this->orderService->changeStatus(OrderStatus::APPROVED, $request->validated(), $request->user(), $order);

            return new OrderResource($order->load(['sector', 'type', 'status', 'items', 'owner']));
        } catch (\Exception $e) {
            return response()->json([
                'message' => $e->getMessage(),
            ], 422);
        }
    }
}
