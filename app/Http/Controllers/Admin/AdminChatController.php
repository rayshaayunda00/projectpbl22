<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Chat;
use App\Models\ChatMessage;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use App\Services\NotificationService; // TAMBAH INI

class AdminChatController extends Controller
{
     public function index(Request $request)
    {
        $query = Chat::with(['user', 'latestMessage', 'product']);

        // Filter unresolved
        if ($request->has('unresolved') && $request->unresolved) {
            $query->unresolved();
        }

        // Filter unread
        if ($request->has('unread') && $request->unread) {
            $query->hasUnreadAdmin();
        }

        $chats = $query->latest('last_message_at')->paginate(20);
        
        // Hitung statistik
        $totalChats = Chat::count();
        $activeChats = Chat::unresolved()->count();
        $unreadCount = Chat::hasUnreadAdmin()->count();
        $resolvedChats = Chat::where('is_resolved', true)->count();

        return view('admin.chat_customer.index', compact(
            'chats', 
            'unreadCount',
            'totalChats',
            'activeChats', 
            'resolvedChats'
        ));
    }

    public function show(Chat $chat)
    {
        $chat->load(['user', 'messages.sender', 'product']);
        
        // Mark messages as read for admin
        $chat->markAsReadForAdmin();

        return view('admin.chat_customer.show', compact('chat'));
    }

    public function sendMessage(Request $request, Chat $chat)
    {
        $validator = Validator::make($request->all(), [
            'message' => 'required|string|min:1|max:1000'
        ], [
            'message.required' => 'Pesan tidak boleh kosong',
            'message.min' => 'Pesan tidak boleh kosong'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'error' => $validator->errors()->first()
            ], 422);
        }

