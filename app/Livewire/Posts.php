<?php


namespace App\Livewire;


use App\Models\Post;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Str;
use Livewire\Component;
use Livewire\WithFileUploads;
use Mary\Traits\Toast;

class Posts extends Component
{
    use Toast, WithFileUploads;

    public $name, $phone, $email, $address;
    public $courses;
    public $files = [];

    public $post_id;
    public $edit_mode = false;

    public $delete_id = null;
    public $showDeleteModal = false;
    protected $maxFiles = 5;
    protected $maxFileSize = 5120;
    public $showSearch = false;
    public $search = [
        'id' => '',
        'name' => '',
        'phone' => '',
        'email' => '',
        'course' => '',
        'address' => '',
    ];



    public function mount()
    {
        $this->resetInputFields();
    }


    private function rules($update = false)
    {
        $emailRule = $update
            ? 'required|email|unique:posts,email,' . $this->post_id
            : 'required|email|unique:posts,email';

        return [
            'name' => 'required|string|max:255',
            'phone' => ['nullable', 'digits:10'],
            'email' => $emailRule,
            'courses' => 'required',
            'address' => 'required|string',
            'files' => [
                $update ? 'nullable' : 'required',
                'array',
                'max:5',
            ],
            'files.*' => 'file|max:5120|mimes:jpg,jpeg,png,pdf,doc,docx',
        ];
    }




    public function store()
    {
        $validated_data = $this->validate($this->rules());

        $uploadedFileNames = [];

        if (is_array($this->files) && count($this->files) > 0) {

            $baseName = Str::of($validated_data['name'])->lower()->replace(' ', '_');

            $index = 1;
            foreach ($this->files as $file) {
                if ($file instanceof UploadedFile) {
                    $extension = $file->getClientOriginalExtension();
                    $filename = "{$baseName}_{$index}.{$extension}";


                    $file->storeAs('uploads', $filename, 'public');

                    $uploadedFileNames[] = $filename;
                    $index++;
                }
            }
        }

        $validated_data['files'] = implode(',', $uploadedFileNames);


        Post::create($validated_data);

        $this->toast(type: 'success', title: 'Saved successfully', css: 'alert-success');

        $this->resetInputFields();
    }




    private function resetInputFields()
    {
        $this->name = '';
        $this->phone = '';
        $this->email = '';
        $this->courses = '';
        $this->address = '';
        $this->files = [];
        $this->post_id = null;
        $this->edit_mode = false;
    }

    public $view_mode = false;

    public function view($id)
    {
        $post = Post::findOrFail($id);

        $this->name = $post->name;
        $this->phone = $post->phone;
        $this->email = $post->email;
        $this->courses = $post->courses ?? '';
        $this->address = $post->address;


        $this->files = !empty($post->files) ? explode(',', $post->files) : [];

        $this->post_id = $id;
        $this->edit_mode = false;
        $this->view_mode = true;
    }




    public function edit($id)
    {
        $post = Post::findOrFail($id);

        $this->name = $post->name;
        $this->phone = $post->phone;
        $this->email = $post->email;
        $this->courses = $post->courses ?? '';
        $this->address = $post->address;

        $this->files = !empty($post->files) ? explode(',', $post->files) : [];

        $this->post_id = $id;
        $this->edit_mode = true;
        $this->view_mode = false;
    }




    public function update()
    {

        try {
            $post = Post::findOrFail($this->post_id);

            $validated_data = $this->validate($this->rules(true));


            $existingFiles = !empty($post->files) ? explode(',', $post->files) : [];


            $newFiles = [];
            $baseName = Str::of($validated_data['name'])->lower()->replace(' ', '_');
            $index = 1;

            if (is_array($this->files) && count($this->files) > 0) {
                foreach ($this->files as $file) {
                    if ($file instanceof UploadedFile) {
                        $extension = $file->getClientOriginalExtension();
                        $filename = "{$baseName}_{$index}.{$extension}";

                        $file->storeAs('uploads', $filename, 'public');

                        $newFiles[] = $filename;
                        $index++;
                    } elseif (is_string($file)) {

                        $newFiles[] = $file;
                    }
                }
            }


            foreach ($existingFiles as $existingFile) {
                if (!in_array($existingFile, $newFiles)) {
                    $filePath = storage_path('app/public/uploads/' . $existingFile);
                    if (file_exists($filePath)) {
                        unlink($filePath);
                    }
                }
            }


            $validated_data['files'] = count($newFiles) > 0 ? implode(',', $newFiles) : null;

            $post->update($validated_data);

            $this->toast(type: 'info', title: 'Updated successfully!', css: 'alert-info');

            $this->resetInputFields();
        } catch (\Exception $e) {

            $this->toast(
                type: 'error',
                title: 'Update failed: ' . $e->getMessage(),
                css: 'alert-danger'
            );
        }
    }




    public function cancelUpdate()
    {
        $this->resetInputFields();
    }


    public function removeFile($index)
    {
        if (isset($this->files[$index])) {
            unset($this->files[$index]);
            $this->files = array_values($this->files);
        }
    }


    public function confirmDelete($id)
    {
        $this->delete_id = $id;
        $this->showDeleteModal = true;
    }

    public function delete()
    {
        if ($this->delete_id) {
            Post::find($this->delete_id)->delete();

            $this->toast(
                type: 'error',
                title: 'Record deleted successfully!',
                css: 'bg-red-600'
            );

            $this->closeDeleteModal();
        }
    }


    public function closeDeleteModal()
    {
        $this->delete_id = null;
        $this->showDeleteModal = false;
    }

    public function toggleSearch()
    {
        $this->showSearch = !$this->showSearch;
    }

    public $courseNames = [
        1 => 'Laravel',
        2 => 'React',
        3 => 'node.js',
        4 => 'vue.js',
        5 => 'python',
    ];

    public function getPostsProperty()
    {
        $query = Post::query();


        $query->when($this->search['course'], function ($q) {
            $searchName = strtolower($this->search['course']);

            $ids = array_keys(array_filter($this->courseNames, fn($name) => str_contains(strtolower($name), $searchName)));
            if (!empty($ids)) {

                foreach ($ids as $id) {
                    $q->orWhere('courses', 'like', "%$id%");
                }
            } else {

                $q->whereRaw('0=1');
            }
        });

        return $query
            ->when($this->search['id'], fn($q) => $q->where('id', $this->search['id']))
            ->when($this->search['name'], fn($q) => $q->where('name', 'like', '%' . $this->search['name'] . '%'))
            ->when($this->search['phone'], fn($q) => $q->where('phone', 'like', '%' . $this->search['phone'] . '%'))
            ->when($this->search['email'], fn($q) => $q->where('email', 'like', '%' . $this->search['email'] . '%'))
            ->when($this->search['address'], fn($q) => $q->where('address', 'like', '%' . $this->search['address'] . '%'))
            ->get();
    }

    public function resetSearch()
    {
        $this->search = [
            'id' => '',
            'name' => '',
            'phone' => '',
            'email' => '',
            'course' => '',
            'address' => '',
        ];
    }


    public function render()
    {

        return view('livewire.posts', [
            'posts' => $this->posts,
        ]);
    }
}
