<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Homepage Configuration') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 bg-white border-b border-gray-200">
                    <!-- Improved Form -->
                    <form method="POST" action="{{ route('homepage.store') }}" enctype="multipart/form-data" class="space-y-8 divide-y divide-gray-200">
                        @csrf

                        <div class="space-y-8 divide-y divide-gray-200">
                            <!-- Hero Section -->
                            <div class="pt-8">
                                <div class="mb-6 text-center">
                                    <h3 class="text-lg font-medium leading-6 text-gray-900">Main Section (Hero)</h3>
                                    <p class="mt-1 text-sm text-gray-500">Configure the image and text for the main section.</p>
                                </div>
                                <div class="flex justify-center">
                                    <img class="w-15 mx-auto rounded shadow" src="{{ asset('images/hero.jpg') }}" alt="Application hero" width="445">
                                    <div class="grid grid-cols-1 gap-y-6 gap-x-4 sm:grid-cols-6">
                                    </div>
                                </div>
                                <!-- Home Image 1 -->
                                <div class="sm:col-span-6">
                                    <label for="home_image_1" class="block text-sm font-medium text-gray-700">Main Image</label>
                                    <div class="mt-1 flex items-center">
                                        <label class="cursor-pointer inline-flex items-center px-4 py-2 bg-white-600 text-white text-sm font-medium rounded-md shadow hover:bg-slate-100 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-slate-100">
                                            <svg xmlns="http://www.w3.org/2000/svg" fill="black" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-5 w-5 mr-2">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v6m3-3H9m12 0a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                                            </svg>

                                            <span class="text-gray-500">Choose Image</span>
                                            <input id="home_image_1" name="home_image_1" type="file" class="hidden" accept="image/*" onchange="document.getElementById('home_image_1_filename').textContent = this.files[0]?.name || 'No file chosen';" />
                                        </label>
                                        <span id="home_image_1_filename" class="ml-4 text-gray-500 text-sm">No file chosen</span>
                                    </div>
                                    <p class="mt-2 text-sm text-gray-500">A landscape (16:9) image is recommended.</p>
                                    @error('home_image_1')
                                        <span class="mt-2 text-sm text-red-600">{{ $message }}</span>
                                    @enderror
                                </div>

                                <!-- Home Heading Text -->
                                <div class="sm:col-span-6">
                                    <label for="home_heading_text" class="block text-sm font-medium text-gray-700">Main Title</label>
                                    <div class="mt-1">
                                        <input type="text" id="home_heading_text" name="home_heading_text" value="{{ old('home_heading_text') }}" class="block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm" />
                                    </div>
                                    @error('home_heading_text')
                                        <span class="mt-2 text-sm text-red-600">{{ $message }}</span>
                                    @enderror
                                </div>

                                <!-- Home Paragraph Text -->
                                <div class="sm:col-span-6">
                                    <label for="home_paragraph_text" class="block text-sm font-medium text-gray-700">Description Text</label>
                                    <div class="mt-1">
                                        <textarea id="home_paragraph_text" name="home_paragraph_text" rows="4" class="block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm">{{ old('home_paragraph_text') }}</textarea>
                                    </div>
                                    @error('home_paragraph_text')
                                        <span class="mt-2 text-sm text-red-600">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>

                            <!-- Services Section -->
                            <div class="pt-8">
                                <div class="mb-6 text-center">
                                    <h3 class="text-lg font-medium leading-6 text-gray-900">Services Section</h3>
                                    <p class="mt-1 text-sm text-gray-500">Configure the heading and description for the services section.</p>
                                    <div class="flex justify-center">
                                        <img class="w-15 mx-auto rounded shadow" src="{{ asset('images/services.jpg') }}" alt="Application hero" width="445">
                                        <div class="grid grid-cols-1 gap-y-6 gap-x-4 sm:grid-cols-6">
                                        </div>
                                    </div>
                                </div>

                                <div class="grid grid-cols-1 gap-y-6 gap-x-4 sm:grid-cols-6">
                                    <!-- Services Heading Text -->
                                    <div class="sm:col-span-6">
                                        <label for="services_heading_text" class="block text-sm font-medium text-gray-700">Services Title</label>
                                        <div class="mt-1">
                                            <input type="text" id="services_heading_text" name="services_heading_text" value="{{ old('services_heading_text') }}" class="block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm" />
                                        </div>
                                        @error('services_heading_text')
                                            <span class="mt-2 text-sm text-red-600">{{ $message }}</span>
                                        @enderror
                                    </div>

                                    <!-- Services Paragraph Text -->
                                    <div class="sm:col-span-6">
                                        <label for="services_paragraph_text" class="block text-sm font-medium text-gray-700">Services Description</label>
                                        <div class="mt-1">
                                            <textarea id="services_paragraph_text" name="services_paragraph_text" rows="4" class="block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm">{{ old('services_paragraph_text') }}</textarea>
                                        </div>
                                        @error('services_paragraph_text')
                                            <span class="mt-2 text-sm text-red-600">{{ $message }}</span>
                                        @enderror
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Cards Section -->
<!-- Cards Section -->
<div class="pt-8">
    <div class="mb-6 text-center">
        <h3 class="text-lg font-medium leading-6 text-gray-900">Cards Section</h3>
        <p class="mt-1 text-sm text-gray-500">Configure the images and texts for the three service cards below.</p>
    </div>


    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <!-- Card 1 -->
        <div class="border p-4 rounded-lg shadow-sm flex flex-col h-full">
            <label class="block text-sm font-medium text-gray-700">Card 1 Image</label>
            <div class="mt-1 flex items-center">
                <label class="cursor-pointer inline-flex items-center px-4 py-2 bg-white-600 text-white text-sm font-medium rounded-md shadow hover:bg-slate-100 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-slate-100">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="black" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-5 w-5 mr-2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v6m3-3H9m12 0a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                    </svg>
                    <span class="text-gray-500">Choose Image</span>
                    <input 
                        id="card_1_image" 
                        name="card_1_image" 
                        type="file" 
                        class="hidden" 
                        accept="image/*"
                        onchange="previewImage(event, 'card_1_preview'); document.getElementById('card_1_image_filename').textContent = this.files[0]?.name || 'No file chosen';"
                    />
                </label>
                <span id="card_1_image_filename" class="ml-4 text-gray-500 text-sm">No file chosen</span>
            </div>
            <img id="card_1_preview" class="mt-2 w-full h-40 object-cover rounded shadow hidden" alt="Card 1 Preview">

            <label class="block text-sm font-medium text-gray-700 mt-3">Card 1 Text 1</label>
            <input type="text" name="card_1_text_1" value="{{ old('card_1_text_1') }}" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm sm:text-sm">

            <label class="block text-sm font-medium text-gray-700 mt-3">Card 1 Text 2</label>
            <input type="text" name="card_1_text_2" value="{{ old('card_1_text_2') }}" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm sm:text-sm">
        </div>

        <!-- Card 2 -->
        <div class="border p-4 rounded-lg shadow-sm flex flex-col">
            <label class="block text-sm font-medium text-gray-700">Card 2 Image</label>
            <div class="mt-1 flex items-center">
                <label class="cursor-pointer inline-flex items-center px-4 py-2 bg-white-600 text-white text-sm font-medium rounded-md shadow hover:bg-slate-100 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-slate-100">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="black" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-5 w-5 mr-2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v6m3-3H9m12 0a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                    </svg>
                    <span class="text-gray-500">Choose Image</span>
                    <input 
                        id="card_2_image" 
                        name="card_2_image" 
                        type="file" 
                        class="hidden" 
                        accept="image/*"
                        onchange="previewImage(event, 'card_2_preview'); document.getElementById('card_2_image_filename').textContent = this.files[0]?.name || 'No file chosen';"
                    />
                </label>
                <span id="card_2_image_filename" class="ml-4 text-gray-500 text-sm">No file chosen</span>
            </div>
            <img id="card_2_preview" class="mt-2 w-full h-40 object-cover rounded shadow hidden" alt="Card 2 Preview">

            <label class="block text-sm font-medium text-gray-700 mt-3">Card 2 Text 1</label>
            <input type="text" name="card_2_text_1" value="{{ old('card_2_text_1') }}" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm sm:text-sm">

            <label class="block text-sm font-medium text-gray-700 mt-3">Card 2 Text 2</label>
            <input type="text" name="card_2_text_2" value="{{ old('card_2_text_2') }}" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm sm:text-sm">
        </div>

        <!-- Card 3 -->
        <div class="border p-4 rounded-lg shadow-sm flex flex-col">
            <label class="block text-sm font-medium text-gray-700">Card 3 Image</label>
            <div class="mt-1 flex items-center">
                <label class="cursor-pointer inline-flex items-center px-4 py-2 bg-white-600 text-white text-sm font-medium rounded-md shadow hover:bg-slate-100 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-slate-100">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="black" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-5 w-5 mr-2"></svg>
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v6m3-3H9m12 0a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                    </svg>
                    <span class="text-gray-500">Choose Image</span>
                    <input 
                        id="card_3_image" 
                        name="card_3_image" 
                        type="file" 
                        class="hidden" 
                        accept="image/*"
                        onchange="previewImage(event, 'card_3_preview'); document.getElementById('card_3_image_filename').textContent = this.files[0]?.name || 'No file chosen';"
                    />
                </label>
                <span id="card_3_image_filename" class="ml-4 text-gray-500 text-sm">No file chosen</span>
            </div>
            <img id="card_3_preview" class="mt-2 w-full h-40 object-cover rounded shadow hidden" alt="Card 3 Preview">

            <label class="block text-sm font-medium text-gray-700 mt-3">Card 3 Text 1</label>
            <input type="text" name="card_3_text_1" value="{{ old('card_3_text_1') }}" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm sm:text-sm">

            <label class="block text-sm font-medium text-gray-700 mt-3">Card 3 Text 2</label>
            <input type="text" name="card_3_text_2" value="{{ old('card_3_text_2') }}" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm sm:text-sm">
        </div>
    </div>
