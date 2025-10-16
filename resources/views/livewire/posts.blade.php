

<div class="p-6 bg-black w-full text-white">

 
<div class="mb-6 bg-gray-700 p-6 rounded-lg shadow-md">
    @if ($view_mode)
        @include('livewire.view')   
    @elseif ($edit_mode)
        @include('livewire.edit')
    @else
        @include('livewire.create')
    @endif
    <x-toast position="toast-top toast-center" />
</div>


    
    <div class="mb-4">
      

            <x-button label="Search" wire:click="toggleSearch" class="btn-primary" />
             <x-button label="Reset" wire:click="resetSearch" class="btn-secondary" />
    </div>

  
    <div class="bg-gray-800 p-6 rounded-lg shadow-md overflow-x-auto">
        <table class="table-auto w-full border-collapse border border-gray-600 text-left">
              <thead class="bg-gray-700">
        <tr>
            <th class="px-4 py-2 border border-gray-600">
                ID
                @if($showSearch)
                    <input type="text" wire:model.live="search.id" class="w-full px-2 py-1 text-white bg-gray-800 border border-gray-500 rounded" placeholder="Search ID">
                @endif
            </th>
            <th class="px-4 py-2 border border-gray-600">
                Name
                @if($showSearch)
                    <input type="text" wire:model.live="search.name" class="w-full px-2 py-1 text-white bg-gray-800 border border-gray-500 rounded " placeholder="Search Name">
                @endif
            </th>
            <th class="px-4 py-2 border border-gray-600">
                Phone
                @if($showSearch)
                    <input type="number" wire:model.live="search.phone" class="w-full px-2 py-1 text-white bg-gray-800 border border-gray-500 rounded" placeholder="Search Phone">
                @endif
            </th>
            <th class="px-4 py-2 border border-gray-600">
                Email
                @if($showSearch)
                    <input type="text" wire:model.live="search.email" class="w-full px-2 py-1 text-white bg-gray-800 border border-gray-500 rounded" placeholder="Search Email">
                @endif
            </th>
            <th class="px-4 py-2 border border-gray-600">
                Course
                @if($showSearch)
                    <input type="text" wire:model.live="search.course" class="w-full px-2 py-1 text-white bg-gray-800 border border-gray-500 rounded" placeholder="Search Course">
                @endif
            </th>
            <th class="px-4 py-2 border border-gray-600">
                Address
                @if($showSearch)
                    <input type="text" wire:model.live="search.address" class="w-full px-2 py-1 text-white bg-gray-800 border border-gray-500 rounded" placeholder="Search Address">
                @endif
            </th>
            
            <th class="px-4 py-2 border border-gray-600">Files</th>


            <th class="px-4 py-2 border border-gray-600">Action</th>
        </tr>
    </thead>
            <tbody>
               @forelse ($posts ?? [] as $post)
                    <tr class="hover:bg-gray-700">
                        <td class="px-4 py-2 border border-gray-600">{{ $post->id }}</td>
                        <td class="px-4 py-2 border border-gray-600">{{ $post->name }}</td>
                        <td class="px-4 py-2 border border-gray-600">{{ $post->phone }}</td>
                        <td class="px-4 py-2 border border-gray-600">{{ $post->email }}</td>
                        <td class="px-4 py-2 border border-gray-600">
                            @php
                                $courseIds = explode(',', $post->courses ?? '');
                                $courseTexts = array_map(fn($id) => $courseNames[$id] ?? $id, $courseIds);
                            @endphp
                            {{ implode(', ', $courseTexts) }}
                        </td>
                        <td class="px-4 py-2 border border-gray-600">{{ $post->address }}</td>
                        <td class="px-4 py-2 border border-gray-600">
   @if(!empty($post->files))
    <ul>
        @foreach(explode(',', $post->files) as $file)
            <li>
                <a href="{{ asset('storage/uploads/' . $file) }}" target="_blank" class="text-blue-400 underline">
                    {{ $file }}
                </a>
            </li>
        @endforeach
    </ul>
@else
    <span class="text-gray-400">No files</span>
@endif

</td>

                        <td class="px-4 py-2 border border-gray-600 flex gap-2">
                            <x-mary-button class="btn-primary btn-sm" wire:click="view({{ $post->id }})">View</x-mary-button>
                            <x-mary-button class="btn-primary btn-sm" wire:click="edit({{ $post->id }})">Edit</x-mary-button>
                            <x-mary-button 
                                class="btn btn-danger btn-sm !bg-red-500 hover:!bg-red-600" 
                                wire:click="confirmDelete({{ $post->id }})">
                                Delete
                            </x-mary-button>
                        </td>
                    </tr>
               @empty
                    <tr>
                            <td colspan="8" class="px-4 py-2 border border-gray-600 text-center">
            <img src="{{ asset('images/no-data.png') }}" alt="No Data" class="mx-auto w-32 h-32 opacity-70">
            <p class="text-gray-400 mt-2">No data to display</p>
        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>

      
        @if($showDeleteModal)
            <div class="fixed inset-0 flex items-center justify-center bg-black bg-opacity-50 z-50">
                <div class="bg-gray-800 text-white rounded-lg shadow-lg p-6 w-96">
                    <h2 class="text-xl font-semibold mb-4">Are you sure?</h2>
                    <p class="mb-6">Do you really want to delete this record? This action cannot be undone.</p>
                    <div class="flex justify-end gap-2">
                        <x-mary-button class="btn-secondary" wire:click="closeDeleteModal">Cancel</x-mary-button>
                        <x-mary-button class="btn-danger !bg-red-500 hover:!bg-red-600" wire:click="delete">Delete</x-mary-button>
                    </div>
                </div>
            </div>
        @endif
    </div>
</div>
