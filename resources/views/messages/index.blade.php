@extends('layouts.app')

@section('title', 'Сообщения')

@section('content')
<div class="messages-container">
    <div class="messages-header">
        <div class="messages-header-content">
            <div class="messages-header-title">
                <span class="material-icons">chat</span>
                <h1>Сообщения</h1>
            </div>
            <div class="messages-header-subtitle">
                @if(auth()->user()->isHr())
                    Общайтесь с представителями университетов
                @elseif(auth()->user()->isUniversity())
                    Общайтесь с представителями компаний
                @else
                    Все ваши диалоги
                @endif
            </div>
        </div>
    </div>

    <div class="messages-content">
        <!-- Список диалогов -->
        <div class="conversations-list">
            <div class="conversations-list-header">
                <h3>
                    <span class="material-icons">forum</span>
                    Диалоги ({{ count($conversations) }})
                </h3>
            </div>

            @if(count($conversations) > 0)
                <div class="conversations-items">
                    @foreach($conversations as $conversation)
                        @php
                            $otherUser = $conversation['user'];
                            $lastMessage = $conversation['last_message'];
                            $unreadCount = $conversation['unread_count'];
                        @endphp
                        
                        <a href="{{ route('messages.conversation', ['user' => $otherUser->id]) }}" 
                           class="conversation-item {{ $unreadCount > 0 ? 'has-unread' : '' }}">
                            
                            <div class="conversation-avatar">
                                <div class="avatar-circle {{ $unreadCount > 0 ? 'avatar-active' : '' }}">
                                    <span class="material-icons">
                                        @if($otherUser->role === 'hr')
                                            business
                                        @elseif($otherUser->role === 'university')
                                            school
                                        @else
                                            person
                                        @endif
                                    </span>
                                </div>
                                @if($unreadCount > 0)
                                    <span class="unread-badge">{{ $unreadCount }}</span>
                                @endif
                            </div>

                            <div class="conversation-content">
                                <div class="conversation-header">
                                    <div class="conversation-name">
                                        {{ $otherUser->full_name }}
                                    </div>
                                    @if($lastMessage)
                                        <div class="conversation-time">
                                            {{ $lastMessage->created_at->diffForHumans() }}
                                        </div>
                                    @endif
                                </div>
                                
                                <div class="conversation-company">
                                    @if($otherUser->company)
                                        <span class="material-icons">apartment</span>
                                        {{ $otherUser->company->name }}
                                    @else
                                        <span class="material-icons">{{ $otherUser->role === 'hr' ? 'business' : 'school' }}</span>
                                        {{ $otherUser->role === 'hr' ? 'HR' : 'Университет' }}
                                    @endif
                                </div>

                                <div class="conversation-preview">
                                    @if($lastMessage)
                                        <span class="{{ $lastMessage->sender_id === auth()->id() ? 'preview-sent' : '' }}">
                                            @if($lastMessage->sender_id === auth()->id())
                                                @if($lastMessage->is_read)
                                                    <span class="preview-check-double">✓✓</span>
                                                @else
                                                    <span class="preview-check-single">✓</span>
                                                @endif
                                                Вы: 
                                            @endif
                                            {{ Str::limit($lastMessage->body, 60) }}
                                        </span>
                                    @else
                                        <span class="preview-empty">
                                            <span class="material-icons">chat_bubble_outline</span>
                                            Начните диалог
                                        </span>
                                    @endif
                                </div>
                            </div>

                            <div class="conversation-arrow">
                                <span class="material-icons">chevron_right</span>
                            </div>
                        </a>
                    @endforeach
                </div>
            @else
                <div class="conversations-empty">
                    <span class="material-icons">forum</span>
                    <h3>Нет доступных собеседников</h3>
                    <p>Пока нет пользователей для общения</p>
                </div>
            @endif
        </div>
    </div>
</div>

<style>
.messages-container {
    max-width: 1200px;
    margin: 0 auto;
    padding: 24px;
}