</div>

<script>
function previewImage(event, previewId) {
    const input = event.target;
    const preview = document.getElementById(previewId);
    if (input.files && input.files[0]) {
        const reader = new FileReader();
        reader.onload = function(e) {
            preview.src = e.target.result;
            preview.classList.remove('hidden');
        }
        reader.readAsDataURL(input.files[0]);
    } else {
        preview.src = '';
        preview.classList.add('hidden');
    }
}
</script>

<!-- Home Image 2 -->
<div class="sm:col-span-6">
    <label for="home_image_2" class="block text-sm font-medium text-gray-700">Secondary Image</label>

    
    <div class="flex justify-center my-8">
        <img class="w-15 mx-auto rounded shadow" src="{{ asset('images/photos.png') }}" alt="Application hero" width="445">
    </div>
    <div class="mt-1 flex items-center">
        <label class="cursor-pointer inline-flex items-center px-4 py-2 bg-white-600 text-white text-sm font-medium rounded-md shadow hover:bg-slate-100 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-slate-100">
            <svg xmlns="http://www.w3.org/2000/svg" fill="black" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-5 w-5 mr-2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v6m3-3H9m12 0a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
            </svg>
            <span class="text-gray-500">Choose Image</span>
            <input id="home_image_2" name="home_image_2" type="file" class="hidden" accept="image/*" onchange="document.getElementById('home_image_2_filename').textContent = this.files[0]?.name || 'No file chosen';" />
        </label>
        <span id="home_image_2_filename" class="ml-4 text-gray-500 text-sm">No file chosen</span>
    </div>
