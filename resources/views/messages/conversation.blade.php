@extends('layouts.app')

@section('title', 'Переписка с ' . $user->full_name)

@push('styles')
<style>
    /* Скрываем весь header только на странице диалога */
    .header {
        display: none !important;
    }
</style>
@endpush

@section('content')
<div class="chat-container">
    <!-- Заголовок чата -->
    <div class="chat-header">
        <div class="chat-header-back">
            <a href="{{ route('messages.index') }}" class="btn-back">
                <span class="material-icons">arrow_back</span>
            </a>
        </div>
        <div class="chat-header-avatar">
            <div class="avatar-circle">
                <span class="material-icons">
                    @if($user->role === 'hr')
                        business
                    @elseif($user->role === 'university')
                        school
                    @else
                        person
                    @endif
                </span>
            </div>
        </div>
        <div class="chat-header-info">
            <div class="chat-header-name">{{ $user->full_name }}</div>
            <div class="chat-header-company">
                @if($user->company)
                    <span class="material-icons">apartment</span>
                    {{ $user->company->name }}
                @else
                    {{ $user->role === 'hr' ? 'HR' : 'Университет' }}
                @endif
            </div>
        </div>
    </div>

    @if($vacancy)
        <div class="chat-context">
            <span class="material-icons">work</span>
            <div class="chat-context-content">
                <div class="chat-context-title">Обсуждение вакансии</div>
                <div class="chat-context-text">{{ $vacancy->title }}</div>
            </div>
            <a href="{{ route('vacancies.show', $vacancy) }}" class="chat-context-link">
                <span class="material-icons">open_in_new</span>
            </a>
        </div>
    @endif

    <!-- Сообщения -->
    <div class="chat-messages" id="chatMessages">
        @if($messages->count() > 0)
            @foreach($messages as $message)
                <div class="message {{ $message->sender_id === auth()->id() ? 'message-sent' : 'message-received' }}">
                    <div class="message-bubble">
                        @if($message->subject)
                            <div class="message-subject">{{ $message->subject }}</div>
                        @endif
                        <div class="message-body">{{ $message->body }}</div>
                        <div class="message-footer">
                            <span class="message-time">{{ $message->created_at->format('H:i') }}</span>
                            @if($message->sender_id === auth()->id())
                                @if($message->is_read)
                                    <span class="message-check-double" title="Прочитано">✓✓</span>
                                @else
                                    <span class="message-check-single" title="Отправлено">✓</span>
                                @endif
                            @endif
                        </div>
                    </div>
                </div>
            @endforeach
        @else
            <div class="chat-empty">
                <span class="material-icons">chat_bubble_outline</span>
                <h3>Начните диалог</h3>
                <p>Отправьте первое сообщение {{ $user->full_name }}</p>
            </div>
        @endif
    </div>

    <!-- Форма отправки -->
    <div class="chat-input-container">
        @if(session('success'))
            <div class="chat-alert chat-alert-success">
                <span class="material-icons">check_circle</span>
                {{ session('success') }}
            </div>
        @endif

        @if(session('error'))
            <div class="chat-alert chat-alert-error">
                <span class="material-icons">error</span>
                {{ session('error') }}
            </div>
        @endif

        <form action="{{ route('messages.store') }}" method="POST" class="chat-input-form" id="messageForm">
            @csrf
            
            <input type="hidden" name="recipient_id" value="{{ $user->id }}">
            @if($vacancy)
                <input type="hidden" name="related_vacancy_id" value="{{ $vacancy->id }}">
            @endif
            
            <div class="chat-input-wrapper">
                <textarea 
                    class="chat-input @error('body') is-invalid @enderror" 
                    id="messageBody" 
                    name="body" 
                    rows="1" 
                    required 
                    placeholder="Введите сообщение..."
                    autofocus>{{ old('body') }}</textarea>
                
                <button type="submit" class="chat-send-btn" id="sendBtn">
                    <span class="material-icons">send</span>
                </button>
            </div>

            @error('body')
                <div class="chat-error">{{ $message }}</div>
            @enderror
        </form>
    </div>
