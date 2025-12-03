<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Form Identitas - Universal Robina</title>
    
    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;500;600;700&display=swap" rel="stylesheet">
    
    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    
    <style>
        body {
            font-family: 'Montserrat', sans-serif;
        }
    </style>
</head>
<body class="bg-white min-h-screen flex items-center justify-center">
    <div class="w-full max-w-md px-6 py-8 flex flex-col items-center">
        <!-- Universal Robina Logo -->
        <div class="mb-10 flex justify-center">
            <img src="{{ asset('assets/logoURC.png') }}" alt="Universal Robina" class="h-auto w-auto max-h-20">
        </div>
        
        <!-- Form -->
        <form id="identityForm" class="w-full max-w-sm flex flex-col gap-4" method="POST" action="{{ route('submit-identity') }}">
            @csrf
            <!-- Nama Input Field with Dropdown -->
            <div class="relative">
                <input 
                    type="text" 
                    id="namaInput"
                    name="nama"
                    placeholder="Ketik nama anda" 
                    required
                    autocomplete="off"
                    class="w-full px-4 py-3 border-2 border-red-600 rounded-lg outline-none text-gray-700 placeholder-gray-400 text-base focus:border-red-700 transition-colors"
                >
                
                <!-- Dropdown Nama -->
                <div id="namaDropdown" class="hidden absolute top-full left-0 right-0 mt-2 bg-gray-200 rounded-lg overflow-hidden shadow-lg border border-gray-300 z-10">
                    <!-- Search Input in Dropdown -->
                    <div class="px-4 py-3 border-b border-gray-300 bg-white">
                        <input 
                            type="text" 
                            id="namaSearchInput"
                            placeholder="Cari nama..." 
                            autocomplete="off"
                            class="w-full bg-transparent border-none outline-none text-gray-700 placeholder-gray-500 text-base"
                        >
                    </div>
                    
                    <!-- Nama List -->
                    <div id="namaList" class="max-h-48 overflow-y-auto bg-gray-100">
                        <button type="button" class="nama-item w-full text-left px-4 py-3 text-black hover:bg-gray-300 transition-colors border-b border-gray-300" data-value="Anto" data-role="Engineer" data-nik="1209">
                            Anto
                        </button>
                        <button type="button" class="nama-item w-full text-left px-4 py-3 text-black hover:bg-gray-300 transition-colors border-b border-gray-300" data-value="Budi" data-role="Operator" data-nik="2345">
                            Budi
                        </button>
                        <button type="button" class="nama-item w-full text-left px-4 py-3 text-black hover:bg-gray-300 transition-colors border-b border-gray-300" data-value="Doni" data-role="Operator" data-nik="4567">
                            Doni
                        </button>
                        <button type="button" class="nama-item w-full text-left px-4 py-3 text-black hover:bg-gray-300 transition-colors border-b border-gray-300" data-value="Eko" data-role="Engineer" data-nik="3456">
                            Eko
                        </button>
                        <button type="button" class="nama-item w-full text-left px-4 py-3 text-black hover:bg-gray-300 transition-colors border-b border-gray-300" data-value="Fajar" data-role="Engineer" data-nik="5678">
                            Fajar
                        </button>
                        <button type="button" class="nama-item w-full text-left px-4 py-3 text-black hover:bg-gray-300 transition-colors border-b border-gray-300" data-value="Gani" data-role="Engineer" data-nik="6789">
                            Gani
                        </button>
                        <button type="button" class="nama-item w-full text-left px-4 py-3 text-black hover:bg-gray-300 transition-colors border-b border-gray-300" data-value="Hadi" data-role="Operator" data-nik="7890">
                            Hadi
                        </button>
                        <button type="button" class="nama-item w-full text-left px-4 py-3 text-black hover:bg-gray-300 transition-colors" data-value="Indra" data-role="Operator" data-nik="8901">
                            Indra
                        </button>
                    </div>
                </div>
            </div>
            
            <!-- Role Input Field -->
            <input 
                type="text" 
                id="roleInput"
                name="role"
                placeholder="Role" 
                required
                readonly
                class="w-full px-4 py-3 border-2 border-red-600 rounded-lg outline-none text-gray-700 placeholder-gray-400 text-base bg-gray-100 cursor-not-allowed"
            >
            
            <!-- NIK Input Field -->
            <input 
                type="text" 
                id="nikInput"
                name="nik"
                placeholder="NIK" 
                required
                readonly
                class="w-full px-4 py-3 border-2 border-red-600 rounded-lg outline-none text-gray-700 placeholder-gray-400 text-base bg-gray-100 cursor-not-allowed"
            >
            
            <!-- Submit Button -->
            <button 
                type="submit"
                class="w-full bg-red-600 text-white py-4 px-6 rounded-lg font-medium text-lg hover:bg-red-700 transition-colors shadow-sm mt-2"
            >
                Kirim
            </button>
        </form>
    </div>
    
    <script>
        // Data dummy untuk nama, role, dan NIK
        const employeeData = {
            'anto': { role: 'Engineer', nik: '1209' },
            'budi': { role: 'Operator', nik: '2345' },
            'doni': { role: 'Operator', nik: '4567' },
            'eko': { role: 'Engineer', nik: '3456' },
            'fajar': { role: 'Engineer', nik: '5678' },
            'gani': { role: 'Engineer', nik: '6789' },
            'hadi': { role: 'Operator', nik: '7890' },
            'indra': { role: 'Operator', nik: '8901' }
        };
        
        // Searchable Dropdown untuk Nama
        const namaInput = document.getElementById('namaInput');
        const namaDropdown = document.getElementById('namaDropdown');
        const namaSearchInput = document.getElementById('namaSearchInput');
        const namaList = document.getElementById('namaList');
        const namaItems = document.querySelectorAll('.nama-item');
        const roleInput = document.getElementById('roleInput');
        const nikInput = document.getElementById('nikInput');
        
        // Function untuk mengisi role dan NIK berdasarkan nama
        function fillRoleAndNIK(nama) {
            const namaLower = nama.toLowerCase().trim();
            const data = employeeData[namaLower];
            
            if (data) {
                roleInput.value = data.role;
                nikInput.value = data.nik;
            } else {
                // Jika nama tidak ada di data dummy, kosongkan role dan NIK
                roleInput.value = '';
                nikInput.value = '';
            }
        }
        
        // Toggle dropdown saat input nama diklik/focus
        namaInput.addEventListener('focus', function() {
            namaDropdown.classList.remove('hidden');
        });
        
        namaInput.addEventListener('click', function(e) {
            e.stopPropagation();
            namaDropdown.classList.remove('hidden');
        });
        
        // Filter nama items berdasarkan search
        function filterNamaItems(searchTerm) {
            namaItems.forEach(item => {
                const text = item.textContent.toLowerCase();
                if (searchTerm === '' || text.includes(searchTerm)) {
                    item.style.display = 'block';
                } else {
                    item.style.display = 'none';
                }
            });
        }
        
        // Tutup dropdown saat klik di luar
        document.addEventListener('click', function(e) {
            if (!namaInput.contains(e.target) && !namaDropdown.contains(e.target)) {
                namaDropdown.classList.add('hidden');
            }
        });
        
        // Biarkan user ketik manual, dan sinkronkan dengan search input
        namaInput.addEventListener('input', function() {
            namaDropdown.classList.remove('hidden');
            const searchTerm = this.value.toLowerCase().trim();
            // Sinkronkan search input
            namaSearchInput.value = this.value;
            // Filter dropdown berdasarkan input
            filterNamaItems(searchTerm);
            // Auto-fill role dan NIK jika nama cocok
            fillRoleAndNIK(this.value);
        });
        
        // Sinkronkan search input dengan main input (menggabungkan search dan update)
        namaSearchInput.addEventListener('input', function() {
            namaInput.value = this.value;
            const searchTerm = this.value.toLowerCase().trim();
            filterNamaItems(searchTerm);
            // Auto-fill role dan NIK jika nama cocok
            fillRoleAndNIK(this.value);
        });
        
        // Prevent dropdown search input dari closing dropdown
        namaSearchInput.addEventListener('click', function(e) {
            e.stopPropagation();
        });
        
        // Pilih nama dari dropdown - update semua field
        namaItems.forEach(item => {
            item.addEventListener('click', function(e) {
                e.stopPropagation();
                const value = this.getAttribute('data-value');
                const role = this.getAttribute('data-role');
                const nik = this.getAttribute('data-nik');
                
                namaInput.value = value;
                namaSearchInput.value = value;
                roleInput.value = role;
                nikInput.value = nik;
                
                namaDropdown.classList.add('hidden');
                filterNamaItems('');
            });
        });
        
        // Form submission handling dengan validasi
        document.getElementById('identityForm').addEventListener('submit', function(e) {
            // Validasi semua field harus terisi
            if (!namaInput.value.trim() || !roleInput.value.trim() || !nikInput.value.trim()) {
                e.preventDefault();
                alert('Mohon lengkapi semua field (Nama, Role, dan NIK)');
                return false;
            }
            // Form akan di-submit dan redirect ke halaman log-activity
        });
    </script>
</body>
</html>