</div>

<!-- Home Image Heading Text -->
<div class="sm:col-span-6">
    <label for="home_image_heading_text" class="block text-sm font-medium text-gray-700">Image Title</label>
    <input type="text" id="home_image_heading_text" name="home_image_heading_text" value="{{ old('home_image_heading_text') }}" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm sm:text-sm">
</div>

<!-- Home Image Paragraph Text -->
<div class="sm:col-span-6">
    <label for="home_image_paragraph_text" class="block text-sm font-medium text-gray-700">Image Description</label>
    <textarea id="home_image_paragraph_text" name="home_image_paragraph_text" rows="3" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm sm:text-sm">{{ old('home_image_paragraph_text') }}</textarea>
</div>


<!-- Carousel 1 -->
<div class="pt-8">
    <div class="mb-6 text-center">
        <h3 class="text-lg font-medium leading-6 text-gray-900">Carousel 1 Images</h3>
        <p class="mt-1 text-sm text-gray-500">Upload up to 3 images for carousel 1.</p>
    </div>

    <div class="flex justify-center my-8">
        <img class="w-15 mx-auto rounded shadow" src="{{ asset('images/CARROUSEL1.png') }}" alt="Application hero" width="445">
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-6">
        @for ($i = 1; $i <= 3; $i++)
            <div class="border p-4 rounded-lg shadow-sm flex flex-col">
                <label class="block text-sm font-medium text-gray-700">Image {{ $i }}</label>
                <div class="mt-1 flex items-center">
                    <label class="cursor-pointer inline-flex items-center px-4 py-2 bg-white-600 text-white text-sm font-medium rounded-md shadow hover:bg-slate-100 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-slate-100">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="black" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-5 w-5 mr-2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v6m3-3H9m12 0a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                        </svg>
                        <span class="text-gray-500">Choose Image</span>
                        <input id="carousel_1_image_{{ $i }}" name="carousel_1_image_{{ $i }}" type="file" class="hidden" accept="image/*" onchange="previewImage(event, 'carousel_1_preview_{{ $i }}'); document.getElementById('carousel_1_filename_{{ $i }}').textContent = this.files[0]?.name || 'No file chosen';" />
                    </label>
                    <span id="carousel_1_filename_{{ $i }}" class="ml-4 text-gray-500 text-sm">No file chosen</span>
                </div>
                <img id="carousel_1_preview_{{ $i }}" class="mt-2 w-full h-40 object-cover rounded shadow hidden" alt="Carousel 1 Preview {{ $i }}">
            </div>
        @endfor
    </div>
