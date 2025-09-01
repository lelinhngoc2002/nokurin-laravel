<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100">
                    {{ __("You're logged in!") }}                   
                    <a href="{{ route('tasks.index') }}"
                       class="btn btn-primary px-4 py-2 rounded-pill shadow-lg fw-bold fs-5"
                       style="background: linear-gradient(90deg, #007bff 0%, #00c6ff 100%); border: none; color: #fff; transition: transform 0.2s;"
                       onmouseover="this.style.transform='scale(1.08)'"
                       onmouseout="this.style.transform='scale(1)'">
                        🚀 Quản lý công việc
                    </a>
                </div>
            </div>  
        </div>  
    </div>
</x-app-layout>
