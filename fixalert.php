<?php
$files = [
    'resources/views/mahasiswa/index.blade.php',
    'resources/views/matakuliah/index.blade.php',
    'resources/views/jurusan/index.blade.php'
];
foreach ($files as $file) {
    if (!file_exists($file)) continue;
    $content = file_get_contents($file);
    
    // Using regex to handle slight whitespace differences if any
    $pattern = '/\s*<!-- Alert Success -->\s*@if \(session\(\'success\'\)\)\s*<div\s+class="mb-8 p-4 rounded-2xl bg-emerald-50 border border-emerald-100 flex items-center gap-3 text-emerald-800 animate-in fade-in slide-in-from-top-4 duration-500">\s*<div\s+class="w-10 h-10 rounded-xl bg-emerald-500 text-white flex items-center justify-center shrink-0 shadow-lg shadow-emerald-500\/20">\s*<i class="ri-checkbox-circle-fill text-xl"><\/i>\s*<\/div>\s*<p class="font-bold text-sm">{{ session\(\'success\'\) }}<\/p>\s*<\/div>\s*@endif/';
    
    $replacement = <<<'EOF'
    <!-- Alert Success -->
    @if (session('success'))
        <div x-data="{ show: true }" x-show="show"
            class="mb-8 p-4 rounded-2xl bg-emerald-50 border border-emerald-100 flex items-center justify-between gap-3 text-emerald-800 animate-in fade-in slide-in-from-top-4 duration-500 shadow-sm shadow-emerald-100/50">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-xl bg-emerald-500 text-white flex items-center justify-center shrink-0 shadow-lg shadow-emerald-500/20">
                    <i class="ri-checkbox-circle-fill text-xl"></i>
                </div>
                <p class="font-bold text-sm">{{ session('success') }}</p>
            </div>
            <button @click="show = false" class="p-2 text-emerald-500 hover:text-emerald-700 transition-colors">
                <i class="ri-close-line text-xl"></i>
            </button>
        </div>
    @endif

    <!-- Alert Error (Validasi) -->
    @if ($errors->any())
        <div x-data="{ show: true }" x-show="show"
            class="mb-8 p-4 rounded-2xl bg-red-50 border border-red-100 flex items-start justify-between gap-3 text-red-800 animate-in fade-in slide-in-from-top-4 duration-500 shadow-sm shadow-red-100/50">
            <div class="flex items-start gap-4">
                <div class="w-10 h-10 rounded-xl bg-red-500 text-white flex items-center justify-center shrink-0 shadow-lg shadow-red-500/20 mt-0.5">
                    <i class="ri-error-warning-fill text-xl"></i>
                </div>
                <div>
                    <h3 class="font-bold text-red-900 mb-1">Gagal Menyimpan Data</h3>
                    <ul class="list-disc list-outside ml-4 text-sm font-medium text-red-700/90 leading-relaxed">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            </div>
            <button @click="show = false" class="p-2 text-red-500 hover:text-red-700 transition-colors shrink-0">
                <i class="ri-close-line text-xl"></i>
            </button>
        </div>
    @endif
EOF;
    
    // Prepare the replacement with leading whitespace formatting
    $replacement = "\n" . $replacement . "\n";
    $newContent = preg_replace($pattern, $replacement, $content);
    if ($newContent !== $content) {
        file_put_contents($file, $newContent);
        echo "Updated $file\n";
    } else {
        echo "Pattern not found in $file\n";
    }
}
