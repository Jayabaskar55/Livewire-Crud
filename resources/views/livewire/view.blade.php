<form class="space-y-6">

  <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
    <div>
      <label class="block text-sm font-medium text-white">Name:</label>
      <input wire:model="name" type="text" placeholder="Enter Name" disabled
        class="mt-1 block w-full border-2 border-white rounded-md bg-gray-600 text-white placeholder-white px-3 py-2 sm:text-sm focus:outline-none cursor-not-allowed">
    </div>

    <div>
      <label class="block text-sm font-medium text-white">Phone:</label>
      <input wire:model="phone" type="number" placeholder="Enter Phone" disabled
        class="mt-1 block w-full border-2 border-white rounded-md bg-gray-600 text-white placeholder-white px-3 py-2 sm:text-sm focus:outline-none cursor-not-allowed">
    </div>
  </div>

  <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
    <div>
      <label class="block text-sm font-medium text-white">Email:</label>
      <input wire:model="email" type="email" placeholder="Enter Email" disabled
        class="mt-1 block w-full border-2 border-white rounded-md bg-gray-600 text-white placeholder-white px-3 py-2 sm:text-sm focus:outline-none cursor-not-allowed">
    </div>

    <div>
      <label class="block text-sm font-medium text-white">Address:</label>
      <textarea wire:model="address" placeholder="Enter Address" disabled
        class="mt-1 block w-full border-2 border-white rounded-md bg-gray-600 text-white placeholder-white px-3 py-2 sm:text-sm focus:outline-none cursor-not-allowed"></textarea>
    </div>
  </div>

  <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
    <div>
      <label class="block text-sm font-medium text-white">Course:</label>
      <select wire:model="courses" disabled
        class="mt-1 block w-full border-2 border-white rounded-md bg-gray-600 text-white px-3 py-2 sm:text-sm focus:outline-none cursor-not-allowed">
        <option value="0">Select a course</option>
        <option value="1">Laravel</option>
        <option value="2">React</option>
        <option value="3">Node.js</option>
        <option value="4">Vue.js</option>
        <option value="5">Python</option>
      </select>
    </div>

<div class="w-full ">
    <label class="block text-sm font-medium text-white mb-2">Upload Files / Photos <span class="text-red-500">*</span></label>
    
    <div class="flex items-center justify-between border-2 border-white rounded-md px-3 py-2 bg-transparent">
       <input wire:model="files" type="file" class="cursor-not-allowed" disabled >

        <span class="text-gray-400 text-sm ml-2">Select files</span>
    </div>
    @error('files') 
        <span class="text-red-500 text-sm">{{ $message }}</span> 
    @enderror

   @if ($files && count($files) > 0)
    <ul class="mt-3 space-y-2">
        @foreach ($files as $index => $file)
            <li class="flex items-center justify-between bg-gray-800 text-white px-3 py-2 rounded-md">
                <div>
                    @if ($file instanceof \Illuminate\Http\UploadedFile)
                        <p class="text-sm font-medium">{{ $file->getClientOriginalName() }}</p>
                        <p class="text-xs text-gray-400">{{ number_format($file->getSize() / 1024, 2) }} KB • {{ $file->getClientOriginalExtension() }}</p>
                    @else
                        <p class="text-sm font-medium">{{ $file }}</p>
                        <p class="text-xs text-gray-400">
                            @php
                                $filePath = storage_path('app/public/uploads/'.$file);
                            @endphpj
                            {{ file_exists($filePath) ? number_format(filesize($filePath) / 1024, 2).' KB' : 'File missing' }}
                            • {{ pathinfo($file, PATHINFO_EXTENSION) }}
                        </p>
                    @endif
                </div>
                <button type="button" wire:click="removeFile({{ $index }})" class="text-red-500 hover:text-red-400 font-bold text-lg cursor-not-allowed " disabled>&times;</button>
            </li>
        @endforeach
    </ul>
@endif

</div>



<div class="flex justify-end mt-6 ">
    <button 
        type="button"
        onclick="window.location='{{ url('/') }}'" 
        class="px-6 py-2 bg-[#5754E8] hover:bg-blue-700 text-white font-semibold rounded-md shadow-md">
        ← Back
    </button>
</div>


</form>