</div>


<!-- Carousel 2 -->
<div class="pt-8">
    <div class="mb-6 text-center">
        <h3 class="text-lg font-medium leading-6 text-gray-900">Carousel 2 Images</h3>
        <p class="mt-1 text-sm text-gray-500">Upload up to 15 images for carousel 2.</p>
    </div>

        <div class="flex justify-center my-8">
        <img class="w-15 mx-auto rounded shadow" src="{{ asset('images/CARROUSEL2.png') }}" alt="Application hero" width="445">
    </div>

    <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-4 gap-6">
        @for ($i = 1; $i <= 15; $i++)
            <div class="border p-4 rounded-lg shadow-sm flex flex-col">
                <label class="block text-sm font-medium text-gray-700">Image {{ $i }}</label>
                <div class="mt-1 flex items-center">
                    <label class="cursor-pointer inline-flex items-center px-4 py-2 bg-white-600 text-white text-sm font-medium rounded-md shadow hover:bg-slate-100 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-slate-100">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="black" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-5 w-5 mr-2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v6m3-3H9m12 0a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                        </svg>
                        <span class="text-gray-500">Choose Image</span>
                        <input id="carousel_2_image_{{ $i }}" name="carousel_2_image_{{ $i }}" type="file" class="hidden" accept="image/*" onchange="previewImage(event, 'carousel_2_preview_{{ $i }}'); document.getElementById('carousel_2_filename_{{ $i }}').textContent = this.files[0]?.name || 'No file chosen';" />
                    </label>
                    <span id="carousel_2_filename_{{ $i }}" class="ml-4 text-gray-500 text-sm">No file chosen</span>
                </div>
                <img id="carousel_2_preview_{{ $i }}" class="mt-2 w-full h-40 object-cover rounded shadow hidden" alt="Carousel 2 Preview {{ $i }}">
            </div>
        @endfor
    </div>
</div>





                        <!-- Submit Button -->
                        <div class="pt-5">
                            <div class="flex justify-center">
                                <button type="submit" class="ml-3 inline-flex justify-center py-2 px-4 border border-transparent shadow-sm text-sm font-medium rounded-md text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                                    Save Configuration
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>