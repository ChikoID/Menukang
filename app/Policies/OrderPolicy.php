<?php

namespace App\Policies;

use App\Enums\OrderStatus;
use App\Models\Order;
use App\Models\User;

class OrderPolicy
{
    /**
     * Admins see every order; customers and workers only see a list of their own
     * (the controller scopes the query).
     */
    public function viewAny(User $user): bool
    {
        return in_array($user->role, ['admin', 'pelanggan', 'tukang'], true);
    }

    /**
     * The customer who placed the order, the worker it was sent to, or an admin.
     */
    public function view(User $user, Order $order): bool
    {
        return $user->role === 'admin'
            || $order->isPlacedBy($user)
            || $order->isAssignedTo($user);
    }

    /**
     * Only customers place orders.
     */
    public function create(User $user): bool
    {
        return $user->role === 'pelanggan';
    }

    /**
     * The customer may change the request until the worker has responded.
     */
    public function update(User $user, Order $order): bool
    {
        return $order->isPlacedBy($user)
            && in_array($order->status, [OrderStatus::Draft, OrderStatus::Pending], true);
    }

    /**
     * Only an unsent draft can be deleted; anything sent is cancelled instead, so it stays on record.
     */
    public function delete(User $user, Order $order): bool
    {
        return $order->isPlacedBy($user) && $order->status === OrderStatus::Draft;
    }

    /**
     * The assigned worker accepts or rejects a pending request.
     */
    public function respond(User $user, Order $order): bool
    {
        return $order->isAssignedTo($user) && $order->status === OrderStatus::Pending;
    }

    /**
     * The assigned worker writes or revises the itemised offer while the request is open.
     * Once the customer approved it, the agreement can no longer be changed.
     */
    public function makeOffer(User $user, Order $order): bool
    {
        return $order->isAssignedTo($user)
            && in_array($order->status, [OrderStatus::Pending, OrderStatus::Approved], true)
            && $order->offer?->isApproved() !== true;
    }

    /**
     * The customer may approve the worker's offer while the order is approved and an unapproved
     * offer exists. The lock on unacknowledged technical notes is enforced by AcceptOfferRequest:
     * every note must be ticked in the same submit.
     */
    public function acceptOffer(User $user, Order $order): bool
    {
        return $order->isPlacedBy($user)
            && $order->status === OrderStatus::Approved
            && $order->offer !== null
            && ! $order->offer->isApproved();
    }

    /**
     * The customer records a payment (DP, instalment, or settlement) once the price is agreed,
     * as long as something is still left to pay.
     */
    public function recordPayment(User $user, Order $order): bool
    {
        return $order->isPlacedBy($user)
            && in_array($order->status, [OrderStatus::Agreed, OrderStatus::Processing], true)
            && $order->payableAmount() > 0;
    }

    /**
     * The assigned worker confirms that the money arrived (fills payments.confirmed_at).
     */
    public function confirmPayment(User $user, Order $order): bool
    {
        return $order->isAssignedTo($user)
            && in_array($order->status, [OrderStatus::Agreed, OrderStatus::Processing], true);
    }

    /**
     * The assigned worker starts the agreed work.
     */
    public function startWork(User $user, Order $order): bool
    {
        return $order->isAssignedTo($user) && $order->status === OrderStatus::Agreed;
    }

    /**
     * The assigned worker marks the work completed, only when nothing is left to pay
     * (confirmed payments cover the agreed price).
     */
    public function complete(User $user, Order $order): bool
    {
        return $order->isAssignedTo($user)
            && $order->status === OrderStatus::Processing
            && $order->remainingAmount() === 0
            && ! $order->changeRequests->contains->isPending();
    }

    /**
     * The assigned worker proposes a change (e.g. hidden damage found) after the price was agreed
     * and before the work is completed.
     */
    public function requestChange(User $user, Order $order): bool
    {
        return $order->isAssignedTo($user)
            && in_array($order->status, [OrderStatus::Agreed, OrderStatus::Processing], true);
    }

    /**
     * The customer approves or rejects a change while the order is still in progress.
     */
    public function respondToChange(User $user, Order $order): bool
    {
        return $order->isPlacedBy($user)
            && in_array($order->status, [OrderStatus::Agreed, OrderStatus::Processing], true);
    }

    /**
     * The assigned worker posts progress on the timeline while the job is agreed or running.
     */
    public function logProgress(User $user, Order $order): bool
    {
        return $order->isAssignedTo($user)
            && in_array($order->status, [OrderStatus::Agreed, OrderStatus::Processing], true);
    }

    /**
     * Only the customer, only once the work is completed. "Only once" is enforced by
     * StoreReviewRequest (unique:reviews,order_id) and the unique index on reviews.order_id.
     */
    public function review(User $user, Order $order): bool
    {
        return $order->isPlacedBy($user) && $order->status === OrderStatus::Completed;
    }

    /**
     * Either party may cancel before the work starts (e.g. the customer found someone else,
     * or the worker fell ill). Once processing, the order can no longer be cancelled here.
     */
    public function cancel(User $user, Order $order): bool
    {
        return ($order->isPlacedBy($user) || $order->isAssignedTo($user))
            && $order->status->canTransitionTo(OrderStatus::Cancelled);
    }
}
