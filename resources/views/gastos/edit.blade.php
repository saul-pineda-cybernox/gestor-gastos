<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Editar Gasto') }}
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                <form id="gasto-form" action="{{ route('gastos.update', $gasto) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')
                    @include('gastos._form')
                </form>
            </div>
        </div>
    </div>
</x-app-layout>