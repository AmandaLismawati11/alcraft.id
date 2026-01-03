@props(['name' => 'image', 'label' => 'Image', 'previewUrl' => null, 'formId' => null])

@php
$id = $attributes->get('id', $name);
$uniqueId = \Illuminate\Support\Str::random(8);
$containerId = 'image_editor_' . $uniqueId;
@endphp

<div id="{{ $containerId }}" class="flex flex-col gap-3" {{ $attributes }}>
    <div class="flex justify-between items-end">
        <label class="text-slate-700 dark:text-white text-base font-medium leading-normal" for="{{ $id }}">
            {{ $label }}
        </label>
        <span class="text-xs text-text-sub dark:text-slate-400">Recommended size: 1200x400px</span>
    </div>

    <div class="rounded-xl border border-slate-200 dark:border-slate-700 bg-slate-50 dark:bg-[#101c22] overflow-hidden">
        <!-- Editor Toolbar -->
        <div
            class="flex flex-wrap items-center gap-2 p-2 border-b border-slate-200 dark:border-slate-700 bg-card-light dark:bg-card-dark">
            <div class="flex items-center gap-1 mr-auto">
                <button type="button" onclick="document.getElementById('{{ $id }}').click()"
                    class="p-2 rounded hover:bg-slate-100 dark:hover:bg-slate-700 text-slate-500 dark:text-slate-400 transition-colors"
                    title="Upload New">
                    <span class="material-symbols-outlined text-[20px]">upload_file</span>
                </button>
                <input type="file" id="{{ $id }}" name="{{ $name }}" class="hidden" accept="image/*">

                <!-- Editor Tools Group -->
                <div id="editor_tools_{{ $uniqueId }}" class="hidden items-center gap-1">
                    <div class="w-px h-5 bg-slate-200 dark:bg-slate-700 mx-1"></div>
                    <span
                        class="text-xs font-semibold text-slate-400 dark:text-slate-500 uppercase tracking-wide px-1 hidden sm:block">Editor</span>

                    <div class="flex items-center bg-slate-100 dark:bg-slate-800/50 rounded-lg p-1 gap-1">
                        <button type="button" onclick="imageEditor_{{ $uniqueId }}.setAspectRatio(16/9)"
                            class="px-2 py-1 rounded hover:bg-white dark:hover:bg-slate-700 text-xs font-semibold text-slate-600 dark:text-slate-300 shadow-sm transition-all">16:9</button>
                        <button type="button" onclick="imageEditor_{{ $uniqueId }}.setAspectRatio(4/3)"
                            class="px-2 py-1 rounded hover:bg-white dark:hover:bg-slate-700 text-xs font-semibold text-slate-600 dark:text-slate-300 shadow-sm transition-all">4:3</button>
                        <button type="button" onclick="imageEditor_{{ $uniqueId }}.setAspectRatio(1)"
                            class="px-2 py-1 rounded hover:bg-white dark:hover:bg-slate-700 text-xs font-semibold text-slate-600 dark:text-slate-300 shadow-sm transition-all">1:1</button>
                        <button type="button" onclick="imageEditor_{{ $uniqueId }}.setAspectRatio(NaN)"
                            class="px-2 py-1 rounded hover:bg-white dark:hover:bg-slate-700 text-xs font-semibold text-slate-600 dark:text-slate-300 shadow-sm transition-all">Free</button>
                    </div>

                    <div class="flex items-center bg-slate-100 dark:bg-slate-800/50 rounded-lg p-1 gap-1">
                        <button type="button" onclick="imageEditor_{{ $uniqueId }}.rotate(-45)"
                            class="p-2 rounded hover:bg-white dark:hover:bg-slate-700 text-slate-600 dark:text-slate-300 shadow-sm transition-all"
                            title="Rotate Left">
                            <span class="material-symbols-outlined text-[20px]">rotate_left</span>
                        </button>
                        <button type="button" onclick="imageEditor_{{ $uniqueId }}.rotate(45)"
                            class="p-2 rounded hover:bg-white dark:hover:bg-slate-700 text-slate-600 dark:text-slate-300 shadow-sm transition-all"
                            title="Rotate Right">
                            <span class="material-symbols-outlined text-[20px]">rotate_right</span>
                        </button>
                    </div>

                    <div class="flex items-center bg-slate-100 dark:bg-slate-800/50 rounded-lg p-1 gap-1">
                        <button type="button" onclick="imageEditor_{{ $uniqueId }}.flip('h')"
                            class="p-2 rounded hover:bg-white dark:hover:bg-slate-700 text-slate-600 dark:text-slate-300 shadow-sm transition-all"
                            title="Flip Horizontal">
                            <span class="material-symbols-outlined text-[20px]">swap_horiz</span>
                        </button>
                        <button type="button" onclick="imageEditor_{{ $uniqueId }}.flip('v')"
                            class="p-2 rounded hover:bg-white dark:hover:bg-slate-700 text-slate-600 dark:text-slate-300 shadow-sm transition-all"
                            title="Flip Vertical">
                            <span class="material-symbols-outlined text-[20px] rotate-90">swap_horiz</span>
                        </button>
                    </div>

                    <button type="button" onclick="imageEditor_{{ $uniqueId }}.reset()"
                        class="flex items-center gap-2 px-3 py-2 rounded-lg bg-slate-100 dark:bg-slate-800/50 hover:bg-primary/10 hover:text-primary text-slate-600 dark:text-slate-300 transition-colors">
                        <span class="material-symbols-outlined text-[20px]">crop</span>
                        <span class="text-xs font-bold hidden sm:block">Reset</span>
                    </button>
                </div>
            </div>
        </div>

        <!-- Image Canvas -->
        <div
            class="relative min-h-[400px] flex items-center justify-center bg-slate-100 dark:bg-[#0c1418] overflow-hidden">
            @if($previewUrl)
            <div id="current_image_{{ $uniqueId }}" class="relative group">
                <img src="{{ $previewUrl }}" class="max-h-[360px] rounded-lg shadow-md" alt="Current Image">
                <div
                    class="absolute inset-0 bg-black/50 opacity-0 group-hover:opacity-100 transition-opacity flex items-center justify-center gap-3">
                    <button type="button" onclick="imageEditor_{{ $uniqueId }}.editCurrent()"
                        class="px-4 py-2 bg-white text-primary rounded-full font-bold text-sm hover:bg-slate-100 transition-colors shadow-lg">
                        Edit Image
                    </button>
                </div>
                <div class="absolute top-2 right-2 px-3 py-1 bg-black/50 text-white text-xs rounded-full">Current Image
                </div>
            </div>
            @endif

            <div id="placeholder_{{ $uniqueId }}"
                class="text-center text-slate-400 dark:text-slate-600 z-10 {{ $previewUrl ? 'hidden' : '' }}">
                <span class="material-symbols-outlined text-6xl mb-2">image</span>
                <p class="text-sm">No image selected</p>
            </div>

            <!-- Image Preview Container -->
            <div id="preview_container_{{ $uniqueId }}" class="hidden w-full h-[400px]">
                <img id="image_preview_{{ $uniqueId }}" alt="Preview" class="block max-w-full max-h-full" src="#" />
            </div>
        </div>

        <div id="file_info_{{ $uniqueId }}"
            class="hidden p-3 bg-card-light dark:bg-card-dark border-t border-slate-200 dark:border-slate-700 justify-between items-center">
            <div id="file_name_{{ $uniqueId }}" class="text-xs text-text-sub dark:text-slate-400 font-mono"></div>
            <button type="button" onclick="imageEditor_{{ $uniqueId }}.clear()"
                class="text-xs font-bold text-red-500 hover:text-red-600 px-3 py-1.5 rounded hover:bg-red-50 dark:hover:bg-red-900/20 transition-colors">
                Cancel
            </button>
        </div>
    </div>
    @error($name)
    <p class="text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
    @enderror
