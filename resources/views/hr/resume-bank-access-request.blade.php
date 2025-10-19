@extends('layouts.app')

@section('title', 'Запрос доступа к банку резюме')

@section('content')
<div class="container mx-auto px-4 py-8">
    <div class="max-w-2xl mx-auto">
        <div class="bg-white rounded-lg shadow-md p-6">
            <div class="text-center mb-6">
                <div class="w-16 h-16 bg-blue-100 rounded-full flex items-center justify-center mx-auto mb-4">
                    <svg class="w-8 h-8 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path>
                    </svg>
                </div>
                <h1 class="text-2xl font-bold text-gray-900 mb-2">Доступ к банку резюме</h1>
                <p class="text-gray-600">Для доступа к общему банку резюме необходимо получить разрешение администратора</p>
            </div>

            <div class="space-y-4">
                <div class="bg-gray-50 rounded-lg p-4">
                    <h3 class="font-semibold text-gray-900 mb-2">Информация о компании</h3>
                    <div class="space-y-2 text-sm">
                        <div><span class="font-medium">Название:</span> {{ $company->name }}</div>
                        <div><span class="font-medium">ИНН:</span> {{ $company->inn }}</div>
                        <div><span class="font-medium">Площадка:</span> {{ $company->platform->name ?? 'Не указана' }}</div>
                    </div>
                </div>

                @if($company->resume_bank_access_status === 'none')
                    <div class="bg-yellow-50 border border-yellow-200 rounded-lg p-4">
                        <div class="flex items-center">
                            <svg class="w-5 h-5 text-yellow-600 mr-2" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z" clip-rule="evenodd"></path>
                            </svg>
                            <span class="text-yellow-800 font-medium">Доступ не запрашивался</span>
                        </div>
                        <p class="text-yellow-700 text-sm mt-1">Нажмите кнопку ниже, чтобы отправить запрос администратору</p>
                    </div>

                    <form action="{{ route('hr.resume-bank.request-access') }}" method="POST" class="mt-6">
                        @csrf
                        <button type="submit" class="w-full bg-blue-600 text-white py-3 px-4 rounded-lg font-medium hover:bg-blue-700 transition-colors duration-200 flex items-center justify-center">
                            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"></path>
                            </svg>
                            Запросить доступ к банку резюме
                        </button>
                    </form>
                @elseif($company->resume_bank_access_status === 'requested')
                    <div class="bg-blue-50 border border-blue-200 rounded-lg p-4">
                        <div class="flex items-center">
                            <svg class="w-5 h-5 text-blue-600 mr-2" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path>
                            </svg>
                            <span class="text-blue-800 font-medium">Запрос отправлен</span>
                        </div>
                        <p class="text-blue-700 text-sm mt-1">
                            Запрос отправлен {{ $company->resume_bank_access_requested_at->format('d.m.Y в H:i') }} и ожидает рассмотрения администратором
                        </p>
                    </div>

                    <div class="mt-6">
                        <button disabled class="w-full bg-gray-300 text-gray-500 py-3 px-4 rounded-lg font-medium cursor-not-allowed flex items-center justify-center">
                            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg>
                            Запрос в обработке
                        </button>
                    </div>
                @elseif($company->resume_bank_access_status === 'approved')
                    <div class="bg-green-50 border border-green-200 rounded-lg p-4">
                        <div class="flex items-center">
                            <svg class="w-5 h-5 text-green-600 mr-2" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path>
                            </svg>
                            <span class="text-green-800 font-medium">Доступ одобрен</span>
                        </div>
                        <p class="text-green-700 text-sm mt-1">
                            Доступ предоставлен {{ $company->resume_bank_access_approved_at->format('d.m.Y в H:i') }}
                        </p>
                    </div>

                    <div class="mt-6">
                        <a href="{{ route('hr.resume-bank') }}" class="w-full bg-green-600 text-white py-3 px-4 rounded-lg font-medium hover:bg-green-700 transition-colors duration-200 flex items-center justify-center">
                            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"></path>
                            </svg>
                            Перейти к банку резюме
                        </a>
                    </div>
                @elseif($company->resume_bank_access_status === 'rejected')
                    <div class="bg-red-50 border border-red-200 rounded-lg p-4">
                        <div class="flex items-center">
                            <svg class="w-5 h-5 text-red-600 mr-2" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"></path>
                            </svg>
                            <span class="text-red-800 font-medium">Доступ отклонен</span>
                        </div>
                        @if($company->resume_bank_access_rejection_reason)
                            <p class="text-red-700 text-sm mt-1">
                                <strong>Причина:</strong> {{ $company->resume_bank_access_rejection_reason }}
                            </p>
                        @endif
                    </div>

                    <form action="{{ route('hr.resume-bank.request-access') }}" method="POST" class="mt-6">
                        @csrf
                        <button type="submit" class="w-full bg-blue-600 text-white py-3 px-4 rounded-lg font-medium hover:bg-blue-700 transition-colors duration-200 flex items-center justify-center">
                            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"></path>
                            </svg>
                            Повторно запросить доступ
                        </button>
                    </form>
                @endif
            </div>

            <div class="mt-8 pt-6 border-t border-gray-200">
                <a href="{{ route('hr.dashboard') }}" class="text-blue-600 hover:text-blue-800 text-sm font-medium">
                    ← Вернуться в панель HR
                </a>
            </div>
        </div>
    </div>
</div>
@endsection
