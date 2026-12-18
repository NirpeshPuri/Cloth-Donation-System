<?php

namespace App\Http\Controllers;

use App\Models\Admin;
use App\Models\CartItem;
use App\Models\Cloth;
use App\Models\ClothRequest;
use App\Models\Notification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CartController extends Controller
{
    public function add(Request $request)
    {
        $request->validate([
            'cloth_id' => 'required|exists:clothes,id',
            'quantity' => 'required|integer|min:1',
        ]);

        $cloth = Cloth::find($request->cloth_id);

        if ($cloth->quantity < $request->quantity) {
            return response()->json([
                'success' => false,
                'message' => 'Not enough stock available',
            ]);
        }

        $cartItem = CartItem::where('user_id', Auth::id())
            ->where('cloth_id', $request->cloth_id)
            ->first();

        if ($cartItem) {
            $cartItem->quantity += $request->quantity;
            $cartItem->save();
        } else {
            CartItem::create([
                'user_id' => Auth::id(),
                'cloth_id' => $request->cloth_id,
                'quantity' => $request->quantity,
            ]);
        }

        return response()->json([
            'success' => true,
            'message' => 'Item added to cart',
        ]);
    }

    public function index()
    {
        $cartItems = CartItem::with('cloth')
            ->where('user_id', Auth::id())
            ->get();

        $total = $cartItems->sum(function ($item) {
            return $item->quantity;
        });

        return view('user.cart', compact('cartItems', 'total'));
    }

    public function update(Request $request, $id)
    {
        $cartItem = CartItem::where('user_id', Auth::id())->findOrFail($id);
        $cartItem->quantity = $request->quantity;
        $cartItem->save();

        return response()->json(['success' => true]);
    }

    public function remove($id)
    {
        $cartItem = CartItem::where('user_id', Auth::id())->findOrFail($id);
        $cartItem->delete();

        return response()->json(['success' => true]);
    }

    public function count()
    {
        $count = CartItem::where('user_id', Auth::id())->sum('quantity');

        return response()->json(['count' => $count]);
    }

    public function checkout(Request $request)
    {
        $cartItems = CartItem::with('cloth')
            ->where('user_id', Auth::id())
            ->get();

        if ($cartItems->isEmpty()) {
            return redirect()->route('cart.index')->with('error', 'Your cart is empty');
        }

        // Create requests for each cart item
        $clothNames = [];
        foreach ($cartItems as $item) {
            ClothRequest::create([
                'receiver_id' => Auth::id(),
                'cloth_id' => $item->cloth_id,
                'admin_id' => $item->cloth->admin_id,
                'quantity' => $item->quantity,
                'status' => 'pending',
            ]);
            $clothNames[] = $item->cloth->name;
        }

        // 🔔 NOTIFICATION 1: To User (individual) - SAME AS REQUEST CONTROLLER
        $clothNameList = implode(', ', array_unique($clothNames));
        $totalItems = $cartItems->sum('quantity');

        Notification::create([
            'user_id' => Auth::id(),
            'admin_id' => null,
            'message' => '📦 Your cart checkout for "'.$clothNameList.'" ('.$totalItems.' items) has been submitted!',
            'type' => 'request',
            'is_read' => false,
            'recipient_type' => 'user',
        ]);

        // 🔔 NOTIFICATION 2: To Admin (grouped by total pending requests) - SAME AS REQUEST CONTROLLER
        // Group by admin to send one notification per admin
        $adminGroups = [];
        foreach ($cartItems as $item) {
            $adminId = $item->cloth->admin_id;
            if (! isset($adminGroups[$adminId])) {
                $adminGroups[$adminId] = [];
            }
            $adminGroups[$adminId][] = $item->cloth->name;
        }

        foreach ($adminGroups as $adminId => $clothNamesForAdmin) {
            $admin = Admin::find($adminId);
            if ($admin) {
                // Get total pending requests for this admin
                $totalPending = ClothRequest::where('admin_id', $adminId)
                    ->where('status', 'pending')
                    ->count();

                // Build message with total count - SAME AS REQUEST CONTROLLER
                $message = '📋 You have '.$totalPending.' pending request';
                if ($totalPending > 1) {
                    $message .= 's';
                }
                $message .= ' from cart checkout.';

                // Check if notification already exists (update instead of create new) - SAME AS REQUEST CONTROLLER
                $existingNotification = Notification::where('admin_id', $adminId)
                    ->where('type', 'request_summary')
                    ->where('is_read', false)
                    ->first();

                if ($existingNotification) {
                    // Update existing notification
                    $existingNotification->update([
                        'message' => $message,
                        'updated_at' => now(),
                    ]);
                } else {
                    // Create new notification
                    Notification::create([
                        'user_id' => null,
                        'admin_id' => $adminId,
                        'message' => $message,
                        'type' => 'request_summary',
                        'is_read' => false,
                        'recipient_type' => 'admin',
                    ]);
                }
            }
        }

        // Clear cart
        CartItem::where('user_id', Auth::id())->delete();

        return redirect()->route('user.my-requests')->with('success', 'Your requests have been submitted!');
    }

    /**
     * Check which items are in cart
     */
    public function checkItems(Request $request)
    {
        $request->validate([
            'cloth_ids' => 'required|array',
            'cloth_ids.*' => 'exists:clothes,id',
        ]);

        $inCart = CartItem::where('user_id', Auth::id())
            ->whereIn('cloth_id', $request->cloth_ids)
            ->pluck('cloth_id')
            ->toArray();

        return response()->json([
            'in_cart' => $inCart,
        ]);
    }
}
