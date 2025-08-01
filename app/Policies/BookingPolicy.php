<?php

namespace App\Policies;

use App\Models\Booking;
use App\Models\User;
use Illuminate\Auth\Access\Response;

class BookingPolicy
{
    /**
     * Determine whether the user can view any models.
     */
    public function viewAny(User $user): bool
    {
        // All authenticated users can view bookings (filtered by ownership)
        return true;
    }

    /**
     * Determine whether the user can view the model.
     */
    public function view(User $user, Booking $booking): bool
    {
        // Admin and owner can view all bookings
        if ($user->isAdmin() || $user->isOwner()) {
            return true;
        }
        
        // Users can only view their own bookings
        return $user->id === $booking->user_id;
    }

    /**
     * Determine whether the user can create models.
     */
    public function create(User $user): bool
    {
        return $user->isUser();
    }

    /**
     * Determine whether the user can update the model.
     */
    public function update(User $user, Booking $booking): bool
    {
        // Admin can update any booking
        if ($user->isAdmin()) {
            return true;
        }
        
        // Users can only update their own bookings and only if status allows
        return $user->id === $booking->user_id && 
               in_array($booking->status_pemesanan, ['pending_payment', 'paid']);
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, Booking $booking): bool
    {
        return $user->isAdmin();
    }

    /**
     * Determine whether the user can restore the model.
     */
    public function restore(User $user, Booking $booking): bool
    {
        return $user->isAdmin();
    }

    /**
     * Determine whether the user can permanently delete the model.
     */
    public function forceDelete(User $user, Booking $booking): bool
    {
        return $user->isAdmin();
    }

    /**
     * Determine whether the user can cancel the booking.
     */
    public function cancel(User $user, Booking $booking): bool
    {
        // Admin can cancel any booking
        if ($user->isAdmin()) {
            return true;
        }
        
        // Users can cancel their own bookings if status allows
        return $user->id === $booking->user_id && 
               in_array($booking->status_pemesanan, ['pending_payment', 'paid']);
    }

    /**
     * Determine whether the user can reschedule the booking.
     */
    public function reschedule(User $user, Booking $booking): bool
    {
        // Admin can reschedule any booking
        if ($user->isAdmin()) {
            return true;
        }
        
        // Users can reschedule their own bookings if status allows
        return $user->id === $booking->user_id && 
               in_array($booking->status_pemesanan, ['paid']);
    }
}
