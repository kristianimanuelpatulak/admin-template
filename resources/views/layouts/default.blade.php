<x-app>

    <x-slot:title>{{ $title }} </x-slot:title>

    <div class="dash-card mb-3">
        <h3 class="fw-bold">{{ $title }}</h3>
    </div>

    <div class="dash-card">

    </div>



    @push('modals')
    @endpush

    @push('scripts')
    @endpush

</x-app>
