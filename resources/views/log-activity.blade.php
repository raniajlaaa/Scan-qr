<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Log Activity - Universal Robina</title>
    
    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;500;600;700&display=swap" rel="stylesheet">
    
    <!-- Styles / Scripts -->
    {{-- @vite(['resources/css/app.css', 'resources/js/app.js']) --}}
    
    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    
    <style>
        body {
            font-family: 'Montserrat', sans-serif;
        }
    </style>
</head>
<body class="bg-white min-h-screen flex items-center justify-center">
    <div class="w-full max-w-md px-6 py-8 flex flex-col relative">
        <!-- Back Button -->
        <a href="{{ url('/') }}" class="absolute top-4 left-4 text-gray-600 hover:text-gray-800 transition-colors">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
            </svg>
        </a>
        
        <!-- Universal Robina Logo -->
        <div class="mb-8 flex justify-center">
            <img src="{{ asset('assets/logoURC.png') }}" alt="Universal Robina" class="h-auto w-auto max-h-20">
        </div>
        
        <!-- Log Activity Title -->
        <h1 class="text-red-600 text-3xl font-bold mb-10 text-center">Log Activity</h1>
        
        <!-- Activity Buttons - Vertical Layout -->
        <div class="w-full max-w-sm flex flex-col gap-4 mx-auto">
            <!-- Cleaning Button -->
            <button class="w-full bg-red-600 text-white py-4 px-6 rounded-lg font-medium text-lg hover:bg-red-700 transition-colors shadow-sm text-left">
                Cleaning
            </button>
            
            <!-- Maintaining Button -->
            <button class="w-full bg-red-600 text-white py-4 px-6 rounded-lg font-medium text-lg hover:bg-red-700 transition-colors shadow-sm text-left">
                Maintaining
            </button>
            
            <!-- Report Button with Dropdown -->
            <div class="w-full relative">
                <button id="reportButton" class="w-full bg-red-600 text-white py-4 px-6 rounded-lg font-medium text-lg hover:bg-red-700 transition-colors flex items-center justify-between shadow-sm">
                    <span class="text-left">Report</span>
                    <svg id="dropdownIcon" class="w-5 h-5 transform transition-transform duration-200" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                    </svg>
                </button>
                
                <!-- Dropdown Content -->
                <div id="reportDropdown" class="hidden w-full mt-2 bg-gray-200 rounded-lg overflow-hidden shadow-sm">
                    <!-- Input Field -->
                    <div class="px-4 py-3 border-b border-gray-300">
                        <input 
                            id="reportSearchInput"
                            type="text" 
                            placeholder="Ketik Di sini" 
                            class="w-full bg-transparent border-none outline-none text-gray-700 placeholder-gray-500 text-base text-left"
                        >
                    </div>
                    
                    <!-- Suggestions List -->
                    <div id="suggestionsList" class="overflow-y-auto" style="max-height: 144px;">
                        <button class="suggestion-item w-full text-left px-4 py-3 text-black hover:bg-gray-300 transition-colors border-b border-gray-300" data-value="Ganti pelumas">
                            Ganti pelumas
                        </button>
                        <button class="suggestion-item w-full text-left px-4 py-3 text-black hover:bg-gray-300 transition-colors border-b border-gray-300" data-value="Bearing lepas">
                            Bearing lepas
                        </button>
                        <button class="suggestion-item w-full text-left px-4 py-3 text-black hover:bg-gray-300 transition-colors border-b border-gray-300" data-value="Mesin bergetar berlebihan">
                            Mesin bergetar berlebihan
                        </button>
                        <button class="suggestion-item w-full text-left px-4 py-3 text-black hover:bg-gray-300 transition-colors border-b border-gray-300" data-value="Kebocoran oli">
                            Kebocoran oli
                        </button>
                        <button class="suggestion-item w-full text-left px-4 py-3 text-black hover:bg-gray-300 transition-colors border-b border-gray-300" data-value="Overheating mesin">
                            Overheating mesin
                        </button>
                        <button class="suggestion-item w-full text-left px-4 py-3 text-black hover:bg-gray-300 transition-colors border-b border-gray-300" data-value="Suara tidak normal">
                            Suara tidak normal
                        </button>
                        <button class="suggestion-item w-full text-left px-4 py-3 text-black hover:bg-gray-300 transition-colors border-b border-gray-300" data-value="Belt aus">
                            Belt aus
                        </button>
                        <button class="suggestion-item w-full text-left px-4 py-3 text-black hover:bg-gray-300 transition-colors" data-value="Komponen rusak">
                            Komponen rusak
                        </button>
                    </div>
                </div>
                
                <!-- Kirim Button -->
                <button id="kirimButton" class="hidden w-full mt-2 bg-red-600 text-white py-4 px-6 rounded-lg font-medium text-lg hover:bg-red-700 transition-colors shadow-sm text-left">
                    Kirim
                </button>
            </div>
        </div>
    </div>
    
    <script>
        // Dropdown toggle functionality
        const reportButton = document.getElementById('reportButton');
        const reportDropdown = document.getElementById('reportDropdown');
        const dropdownIcon = document.getElementById('dropdownIcon');
        const searchInput = document.getElementById('reportSearchInput');
        const suggestionsList = document.getElementById('suggestionsList');
        const kirimButton = document.getElementById('kirimButton');
        const suggestionItems = document.querySelectorAll('.suggestion-item');
        let selectedValue = '';
        
        // All suggestion items for filtering
        const allSuggestions = [
            'Ganti pelumas',
            'Bearing lepas',
            'Mesin bergetar berlebihan',
            'Kebocoran oli',
            'Overheating mesin',
            'Suara tidak normal',
            'Belt aus',
            'Komponen rusak'
        ];
        
        reportButton.addEventListener('click', function(e) {
            e.stopPropagation();
            const isHidden = reportDropdown.classList.contains('hidden');
            
            if (isHidden) {
                reportDropdown.classList.remove('hidden');
                dropdownIcon.classList.add('rotate-180');
            } else {
                reportDropdown.classList.add('hidden');
                dropdownIcon.classList.remove('rotate-180');
            }
        });
        
        // Close dropdown when clicking outside
        document.addEventListener('click', function(e) {
            if (!reportButton.contains(e.target) && !reportDropdown.contains(e.target)) {
                reportDropdown.classList.add('hidden');
                dropdownIcon.classList.remove('rotate-180');
            }
        });
        
        // Search/Filter functionality
        searchInput.addEventListener('input', function(e) {
            const searchTerm = this.value.toLowerCase().trim();
            filterSuggestions(searchTerm);
            updateKirimButton();
        });
        
        // Filter suggestions based on search
        function filterSuggestions(searchTerm) {
            suggestionItems.forEach((item, index) => {
                const text = item.textContent.toLowerCase();
                if (searchTerm === '' || text.includes(searchTerm)) {
                    item.style.display = 'block';
                } else {
                    item.style.display = 'none';
                }
            });
        }
        
        // Handle suggestion clicks
        suggestionItems.forEach(suggestion => {
            suggestion.addEventListener('click', function(e) {
                e.stopPropagation();
                const value = this.getAttribute('data-value');
                searchInput.value = value;
                selectedValue = value;
                filterSuggestions('');
                updateKirimButton();
            });
        });
        
        // Update Kirim button visibility
        function updateKirimButton() {
            if (searchInput.value.trim() !== '') {
                kirimButton.classList.remove('hidden');
            } else {
                kirimButton.classList.add('hidden');
            }
        }
        
        // Handle Kirim button click
        kirimButton.addEventListener('click', function(e) {
            e.stopPropagation();
            const reportValue = searchInput.value.trim();
            if (reportValue !== '') {
                // Here you can add your submit logic
                alert('Report berhasil dikirim: ' + reportValue);
                // Reset form
                searchInput.value = '';
                selectedValue = '';
                updateKirimButton();
                reportDropdown.classList.add('hidden');
                dropdownIcon.classList.remove('rotate-180');
            }
        });
        
        // Update button when input changes manually
        searchInput.addEventListener('keyup', function() {
            updateKirimButton();
        });
    </script>
</body>
</html>

