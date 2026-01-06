<?php

namespace App\Http\Controllers;

use App\Models\Chat;
use App\Models\ChatMessage;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;
use App\Services\NotificationService; // TAMBAH INI

class ChatController extends Controller
{
    public function index()
    {
        $customerId = Auth::id();
        
        $chats = Chat::with(['latestMessage', 'admin', 'product'])
                    ->where('user_id', $customerId)
                    ->latest('last_message_at')
                    ->paginate(15);

        return view('chat.index', compact('chats'));
    }

    /**
     * Method untuk menampilkan list chat (tanpa parameter)
     */
    public function roomList()
    {
        $customerId = Auth::id();
        
        // Ambil chat terbaru atau redirect ke chat list
        $latestChat = Chat::where('user_id', $customerId)
                         ->latest('last_message_at')
                         ->first();

        if ($latestChat) {
            return redirect()->route('chat.room', ['chat_id' => $latestChat->id]);
        } else {
            return redirect()->route('chat.index');
        }
    }

   public function startChat($product_id)
{
    Log::info('=== START CHAT PROCESS ===');
    Log::info('Product ID: ' . $product_id);
    Log::info('User ID: ' . Auth::id());

    $admin = User::where('role', 'admin')->first();

    if (!$admin) {
        Log::error('Admin not found');
        return redirect()->back()->with('error', 'Admin belum tersedia.');
    }

    $customerId = Auth::id();
    
    if (!$customerId) {
        return redirect()->route('login')->with('error', 'Silakan login terlebih dahulu.');
    }

    // Cari chat sebelumnya
    $chat = Chat::where('user_id', $customerId)
                ->where('admin_id', $admin->id)
                ->where('product_id', $product_id)
                ->first();

    // Jika chat sudah ada, gunakan yang lama
    if ($chat) {
        return redirect()->route('chat.room', ['chat_id' => $chat->id]);
    }

    // Kalau belum ada, buat baru + kirim pesan otomatis
    try {
        // Buat chat baru dengan timestamp sekarang
        $chat = Chat::create([
            'user_id' => $customerId,
            'admin_id' => $admin->id,
            'product_id' => $product_id,
            'subject' => 'Pertanyaan tentang produk',
            'last_message_at' => now(),
            'created_at' => now(), // Pastikan created_at sekarang
            'updated_at' => now()  // Pastikan updated_at sekarang
        ]);

        // Pesan otomatis dari admin dengan timestamp sekarang
        $autoMessage = "Hi " . Auth::user()->name . "! 👋\n\nTerima kasih telah menghubungi kami. Ada yang bisa saya bantu mengenai produk ini?";
        
        $message = ChatMessage::create([
            'chat_id' => $chat->id,
            'sender_id' => $admin->id,
            'message' => $autoMessage,
            'type' => 'text',
            'is_read' => false,
            'created_at' => now(), // TIMESTAMP SEKARANG
            'updated_at' => now()  // TIMESTAMP SEKARANG
        ]);

        // Log untuk debug
        Log::info('Chat created at: ' . $chat->created_at);
        Log::info('First message created at: ' . $message->created_at);

        // TAMBAH NOTIFIKASI: Chat baru dibuat
        NotificationService::createChatNotification(
            $customerId,
            'Admin',
            $chat->id
        );

    } catch (\Exception $e) {
        Log::error('Error in startChat: ' . $e->getMessage());
        return redirect()->back()->with('error', 'Gagal memulai chat. Silakan coba lagi.');
    }

    return redirect()->route('chat.room', ['chat_id' => $chat->id]);
}

    public function room($chat_id)
    {
        $customerId = Auth::id();
        
        $chat = Chat::with(['messages.sender', 'product', 'admin'])
                   ->findOrFail($chat_id);

        // Check authorization
        if ($chat->user_id != $customerId) {
            abort(403);
        }

        // Mark messages as read for customer
        $chat->markAsReadForCustomer();

        return view('chat.room', compact('chat'));
    }

    public function send(Request $request)
    {
        try {
            // Validasi input
            $validator = Validator::make($request->all(), [
                'chat_id' => 'required|exists:chats,id',
                'message' => 'required|string|min:1|max:1000'
            ]);

            if ($validator->fails()) {
                throw new \Exception($validator->errors()->first());
            }

            $chatId = $request->input('chat_id');
            $messageText = trim($request->input('message'));

            $customerId = Auth::id();
            
            // Cari chat
            $chat = Chat::find($chatId);
            if (!$chat) {
                throw new \Exception("Chat tidak ditemukan");
            }

            // Check authorization
            if ($chat->user_id != $customerId) {
                throw new \Exception("Anda tidak memiliki akses ke chat ini");
            }

            // Buat pesan
            $message = ChatMessage::create([
                'chat_id' => $chat->id,
                'sender_id' => $customerId,
                'message' => $messageText,
                'type' => 'text',
                'is_read' => false
            ]);

            // Update chat
            $chat->update([
                'last_message_at' => now(),
                'unread_admin_count' => DB::raw('unread_admin_count + 1')
            ]);

            // TAMBAH NOTIFIKASI: Pesan baru dikirim ke admin
            if ($customerId !== $chat->admin_id) {
                NotificationService::createChatNotification(
                    $chat->admin_id,
                    Auth::user()->name,
                    $chat->id
                );
            }

            return response()->json([
                'success' => true, 
                'message_id' => $message->id,
                'message' => $messageText,
                'created_at' => $message->created_at->format('H:i • d M')
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false, 
                'error' => $e->getMessage()
            ], 500);
        }
    }

    public function getUnreadCount()
    {
        $customerId = Auth::id();
        
        $unreadCount = Chat::where('user_id', $customerId)
                          ->sum('unread_customer_count');

        return response()->json(['unread_count' => $unreadCount]);
    }

    // Method untuk mendapatkan pesan terbaru (AJAX)
    public function getMessages($chat_id)
    {
        try {
            $customerId = Auth::id();
            
            $chat = Chat::with(['messages.sender'])->findOrFail($chat_id);

            // Check authorization
            if ($chat->user_id != $customerId) {
                abort(403);
            }

            $messages = $chat->messages()->with('sender')->get()->map(function($message) {
                return [
                    'id' => $message->id,
                    'message' => $message->message,
                    'sender_id' => $message->sender_id,
                    'sender_role' => $message->sender->role,
                    'created_at' => $message->created_at->format('H:i • d M'),
                    'is_read' => $message->is_read
                ];
            });

            return response()->json([
                'success' => true,
                'messages' => $messages
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'error' => $e->getMessage()
            ], 500);
        }
    }
}