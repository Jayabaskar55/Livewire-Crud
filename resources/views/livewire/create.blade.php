<form class="space-y-6" wire:submit.prevent="store" enctype="multipart/form-data">



    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 ">
        <div>
            <label class="block text-sm font-medium text-white">Name:<span class="text-red-500">*</span></label>
            <input wire:model="name" type="text" placeholder="Enter Name"
                class="mt-1 block w-full border-2 border-white rounded-md bg-transparent text-white placeholder-white px-3 py-2 sm:text-sm focus:outline-none">
            @error('name')
                <span class="text-red-500 text-sm">{{ $message }}</span>
            @enderror
        </div>

        <div>
            <label class="block text-sm font-medium text-white">Phone:</label>
            <input wire:model="phone" type="tel" placeholder="Enter Phone"
                class="mt-1 block w-full border-2 border-white rounded-md bg-transparent text-white placeholder-white px-3 py-2 sm:text-sm focus:outline-none">
            @error('phone')
                <span class="text-red-500 text-sm">{{ $message }}</span>
            @enderror
        </div>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <div>
            <label class="block text-sm font-medium text-white">Email:<span class="text-red-500">*</span></label>
            <input wire:model="email" type="email" placeholder="Enter Email"
                class="mt-1 block w-full border-2 border-white rounded-md bg-transparent text-white placeholder-white px-3 py-2 sm:text-sm focus:outline-none">
            @error('email')
                <span class="text-red-500 text-sm">{{ $message }}</span>
            @enderror
        </div>
        <div>
            <label class="block text-sm font-medium text-white">Address:<span class="text-red-500">*</span></label>
            <textarea wire:model="address" placeholder="Enter Address"
                class="mt-1 block w-full border-2 border-white rounded-md bg-transparent text-white placeholder-white px-3 py-2 sm:text-sm focus:outline-none"></textarea>
            @error('address')
                <span class="text-red-500 text-sm">{{ $message }}</span>
            @enderror
        </div>

    </div>


    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">


        <div>
            <label class="block text-sm font-medium text-white">Course:<span class="text-red-500">*</span></label>
            <select wire:model="courses"
                class="mt-1 block w-full border-2 border-white rounded-md bg-[#364153] text-white px-3 py-2 sm:text-sm focus:outline-none">
                <option value="0">Select a course</option>
                <option value="1" {{ $courses === 'Laravel' ? 'selected' : '' }}>Laravel</option>
                <option value="2" {{ $courses === 'React' ? 'selected' : '' }}>React</option>
                <option value="3" {{ $courses === 'Node.js' ? 'selected' : '' }}>Node.js</option>
                <option value="4" {{ $courses === 'Vue.js' ? 'selected' : '' }}>Vue.js</option>
                <option value="5" {{ $courses === 'Python' ? 'selected' : '' }}>Python</option>
            </select>
            @error('courses')
                <span class="text-red-500 text-sm">{{ $message }}</span>
            @enderror
        </div>


        <div class="w-full ">
            <label class="block text-sm font-medium text-white mb-2">Upload Files / Photos <span
                    class="text-red-500">*</span></label>

            <div class="flex items-center justify-between border-2 border-white rounded-md px-3 py-2 bg-transparent">
                <input wire:model="files" type="file" multiple>

                <span class="text-gray-400 text-sm ml-2">Select files</span>
            </div>
            @error('files')
                <span class="text-red-500 text-sm">{{ $message }}</span>
            @enderror

            @if ($files && count($files) > 0)
                <ul class="mt-3 space-y-2 ">
                    @foreach ($files as $index => $file)
                        <li class="flex items-center justify-between bg-gray-800 text-white px-3 py-2 rounded-md">
                            <div>
                                <p class="text-sm font-medium">{{ $file->getClientOriginalName() }}</p>
                                <p class="text-xs text-gray-400">{{ number_format($file->getSize() / 1024, 2) }} KB •
                                    {{ $file->getClientOriginalExtension() }}</p>
                            </div>
                            <button type="button" wire:click="removeFile({{ $index }})"
                                class="text-red-500 hover:text-red-400 font-bold text-lg">&times;</button>

                        </li>
                    @endforeach
                </ul>
            @endif
        </div>


    </div>


    <div>
        <button wire:click.prevent="store()"
            class="inline-flex justify-center py-2 px-4 border border-transparent shadow-sm text-sm font-medium rounded-md text-white bg-green-600 hover:bg-green-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-green-500">
            Save
        </button>
    </div>
</form>
