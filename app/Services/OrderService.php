<?php

namespace App\Services;

use App\Models\Order;
use App\Models\OrderStatus;
use App\Models\OrderType;
use App\Models\User;
use Error;
use Exception;
use Illuminate\Support\Facades\DB;

use function Termwind\renderUsing;

class OrderService
{
    /**
     * Create a new class instance.
     */
    public function __construct()
    {
        //
    }


    public function get(array $filters = [])
    {
        $query = Order::query()
            ->with(['sector', 'type', 'status', 'items', 'owner', 'parentOrder']);

        if (isset($filters['status'])) {
            $query->whereHas('status', fn($q) => $q->where('name', $filters['status']));
        }
        if (isset($filters['sector_id'])) {
            $query->where('sector_id', $filters['sector_id']);
        }

        if (isset($filters['type'])) {
            $query->whereHas('type', fn($q) => $q->where('name', $filters['type']));
        }

        return $query
            ->orderBy('id', 'desc')
            ->paginate(20);
    }


    public function create(array $data, User $user)
    {

        $status = OrderStatus::where('name', OrderStatus::PENDING)->firstOrFail();
        $body = array_merge($data, ['user_id' => $user->id, 'order_status_id' => $status->id]);

        return DB::transaction(function () use ($body) {
            $order = Order::create($body);

            if (isset($body['items'])) {
                $order->items()->createMany($body['items']);

                $total = $order->items()
                    ->selectRaw('SUM(quantity * unit_price) AS total')
                    ->value('total') ?? 0;
                if ($total > 500000) {
                    //Si supera el precio asigno al user admin
                    $order->approval()->create(['user_id' => 1]);
                }
            }


            return $order;
        });
    }


    public function changeStatus(string $statusName, array $data, User $user, Order $order)
    {
        return DB::transaction(function () use ($statusName, $data, $user, $order) {

            //Bloquear tempralmente la orden para evitar carrera en caso que otro ususario intente modificar la misma orden
            $order = Order::where('id', $order->id)
                ->lockForUpdate()
                ->firstOrFail();

            $this->validate($statusName, $order);

            $status = OrderStatus::where('name', $statusName)->firstOrFail();

            $order->update([
                'order_status_id' => $status->id,
                'status_change_reason' => $data['status_change_reason'],
                'status_change_by' => $user->id,
                'status_change_at' => now()
            ]);

            return $order;
        });
    }


    protected function validate(string $statusName, Order $order)
    {
        //Una orden no puede cambiar de estado si esta aprobada o rechazada
        if ($order->status->name !== OrderStatus::PENDING) {
            throw new Exception("Una orden en estado {$order->status->name} no puede cambiar");
        }


        if ($statusName == OrderStatus::APPROVED) {

            //Las ordenes que superan el valor necesitan aprobacion del admin
            if ($order->approval()->whereNull('resolved_at')->exists()) {
                throw new Exception("Requiere aprobacion, valor superior a $500.000");
            }

            //Las ordenes de compra no se aprueban si tiene un parent de mantenimiento en estado pendiente
            $parentPending = $order->parentOrder()
                ->whereHas('type', fn($q) => $q->where('name', OrderType::MAINTENANCE))
                ->whereHas('status', fn($q) => $q->whereIn('name', [OrderStatus::PENDING, OrderStatus::REJECTED]))
                ->exists();
            if ($order->type->name == OrderType::PURCHASE && $parentPending) {
                throw new Exception("Una compra vinculada a mantenimiento no puede aprobarse si el pedido de mantenimiento no está aprobado");
            }

            //Evita duplicar ordenes recientes
            $orderExists = Order::with('status')
                ->whereNot('id', $order->id)
                ->whereHas('status', fn($q) => $q->where('name', OrderStatus::PENDING))
                ->where('sector_id', $order->sector_id)
                ->where('order_type_id', $order->order_type_id)
                ->where('description', $order->description)
                ->where('created_at', '>', now()->subDays(7))
                ->exists();
            if ($orderExists) {
                throw new Exception("Ya existe una orden igual pendiente");
            }
        }
    }
}
