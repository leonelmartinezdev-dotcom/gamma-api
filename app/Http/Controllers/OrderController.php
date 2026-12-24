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
        $orders = $this->orderService->get($request->validated());
        return OrderResource::collection($orders);
    }


    public function store(StoreOrderRequest $request)
    {
        $order = $this->orderService->create($request->validated(), $request->user());

        return new OrderResource($order->load(['items', 'sector', 'type', 'status', 'owner', 'parentOrder']));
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