.messages-header {
    background: linear-gradient(135deg, #8B0000 0%, #CD5C5C 100%);
    border-radius: 20px;
    padding: 32px;
    margin-bottom: 24px;
    box-shadow: 0 4px 12px rgba(139, 0, 0, 0.2);
}

.messages-header-content {
    color: white;
}

.messages-header-title {
    display: flex;
    align-items: center;
    gap: 12px;
    margin-bottom: 8px;
}

.messages-header-title .material-icons {
    font-size: 32px;
}

.messages-header-title h1 {
    margin: 0;
    font-size: 28px;
    font-weight: 600;
}

.messages-header-subtitle {
    font-size: 16px;
    opacity: 0.9;
    margin-left: 44px;
}

.messages-content {
    background: white;
    border-radius: 16px;
    box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
    overflow: hidden;
}

.conversations-list-header {
    padding: 20px 24px;
    border-bottom: 1px solid #e0e0e0;
    background: linear-gradient(135deg, #f8f9fa 0%, #ffffff 100%);
}

.conversations-list-header h3 {
    margin: 0;
    font-size: 18px;
    font-weight: 600;
    display: flex;
    align-items: center;
    gap: 8px;
    color: #333;
}

.conversations-list-header .material-icons {
    color: #8B0000;
}

.conversations-items {
    display: flex;
    flex-direction: column;
}

.conversation-item {
    display: flex;
    align-items: center;
    padding: 20px 24px;
    gap: 16px;
    border-bottom: 1px solid #f0f0f0;
    text-decoration: none;
    color: inherit;
    transition: all 0.3s ease;
    position: relative;
    cursor: pointer;
}

.conversation-item:hover {
    background: linear-gradient(135deg, #fff8f8 0%, #ffffff 100%);
}

.conversation-item.has-unread {
    background: linear-gradient(135deg, #fff5f5 0%, #ffffff 100%);
}

.conversation-item.has-unread:hover {
    background: linear-gradient(135deg, #ffe5e5 0%, #fff5f5 100%);
}

.conversation-avatar {
    position: relative;
    flex-shrink: 0;
}

.avatar-circle {
    width: 56px;
    height: 56px;
    border-radius: 50%;
    background: linear-gradient(135deg, #f0f0f0 0%, #e0e0e0 100%);
    display: flex;
    align-items: center;
    justify-content: center;
    transition: all 0.3s ease;
}

.avatar-circle.avatar-active {
    background: linear-gradient(135deg, #8B0000 0%, #CD5C5C 100%);
}

.avatar-circle .material-icons {
    font-size: 28px;
    color: #666;
}

.avatar-circle.avatar-active .material-icons {
    color: white;
}

.unread-badge {
    position: absolute;
    top: -4px;
    right: -4px;
    background: linear-gradient(135deg, #dc2626 0%, #ef4444 100%);
    color: white;
    border-radius: 12px;
    padding: 2px 8px;
    font-size: 12px;
    font-weight: 600;
    min-width: 20px;
    text-align: center;
    box-shadow: 0 2px 4px rgba(220, 38, 38, 0.3);
}

.conversation-content {
    flex: 1;
    min-width: 0;
}

.conversation-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 4px;
}

.conversation-name {
    font-size: 16px;
    font-weight: 600;
    color: #1a1a1a;
}

.conversation-time {
    font-size: 12px;
    color: #999;
}

.conversation-company {
    display: flex;
    align-items: center;
    gap: 4px;
    font-size: 13px;
    color: #666;
    margin-bottom: 6px;
}

.conversation-company .material-icons {
    font-size: 16px;
}

.conversation-preview {
    font-size: 14px;
    color: #666;
    display: flex;
    align-items: center;
    gap: 4px;
}

.preview-sent {
    display: flex;
    align-items: center;
    gap: 4px;
}

.preview-check-single,
.preview-check-double {
    font-size: 12px;
    font-weight: bold;
    margin-right: 4px;
}

.preview-check-single {
    opacity: 0.6;
    color: #666;
}

.preview-check-double {
    opacity: 1;
    color: #16a34a;
}

.preview-empty {
    display: flex;
    align-items: center;
    gap: 4px;
    color: #999;
    font-style: italic;
}

.preview-empty .material-icons {
    font-size: 16px;
}

.conversation-arrow {
    flex-shrink: 0;
}

.conversation-arrow .material-icons {
    color: #ccc;
    font-size: 24px;
    transition: all 0.3s ease;
}

.conversation-item:hover .conversation-arrow .material-icons {
    color: #8B0000;
    transform: translateX(4px);
}

.conversations-empty {
    text-align: center;
    padding: 60px 24px;
    color: #999;
}

.conversations-empty .material-icons {
    font-size: 64px;
    color: #ddd;
    margin-bottom: 16px;
}

.conversations-empty h3 {
    margin: 0 0 8px 0;
    font-size: 20px;
    color: #666;
}

.conversations-empty p {
    margin: 0;
    font-size: 14px;
}

/* Адаптивность */
@media (max-width: 768px) {
    .messages-container {
        padding: 16px;
    }

    .messages-header {
        padding: 24px;
    }

    .conversation-item {
        padding: 16px;
    }

    .avatar-circle {
        width: 48px;
        height: 48px;
    }

    .avatar-circle .material-icons {
        font-size: 24px;
    }
}
</style>
@endsection
