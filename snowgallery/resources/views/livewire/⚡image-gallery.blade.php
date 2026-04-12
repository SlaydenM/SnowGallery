<div class="p-8 max-w-xl mx-auto bg-white rounded-xl shadow-lg mt-10 text-center">
    <h1 class="text-3xl font-bold text-blue-600 mb-4">{{ $message }}</h1>
    
    <div x-data="{ expanded: false }">
        <button 
            @click="expanded = !expanded" 
            class="px-4 py-2 bg-gray-800 text-white rounded hover:bg-gray-700 transition"
        >
            Test Alpine.js
        </button>
        
        <p x-show="expanded" class="mt-4 text-green-500 font-semibold" x-cloak>
            Alpine.js is working perfectly!
        </p>
    </div>
</div>