        try {
            DB::transaction(function() use ($request, $chat) {
                $message = ChatMessage::create([
                    'chat_id' => $chat->id,
                    'sender_id' => Auth::id(),
                    'message' => trim($request->message),
                    'type' => 'text',
                    'is_read' => false
                ]);

                // Update chat last message and unread count for customer
                $chat->update([
                    'last_message_at' => now(),
                    'unread_customer_count' => DB::raw('unread_customer_count + 1')
                ]);

                // TAMBAH NOTIFIKASI: Admin membalas chat ke customer
                try {
                    NotificationService::createChatNotification(
                        $chat->user_id,
                        'Admin',
                        $chat->id
                    );
                } catch (\Exception $e) {
                    \Log::error('Error creating chat notification: ' . $e->getMessage());
                }
            });

            return response()->json([
                'success' => true,
                'message' => 'Pesan berhasil dikirim'
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'error' => 'Terjadi kesalahan saat mengirim pesan'
            ], 500);
        }
    }

    public function markAsResolved(Chat $chat)
    {
        $chat->update(['is_resolved' => true]);
        
        // TAMBAH NOTIFIKASI: Chat ditandai selesai
        try {
            NotificationService::createCustomNotification(
                $chat->user_id,
                'chat',
                'Chat Selesai',
                'Chat dengan admin telah ditandai sebagai selesai',
                ['chat_id' => $chat->id]
            );
        } catch (\Exception $e) {
            \Log::error('Error creating resolved chat notification: ' . $e->getMessage());
        }
        
        return redirect()->back()->with('success', 'Chat telah ditandai sebagai selesai.');
    }

    public function markAsUnresolved(Chat $chat)
    {
        $chat->update(['is_resolved' => false]);
        
        // TAMBAH NOTIFIKASI: Chat ditandai belum selesai
        try {
            NotificationService::createCustomNotification(
                $chat->user_id,
                'chat',
                'Chat Dibuka Kembali',
                'Chat dengan admin telah dibuka kembali',
                ['chat_id' => $chat->id]
            );
        } catch (\Exception $e) {
            \Log::error('Error creating unresolved chat notification: ' . $e->getMessage());
        }
        
        return redirect()->back()->with('success', 'Chat telah ditandai sebagai belum selesai.');
    }

    public function deleteMessage(ChatMessage $message)
    {
        if ($message->sender_id !== Auth::id()) {
            abort(403, 'Unauthorized action.');
        }

        $message->delete();

        // Update last message timestamp if needed
        $chat = $message->chat;
        $latestMessage = $chat->messages()->latest()->first();
        $chat->update([
            'last_message_at' => $latestMessage ? $latestMessage->created_at : $chat->created_at
        ]);

        return redirect()->back()->with('success', 'Pesan berhasil dihapus.');
    }

    public function getUnreadCount()
    {
        $unreadCount = Chat::hasUnreadAdmin()->count();
        return response()->json(['unread_count' => $unreadCount]);
    }

    public function getChatMessages(Chat $chat)
    {
        $messages = $chat->messages()
                        ->with('sender')
                        ->orderBy('created_at', 'asc')
                        ->get()
                        ->map(function($message) {
                            return [
                                'id' => $message->id,
                                'message' => $message->message,
                                'sender_id' => $message->sender_id,
                                'sender_role' => $message->sender->role,
                                'sender_name' => $message->sender->name,
                                'sender_photo' => $message->sender->photo,
                                'is_read' => $message->is_read,
                                'created_at' => $message->created_at->format('H:i'),
                                'time_ago' => $message->created_at->diffForHumans(),
                                'full_date' => $message->created_at->format('d M Y, H:i')
                            ];
                        });

        return response()->json([
            'success' => true,
            'messages' => $messages
        ]);
    }
    
    public function markAllAsRead(Request $request)
    {
        try {
            DB::transaction(function() {
                // Reset unread count for all chats
                Chat::where('unread_admin_count', '>', 0)->update([
                    'unread_admin_count' => 0
                ]);

                // Mark all messages from customers as read
                $adminId = Auth::id();
                ChatMessage::whereHas('chat', function($query) use ($adminId) {
                    $query->where('admin_id', $adminId)
                          ->orWhereNull('admin_id');
                })
                ->where('is_read', false)
                ->whereHas('sender', function($query) {
                    $query->where('role', 'pengguna'); // Hanya pesan dari customer
                })
                ->update(['is_read' => true]);
            });

            return response()->json([
                'success' => true,
                'message' => 'Semua pesan telah ditandai sebagai sudah dibaca',
                'unread_count' => 0
            ]);

        } catch (\Exception $e) {
            \Log::error('Error marking all chats as read: ' . $e->getMessage());
            
            return response()->json([
                'success' => false,
                'error' => 'Terjadi kesalahan saat menandai pesan sebagai sudah dibaca'
            ], 500);
        }
    }
    
    // TAMBAH METHOD BARU: Start new chat dengan customer
    public function startNewChat(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'user_id' => 'required|exists:users,id',
            'product_id' => 'nullable|exists:products,id',
            'subject' => 'required|string|max:255',
            'message' => 'required|string|min:1|max:1000'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'error' => $validator->errors()->first()
            ], 422);
        }

        try {
            DB::transaction(function() use ($request) {
                // Cari atau buat chat baru
                $chat = Chat::firstOrCreate([
                    'user_id' => $request->user_id,
                    'admin_id' => Auth::id(),
                    'product_id' => $request->product_id
                ], [
                    'subject' => $request->subject,
                    'last_message_at' => now()
                ]);

                // Buat pesan pertama dari admin
                ChatMessage::create([
                    'chat_id' => $chat->id,
                    'sender_id' => Auth::id(),
                    'message' => trim($request->message),
                    'type' => 'text',
                    'is_read' => false
                ]);

                // Update unread count untuk customer
                $chat->update([
                    'unread_customer_count' => DB::raw('unread_customer_count + 1')
                ]);

                // TAMBAH NOTIFIKASI: Admin memulai chat baru
                try {
                    NotificationService::createChatNotification(
                        $chat->user_id,
                        'Admin',
                        $chat->id
                    );
                } catch (\Exception $e) {
                    \Log::error('Error creating new chat notification: ' . $e->getMessage());
                }
            });

            return response()->json([
                'success' => true,
                'message' => 'Chat baru berhasil dimulai'
            ]);

        } catch (\Exception $e) {
            \Log::error('Error starting new chat: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'error' => 'Terjadi kesalahan saat memulai chat'
            ], 500);
        }
    }
}