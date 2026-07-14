<x-app-layout>
    <div class="py-12">
        <div class="max-w-7xl mx-auto">

            <div class="bg-white p-6 rounded shadow">

                <h1 class="text-3xl font-bold">
                    ☕ Coffee Shop Online
                </h1>

                <p class="mt-3">
                    Selamat datang,
                    {{ Auth::user()->name }}
                </p>

            </div>

        </div>
    </div>
</x-app-layout>