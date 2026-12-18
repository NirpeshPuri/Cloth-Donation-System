<?php

namespace App\Http\Controllers;

use App\Models\Admin;
use App\Models\Cloth;
use App\Models\ClothRequest;
use App\Models\Notification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class RequestController extends Controller
{
    public function store(Request $request)
    {
        try {
            $request->validate([
                'cloth_id' => 'required|exists:clothes,id',
                'quantity' => 'nullable|integer|min:1',
            ]);

            $cloth = Cloth::findOrFail($request->cloth_id);
            $quantity = $request->quantity ?? 1;

            if ($cloth->quantity < $quantity) {
                return response()->json([
                    'success' => false,
                    'message' => 'Not enough stock available',
                ]);
            }

            DB::beginTransaction();

            // Make sure to include ALL required fields
            $clothRequest = ClothRequest::create([
                'receiver_id' => Auth::id(),  // THIS IS REQUIRED - THE USER REQUESTING
                'cloth_id' => $cloth->id,
                'admin_id' => $cloth->admin_id,
                'quantity' => $quantity,
                'status' => 'pending',
            ]);

            // 🔔 NOTIFICATION 1: To User (individual)
            Notification::create([
                'user_id' => Auth::id(),
                'admin_id' => null,
                'message' => '📦 Your request for "'.$cloth->name.'" has been submitted!',
                'type' => 'request',
                'is_read' => false,
                'recipient_type' => 'user',
            ]);

            // 🔔 NOTIFICATION 2: To Admin (grouped by total pending requests)
            $admin = Admin::find($cloth->admin_id);
            if ($admin) {
                // Get total pending requests for this admin
                $totalPending = ClothRequest::where('admin_id', $cloth->admin_id)
                    ->where('status', 'pending')
                    ->count();

                // Get recent request details (last 5)
                $recentRequests = ClothRequest::where('admin_id', $cloth->admin_id)
                    ->where('status', 'pending')
                    ->with('receiver')
                    ->orderBy('created_at', 'desc')
                    ->limit(5)
                    ->get();

                // Build message with total count
                $message = '📋 You have '.$totalPending.' pending request';
                if ($totalPending > 1) {
                    $message .= 's';
                }
                $message .= ' from '.$totalPending.' different user';
                if ($totalPending > 1) {
                    $message .= 's';
                }
                $message .= '.';

                // Check if notification already exists (update instead of create new)
                $existingNotification = Notification::where('admin_id', $admin->id)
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
                        'admin_id' => $admin->id,
                        'message' => $message,
                        'type' => 'request_summary',
                        'is_read' => false,
                        'recipient_type' => 'admin',
                    ]);
                }
            }

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Request submitted successfully!',
            ]);

        } catch (\Exception $e) {
            DB::rollBack();

            return response()->json([
                'success' => false,
                'message' => 'Error: '.$e->getMessage(),
            ]);
        }
    }

    public function myRequests()
    {
        $requests = ClothRequest::with(['cloth', 'admin'])
            ->where('receiver_id', Auth::id())
            ->orderBy('created_at', 'desc')
            ->get();

        return view('user.my-requests', compact('requests'));
    }

    public function cancel($id)
    {
        try {
            \Log::info('Cancel request attempt', [
                'request_id' => $id,
                'user_id' => Auth::id(),
            ]);

            $clothRequest = ClothRequest::where('receiver_id', Auth::id())
                ->where('id', $id)
                ->where('status', 'pending')
                ->with('cloth')
                ->first();

            \Log::info('Request found', ['request' => $clothRequest]);

            // if (! $clothRequest) {
            //     return redirect()->route('user.my-requests')
            //         ->with('error', 'Request not found or cannot be cancelled');
            // }

            // 🔥 GET THE CLOTH NAME BEFORE UPDATING
            $clothName = $clothRequest->cloth ? $clothRequest->cloth->name : 'Item';
            \Log::info('Cloth name retrieved', ['cloth_name' => $clothName]);

            $clothRequest->status = 'cancelled';
            $clothRequest->save();

            // 🔔 NOTIFICATION 1: Notify the user about cancellation
            try {
                $userNotification = Notification::create([
                    'user_id' => Auth::id(),
                    'admin_id' => null,
                    'message' => '❌ Your request for "'.$clothName.'" has been cancelled.',
                    'is_read' => false,
                    'recipient_type' => 'user',
                ]);
                \Log::info('✅ User cancellation notification created', ['notification_id' => $userNotification->id]);
            } catch (\Exception $e) {
                \Log::error('❌ Failed to create user cancellation notification: '.$e->getMessage());
            }

            \Log::info('Request cancelled successfully');

            return redirect()->route('user.my-requests')
                ->with('success', 'Request cancelled successfully');

        } catch (\Exception $e) {
            \Log::error('Cancel error: '.$e->getMessage());

            return redirect()->route('user.my-requests')
                ->with('error', 'Error cancelling request: '.$e->getMessage());
        }
    }
}