</div>

<script>
    // Encapsulate Logic in a Namespace
    window.imageEditor_{{ $uniqueId }} = (function() {
        let cropper = null;
        let scaleX = 1;
        let scaleY = 1;

        const ids = {
            input: '{{ $id }}',
            tools: 'editor_tools_{{ $uniqueId }}',
            previewContainer: 'preview_container_{{ $uniqueId }}',
            previewImage: 'image_preview_{{ $uniqueId }}',
            placeholder: 'placeholder_{{ $uniqueId }}',
            currentImage: 'current_image_{{ $uniqueId }}',
            fileInfo: 'file_info_{{ $uniqueId }}',
            fileName: 'file_name_{{ $uniqueId }}',
        };

        const els = {};
        // Lazy getter for elements
        function getEl(key) {
            if (!els[key]) els[key] = document.getElementById(ids[key]);
            return els[key];
        }

        function init() {
            const input = getEl('input');
            if (input) {
                input.addEventListener('change', handleFileSelect);
            }
        }

        function handleFileSelect(e) {
            const files = e.target.files;
            if (files && files.length > 0) {
                loadImage(files[0]);
            }
        }

        function loadImage(file) {
            if (URL) {
                const imageURL = URL.createObjectURL(file);
                startEditor(imageURL, file.name, file.size);
            }
        }
        
        function startEditor(url, name, size) {
             if (cropper) cropper.destroy();

             const img = getEl('previewImage');
             img.src = url;

             // UI Updates
             if (getEl('currentImage')) getEl('currentImage').classList.add('hidden');
             if (getEl('placeholder')) getEl('placeholder').classList.add('hidden');
             
             getEl('previewContainer').classList.remove('hidden');
             getEl('tools').classList.remove('hidden');
             getEl('tools').classList.add('flex');
             getEl('fileInfo').classList.remove('hidden');
             getEl('fileInfo').classList.add('flex');
             
             let nameText = name || 'Edited Image';
             if (size) nameText += ' (' + (size / 1024 / 1024).toFixed(2) + ' MB)';
             getEl('fileName').textContent = nameText;

             img.onload = function() {
                 cropper = new Cropper(img, {
                    aspectRatio: NaN,
                    viewMode: 1,
                    dragMode: 'move',
                    autoCropArea: 1,
                    checkCrossOrigin: false,
                 });
             }
        }

        // Public Methods
        function rotate(deg) { if(cropper) cropper.rotate(deg); }
        function setAspectRatio(ratio) { if(cropper) cropper.setAspectRatio(ratio); }
        function reset() { if(cropper) cropper.reset(); }
        function flip(dir) {
            if(!cropper) return;
            if (dir === 'h') { scaleX = -scaleX; cropper.scaleX(scaleX); }
            else { scaleY = -scaleY; cropper.scaleY(scaleY); }
        }

        function clear() {
            if(cropper) { cropper.destroy(); cropper = null; }
            getEl('input').value = '';
            scaleX = 1; scaleY = 1;
            
            getEl('previewContainer').classList.add('hidden');
            getEl('tools').classList.remove('flex');
            getEl('tools').classList.add('hidden');
            getEl('fileInfo').classList.remove('flex');
            getEl('fileInfo').classList.add('hidden');

            // Restore initial state
            if (getEl('currentImage')) getEl('currentImage').classList.remove('hidden');
            else if (getEl('placeholder')) getEl('placeholder').classList.remove('hidden');
        }

        function editCurrent() {
            // We need the URL of the current image
            // In a better world we pass this securely, here we grab it from the DOM
            const currentImgEl = getEl('currentImage').querySelector('img');
            if (currentImgEl) {
                startEditor(currentImgEl.src, 'Editing Current Image', null);
            }
        }

        // Hook into form submission
        // This is the tricky part. We need to intercept the form submission.
        // Or we provide a method that returns a Promise.
        function processImage() {
            return new Promise((resolve, reject) => {
                if (!cropper) {
                    resolve(null); // No crop needed
                    return;
                }

                cropper.getCroppedCanvas({
                    maxWidth: 4096, maxHeight: 4096, fillColor: '#fff'
                }).toBlob((blob) => {
                    const fileName = getEl('fileName').textContent.split(' (')[0] || 'image.jpg';
                    const file = new File([blob], fileName, { type: 'image/jpeg' });
                    
                    const dt = new DataTransfer();
                    dt.items.add(file);
                    getEl('input').files = dt.files;
                    resolve(file);
                }, 'image/jpeg', 0.9);
            });
        }

        // Auto-register initialization
        document.addEventListener('DOMContentLoaded', init);

        return {
            rotate, setAspectRatio, reset, flip, clear, editCurrent, processImage
        };
    })();
</script>

@if($formId)
<script>
    // Automatically hook into the provided form
    document.addEventListener('DOMContentLoaded', function() {
        const form = document.getElementById('{{ $formId }}');
        if (form) {
            form.addEventListener('submit', function(e) {
                // We need to prevent default only if we are processing
                // But submit events can't be paused easily if they are synchronous.
                // Standard approach: e.preventDefault(), do async, then form.submit().
                
                // Check if this submit was triggered programmatically (to avoid loop)
                if (form.dataset.processing === 'true') return;

                e.preventDefault();
                
                // Show loading state if user wants?
                const btn = form.querySelector('button[type="submit"]');
                const originalText = btn ? btn.innerHTML : '';
                if(btn) {
                    btn.disabled = true;
                    btn.innerHTML = '<span class="material-symbols-outlined animate-spin text-sm">progress_activity</span> Processing...';
                }

                window.imageEditor_{{ $uniqueId }}.processImage().then(() => {
                    form.dataset.processing = 'true';
                    form.submit();
                }).catch(err => {
                    console.error(err);
                    alert('Error processing image');
                    if(btn) {
                        btn.disabled = false;
                        btn.innerHTML = originalText;
                    }
                });
            });
        }
    });
</script>
@endif