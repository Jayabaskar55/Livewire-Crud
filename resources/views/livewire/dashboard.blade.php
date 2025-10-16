<div class="min-h-screen bg-gray-900 flex flex-col items-center justify-center p-6">
    <h1 class="text-3xl font-bold text-white mb-10">
        Hello Baskar! Welcome to your Dashboard
    </h1>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-8 w-full max-w-5xl">
        <!-- Card 1 - About Page -->
        <div wire:click="goToAbout"
            class="cursor-pointer bg-blue-600 hover:bg-blue-700 transition rounded-lg shadow-lg p-8 flex flex-col items-center justify-center mary-card">
            <h2 class="text-xl font-semibold text-white mb-2">About Page</h2>
            <p class="text-white text-center">Click to see About info</p>
        </div>

        <!-- Card 2 - CRUD Page -->
        <div wire:click="goToCrud"
            class="cursor-pointer bg-green-600 hover:bg-green-700 transition rounded-lg shadow-lg p-8 flex flex-col items-center justify-center mary-card">
            <h2 class="text-xl font-semibold text-white mb-2">CRUD Page</h2>
            <p class="text-white text-center">Click to manage your data</p>
        </div>

        <!-- Card 3 - Empty / Placeholder -->
        <div class="bg-gray-700 rounded-lg shadow-lg p-8 flex flex-col items-center justify-center mary-card">
            <h2 class="text-xl font-semibold text-white mb-2">Coming Soon</h2>
            <p class="text-white text-center">This space is empty for now</p>
        </div>
    </div>
</div>
