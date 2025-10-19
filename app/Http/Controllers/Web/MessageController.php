<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Message;
use App\Models\User;
use App\Models\Vacancy;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class MessageController extends Controller
{
    public function __construct()
    {
        // Middleware будет применен через маршруты
    }

    public function index(Request $request)
    {
        $user = Auth::user();
        
        // Получаем всех доступных собеседников в зависимости от роли
        if ($user->isHr()) {
            // HR видит все университеты (пользователей с ролью university)
            $availableUsers = User::where('role', 'university')
                ->where('is_active', true)
                ->with('company')
                ->get();
        } elseif ($user->isUniversity()) {
            // Университеты видят все HR компаний
            $availableUsers = User::where('role', 'hr')
                ->where('is_active', true)
                ->with('company')
                ->get();
        } elseif ($user->isAdmin()) {
            // Админ видит всех активных пользователей
            $availableUsers = User::whereIn('role', ['hr', 'university'])
                ->where('is_active', true)
                ->where('id', '!=', $user->id)
                ->with('company')
                ->get();
        } else {
            $availableUsers = collect();
        }

        // Получаем последние сообщения с каждым пользователем
        $conversations = [];
        foreach ($availableUsers as $otherUser) {
            $lastMessage = Message::betweenUsers($user->id, $otherUser->id)
                ->latest()
                ->first();
            
            $unreadCount = Message::where('sender_id', $otherUser->id)
                ->where('recipient_id', $user->id)
                ->where('is_read', false)
                ->count();

            $conversations[] = [
                'user' => $otherUser,
                'last_message' => $lastMessage,
                'unread_count' => $unreadCount,
                'last_activity' => $lastMessage ? $lastMessage->created_at : null,
            ];
        }

        // Сортируем: сначала с непрочитанными, потом по последней активности
        usort($conversations, function($a, $b) {
            // Сначала сортируем по наличию непрочитанных сообщений
            if ($a['unread_count'] > 0 && $b['unread_count'] == 0) return -1;
            if ($a['unread_count'] == 0 && $b['unread_count'] > 0) return 1;
            
            // Затем по последней активности
            if (!$a['last_activity'] && !$b['last_activity']) return 0;
            if (!$a['last_activity']) return 1;
            if (!$b['last_activity']) return -1;
            return $b['last_activity'] <=> $a['last_activity'];
        });

        return view("messages.index", compact("conversations"));
    }

    public function sent(Request $request)
    {
        $user = Auth::user();
        
        $messages = Message::where("sender_id", $user->id)
            ->with(["recipient", "relatedVacancy", "relatedApplication"])
            ->orderBy("created_at", "desc")
            ->paginate(15);

        return view("messages.sent", compact("messages"));
    }

    public function show(Message $message)
    {
        $user = Auth::user();
        
        // Проверяем, что пользователь является отправителем или получателем
        if ($message->sender_id !== $user->id && $message->recipient_id !== $user->id) {
            abort(403, 'Доступ запрещен');
        }
        
        // Если пользователь - получатель, отмечаем сообщение как прочитанное
        if ($message->recipient_id === $user->id) {
            $message->markAsRead();
        }

        return view("messages.show", compact("message"));
    }

    public function conversation(Request $request, User $user, ?Vacancy $vacancy = null)
    {
        $currentUser = Auth::user();
        
        // Получаем все сообщения между пользователями
        $query = Message::betweenUsers($currentUser->id, $user->id);
        
        if ($vacancy) {
            $query->where('related_vacancy_id', $vacancy->id);
        }
        
        $messages = $query->with(['sender', 'recipient', 'relatedVacancy'])
            ->orderBy('created_at', 'asc')
            ->get();
        
        // Отмечаем непрочитанные сообщения от собеседника как прочитанные
        Message::where('sender_id', $user->id)
            ->where('recipient_id', $currentUser->id)
            ->where('is_read', false)
            ->update([
                'is_read' => true,
                'read_at' => now(),
            ]);

        return view("messages.conversation", compact("messages", "user", "vacancy"));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'recipient_id' => 'required|exists:users,id',
            'subject' => 'nullable|string|max:255',
            'body' => 'required|string',
            'related_vacancy_id' => 'nullable|exists:vacancies,id',
            'related_application_id' => 'nullable|exists:applications,id',
        ]);

        $message = Message::create([
            'sender_id' => Auth::id(),
            'recipient_id' => $validated['recipient_id'],
            'subject' => $validated['subject'] ?? null,
            'body' => $validated['body'],
            'related_vacancy_id' => $validated['related_vacancy_id'] ?? null,
            'related_application_id' => $validated['related_application_id'] ?? null,
        ]);

        // Логирование
        activity()
            ->causedBy(Auth::user())
            ->performedOn($message)
            ->log('Отправлено сообщение пользователю: ' . $message->recipient->full_name);

        return redirect()->back()->with('success', 'Сообщение успешно отправлено');
    }

    public function markAsRead(Message $message)
    {
        $user = Auth::user();
        
        // Проверяем, что пользователь является получателем
        if ($message->recipient_id !== $user->id) {
            abort(403, 'Доступ запрещен');
        }
        
        $message->markAsRead();
        
        return response()->json(['success' => true]);
    }

    public function unreadCount()
    {
        $user = Auth::user();
        $count = Message::where("recipient_id", $user->id)->where("is_read", false)->count();
        
        return response()->json(["count" => $count]);
    }

    /**
     * Get new messages for a conversation (AJAX polling).
     */
    public function getNewMessages(Request $request, User $user)
    {
        $currentUser = Auth::user();
        $lastMessageId = $request->input('last_message_id', 0);

        // Получаем только новые сообщения после last_message_id
        $messages = Message::betweenUsers($currentUser->id, $user->id)
            ->where('id', '>', $lastMessageId)
            ->with(['sender', 'recipient'])
            ->orderBy('created_at', 'asc')
            ->get();

        // Отмечаем входящие сообщения как прочитанные
        Message::where('sender_id', $user->id)
            ->where('recipient_id', $currentUser->id)
            ->where('is_read', false)
            ->where('id', '>', $lastMessageId)
            ->update([
                'is_read' => true,
                'read_at' => now(),
            ]);

        return response()->json([
            'messages' => $messages->map(function($message) use ($currentUser) {
                return [
                    'id' => $message->id,
                    'sender_id' => $message->sender_id,
                    'recipient_id' => $message->recipient_id,
                    'subject' => $message->subject,
                    'body' => $message->body,
                    'is_read' => $message->is_read,
                    'created_at' => $message->created_at->format('H:i'),
                    'is_mine' => $message->sender_id === $currentUser->id,
                ];
            }),
        ]);
    }

    /**
     * Send message via AJAX.
     */
    public function sendAjax(Request $request)
    {
        $validated = $request->validate([
            'recipient_id' => 'required|exists:users,id',
            'subject' => 'nullable|string|max:255',
            'body' => 'required|string',
            'related_vacancy_id' => 'nullable|exists:vacancies,id',
            'related_application_id' => 'nullable|exists:applications,id',
        ]);

        $message = Message::create([
            'sender_id' => Auth::id(),
            'recipient_id' => $validated['recipient_id'],
            'subject' => $validated['subject'] ?? null,
            'body' => $validated['body'],
            'related_vacancy_id' => $validated['related_vacancy_id'] ?? null,
            'related_application_id' => $validated['related_application_id'] ?? null,
        ]);

        // Логирование
        activity()
            ->causedBy(Auth::user())
            ->performedOn($message)
            ->log('Отправлено сообщение пользователю: ' . $message->recipient->full_name);

        return response()->json([
            'success' => true,
            'message' => [
                'id' => $message->id,
                'sender_id' => $message->sender_id,
                'recipient_id' => $message->recipient_id,
                'subject' => $message->subject,
                'body' => $message->body,
                'is_read' => $message->is_read,
                'created_at' => $message->created_at->format('H:i'),
                'is_mine' => true,
            ],
        ]);
    }
}