</div>

<style>
.chat-container {
    max-width: 100%;
    margin: 0;
    height: 100vh;
    display: flex;
    flex-direction: column;
    background: white;
    border-radius: 0;
    box-shadow: none;
    overflow: hidden;
}

/* Заголовок */
.chat-header {
    display: flex;
    align-items: center;
    gap: 16px;
    padding: 20px 24px;
    background: linear-gradient(135deg, #8B0000 0%, #CD5C5C 100%);
    color: white;
    box-shadow: 0 2px 8px rgba(139, 0, 0, 0.2);
}

.chat-header-back .btn-back {
    width: 40px;
    height: 40px;
    border-radius: 50%;
    background: rgba(255, 255, 255, 0.2);
    display: flex;
    align-items: center;
    justify-content: center;
    text-decoration: none;
    color: white;
    transition: all 0.3s ease;
}

.chat-header-back .btn-back:hover {
    background: rgba(255, 255, 255, 0.3);
    transform: scale(1.05);
}

.chat-header-avatar .avatar-circle {
    width: 48px;
    height: 48px;
    border-radius: 50%;
    background: rgba(255, 255, 255, 0.2);
    display: flex;
    align-items: center;
    justify-content: center;
}

.chat-header-avatar .material-icons {
    font-size: 28px;
    color: white;
}

.chat-header-info {
    flex: 1;
}

.chat-header-name {
    font-size: 18px;
    font-weight: 600;
    margin-bottom: 4px;
}

.chat-header-company {
    display: flex;
    align-items: center;
    gap: 4px;
    font-size: 13px;
    opacity: 0.9;
}

.chat-header-company .material-icons {
    font-size: 16px;
}

/* Контекст */
.chat-context {
    display: flex;
    align-items: center;
    gap: 12px;
    padding: 16px 24px;
    background: linear-gradient(135deg, #fff5f5 0%, #ffffff 100%);
    border-bottom: 1px solid #e0e0e0;
}

.chat-context .material-icons:first-child {
    color: #8B0000;
    font-size: 24px;
}

.chat-context-content {
    flex: 1;
}

.chat-context-title {
    font-size: 12px;
    color: #999;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}

.chat-context-text {
    font-size: 14px;
    font-weight: 500;
    color: #333;
}

.chat-context-link {
    color: #8B0000;
    text-decoration: none;
    transition: all 0.3s ease;
}

.chat-context-link:hover {
    transform: scale(1.1);
}

/* Сообщения */
.chat-messages {
    flex: 1;
    overflow-y: auto;
    padding: 24px;
    background: linear-gradient(135deg, #f8f9fa 0%, #ffffff 100%);
}

.message {
    display: flex;
    margin-bottom: 16px;
    animation: messageSlide 0.3s ease;
}

@keyframes messageSlide {
    from {
        opacity: 0;
        transform: translateY(10px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

.message-sent {
    justify-content: flex-end;
}

.message-received {
    justify-content: flex-start;
}

.message-bubble {
    max-width: 70%;
    padding: 12px 16px;
    border-radius: 16px;
    box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
}

.message-sent .message-bubble {
    background: linear-gradient(135deg, #8B0000 0%, #A52A2A 100%);
    color: white;
    border-bottom-right-radius: 4px;
}

.message-received .message-bubble {
    background: white;
    color: #333;
    border-bottom-left-radius: 4px;
}

.message-subject {
    font-weight: 600;
    margin-bottom: 8px;
    padding-bottom: 8px;
    border-bottom: 1px solid rgba(255, 255, 255, 0.2);
    font-size: 14px;
}

.message-received .message-subject {
    border-bottom-color: rgba(0, 0, 0, 0.1);
}

.message-body {
    white-space: pre-wrap;
    word-wrap: break-word;
    line-height: 1.5;
    font-size: 14px;
}

.message-footer {
    display: flex;
    align-items: center;
    justify-content: flex-end;
    gap: 4px;
    margin-top: 6px;
    font-size: 11px;
}

.message-sent .message-footer {
    opacity: 0.9;
}

.message-received .message-footer {
    color: #999;
}

.message-check-single,
.message-check-double {
    font-size: 14px;
    font-weight: bold;
    margin-left: 4px;
}

.message-check-single {
    opacity: 0.7;
}

.message-check-double {
    opacity: 1;
    color: #4ade80;
}

.chat-empty {
    text-align: center;
    padding: 60px 24px;
    color: #999;
}

.chat-empty .material-icons {
    font-size: 64px;
    color: #ddd;
    margin-bottom: 16px;
}

.chat-empty h3 {
    margin: 0 0 8px 0;
    font-size: 20px;
    color: #666;
}

.chat-empty p {
    margin: 0;
    font-size: 14px;
}

/* Форма ввода */
.chat-input-container {
    padding: 16px 24px;
    background: white;
    border-top: 1px solid #e0e0e0;
}

.chat-alert {
    display: flex;
    align-items: center;
    gap: 8px;
    padding: 12px 16px;
    border-radius: 8px;
    margin-bottom: 12px;
    font-size: 14px;
}

.chat-alert-success {
    background: #f0fdf4;
    color: #16a34a;
}

.chat-alert-error {
    background: #fef2f2;
    color: #dc2626;
}

.chat-input-form {
    position: relative;
}

.chat-input-wrapper {
    display: flex;
    align-items: center;
    gap: 12px;
    background: #f8f9fa;
    border-radius: 24px;
    padding: 8px 8px 8px 20px;
    transition: all 0.3s ease;
}

.chat-input-wrapper:focus-within {
    background: #ffffff;
    box-shadow: 0 0 0 2px #8B0000;
}

.chat-input {
    flex: 1;
    border: none;
    outline: none;
    background: transparent;
    resize: none;
    font-size: 14px;
    line-height: 1.5;
    max-height: 120px;
    overflow-y: auto;
    font-family: inherit;
}

.chat-send-btn {
    width: 40px;
    height: 40px;
    border-radius: 50%;
    background: linear-gradient(135deg, #8B0000 0%, #A52A2A 100%);
    border: none;
    color: white;
    display: flex;
    align-items: center;
    justify-content: center;
    cursor: pointer;
    transition: all 0.3s ease;
    flex-shrink: 0;
}

.chat-send-btn:hover {
    transform: scale(1.05);
    box-shadow: 0 4px 8px rgba(139, 0, 0, 0.3);
}

.chat-send-btn:active {
    transform: scale(0.95);
}

.chat-error {
    color: #dc2626;
    font-size: 12px;
    margin-top: 8px;
    padding-left: 20px;
}

/* Скроллбар */
.chat-messages::-webkit-scrollbar {
    width: 6px;
}

.chat-messages::-webkit-scrollbar-track {
    background: #f1f1f1;
}

.chat-messages::-webkit-scrollbar-thumb {
    background: #8B0000;
    border-radius: 3px;
}

.chat-messages::-webkit-scrollbar-thumb:hover {
    background: #A52A2A;
}

.chat-container {
        border-radius: 0;
        height: calc(100vh - 20px);
    }
/* Адаптивность */
@media (max-width: 768px) {
    .chat-container {
        border-radius: 0;
        height: calc(100vh - 20px);
    }

    .message-bubble {
        max-width: 85%;
    }
}
</style>

<script>
// AJAX Configuration
const userId = {{ $user->id }};
const csrfToken = '{{ csrf_token() }}';
let lastMessageId = {{ $messages->last()->id ?? 0 }};
let pollingInterval = null;
let isScrolledToBottom = true;

// Автоматическая прокрутка вниз
function scrollToBottom() {
    const chatMessages = document.getElementById('chatMessages');
    if (chatMessages && isScrolledToBottom) {
        chatMessages.scrollTop = chatMessages.scrollHeight;
    }
}

// Проверка, прокручен ли чат до конца
function checkScrollPosition() {
    const chatMessages = document.getElementById('chatMessages');
    if (chatMessages) {
        const threshold = 100;
        isScrolledToBottom = chatMessages.scrollHeight - chatMessages.scrollTop - chatMessages.clientHeight < threshold;
    }
}

// Создание HTML элемента сообщения
function createMessageElement(message) {
    const messageClass = message.is_mine ? 'message-sent' : 'message-received';
    const checkMark = message.is_mine ? 
        (message.is_read ? '<span class="message-check-double" title="Прочитано">✓✓</span>' : '<span class="message-check-single" title="Отправлено">✓</span>') : '';
    
    return `
        <div class="message ${messageClass}">
            <div class="message-bubble">
                ${message.subject ? `<div class="message-subject">${escapeHtml(message.subject)}</div>` : ''}
                <div class="message-body">${escapeHtml(message.body)}</div>
                <div class="message-footer">
                    <span class="message-time">${message.created_at}</span>
                    ${checkMark}
                </div>
            </div>
        </div>
    `;
}

// Экранирование HTML
function escapeHtml(text) {
    const div = document.createElement('div');
    div.textContent = text;
    return div.innerHTML;
}

// Polling новых сообщений
function pollNewMessages() {
    fetch(`{{ route('messages.get-new', ['user' => $user->id]) }}?last_message_id=${lastMessageId}`, {
        method: 'GET',
        headers: {
            'X-CSRF-TOKEN': csrfToken,
            'Accept': 'application/json',
        }
    })
    .then(response => response.json())
    .then(data => {
        if (data.messages && data.messages.length > 0) {
            const chatMessages = document.getElementById('chatMessages');
            data.messages.forEach(message => {
                chatMessages.insertAdjacentHTML('beforeend', createMessageElement(message));
                lastMessageId = message.id;
            });
            scrollToBottom();
        }
    })
    .catch(error => console.error('Polling error:', error));
}

// AJAX отправка сообщения
document.getElementById('messageForm').addEventListener('submit', function(e) {
    e.preventDefault();
    
    const formData = new FormData(this);
    const sendBtn = document.getElementById('sendBtn');
    const messageBody = document.getElementById('messageBody');
    
    // Блокируем кнопку
    sendBtn.disabled = true;
    
    fetch('{{ route('messages.send-ajax') }}', {
        method: 'POST',
        headers: {
            'X-CSRF-TOKEN': csrfToken,
            'Accept': 'application/json',
        },
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            // Добавляем сообщение в чат
            const chatMessages = document.getElementById('chatMessages');
            chatMessages.insertAdjacentHTML('beforeend', createMessageElement(data.message));
            lastMessageId = data.message.id;
            
            // Очищаем форму
            messageBody.value = '';
            messageBody.style.height = 'auto';
            scrollToBottom();
        }
    })
    .catch(error => {
        console.error('Send error:', error);
        alert('Ошибка отправки сообщения');
    })
    .finally(() => {
        sendBtn.disabled = false;
        messageBody.focus();
    });
});

// Инициализация при загрузке
window.addEventListener('DOMContentLoaded', function() {
    scrollToBottom();
    
    // Отслеживание позиции скролла
    const chatMessages = document.getElementById('chatMessages');
    if (chatMessages) {
        chatMessages.addEventListener('scroll', checkScrollPosition);
    }
    
    // Запуск polling каждые 10 секунд
    pollingInterval = setInterval(pollNewMessages, 10000);
});

// Очистка при уходе со страницы
window.addEventListener('beforeunload', function() {
    if (pollingInterval) {
        clearInterval(pollingInterval);
    }
});

// Автоматическое увеличение textarea
const messageBodyInput = document.getElementById('messageBody');
if (messageBodyInput) {
    messageBodyInput.addEventListener('input', function() {
        this.style.height = 'auto';
        this.style.height = this.scrollHeight + 'px';
    });

    // Enter для отправки, Shift+Enter для новой строки
    messageBodyInput.addEventListener('keydown', function(e) {
        if (e.key === 'Enter' && !e.shiftKey) {
            e.preventDefault();
            // Вызываем событие submit на форме (будет обработано через AJAX)
            const submitEvent = new Event('submit', { bubbles: true, cancelable: true });
            document.getElementById('messageForm').dispatchEvent(submitEvent);
        }
    });
}
</script>
@endsection
