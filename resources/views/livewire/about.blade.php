<!DOCTYPE html>
<html>
<head>
    <title>About Livewire CRUD Project</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-900 text-white min-h-screen p-6">
    <div class="max-w-4xl mx-auto">
        <h1 class="text-4xl font-bold mb-6 text-center">About This Laravel Livewire CRUD Project</h1>

        <section class="mb-6">
            <h2 class="text-2xl font-semibold mb-2">What is CRUD?</h2>
            <p class="mb-2">
                CRUD stands for <span class="font-bold">Create, Read, Update, and Delete</span>. 
                It is the basic operations you can perform on any database or data storage system. 
                In this project, we use Laravel Livewire to build a dynamic CRUD interface without writing much JavaScript.
            </p>
        </section>

        <section class="mb-6">
            <h2 class="text-2xl font-semibold mb-2">Features of this Project</h2>
            <ul class="list-disc ml-6 space-y-1">
                <li>Dynamic data management with Livewire components.</li>
                <li>Create new records directly from the form.</li>
                <li>List all records in a responsive table.</li>
                <li>Edit or update any record inline or via modal.</li>
                <li>Delete records with confirmation.</li>
                <li>Search and filter functionality.</li>
                <li>Real-time feedback and notifications.</li>
            </ul>
        </section>

        <section class="mb-6">
            <h2 class="text-2xl font-semibold mb-2">How CRUD Works Here</h2>
            <div class="space-y-4">
                <div>
                    <h3 class="text-xl font-bold">1. Create</h3>
                    <p>Add a new record by filling the form fields and clicking the <span class="font-semibold">Submit</span> button. 
                    The data is saved to the database immediately, and the table updates automatically without page reload.</p>
                </div>
                <div>
                    <h3 class="text-xl font-bold">2. Read / List</h3>
                    <p>All records are displayed in a table below the form. You can see all the information at a glance. 
                    Pagination can be added if there are many records.</p>
                </div>
                <div>
                    <h3 class="text-xl font-bold">3. Update</h3>
                    <p>Click the <span class="font-semibold">Edit</span> button on any record to open it in edit mode. 
                    Modify the data and save changes. The table updates immediately using Livewire.</p>
                </div>
                <div>
                    <h3 class="text-xl font-bold">4. Delete</h3>
                    <p>Click the <span class="font-semibold">Delete</span> button on a record to remove it from the database. 
                    A confirmation prompt prevents accidental deletion.</p>
                </div>
            </div>
        </section>

        <section class="mb-6">
            <h2 class="text-2xl font-semibold mb-2">Technologies Used</h2>
            <p class="mb-2">
                This project uses <span class="font-bold">Laravel 10</span> and <span class="font-bold">Livewire</span> for reactive components, 
                <span class="font-bold">Tailwind CSS</span> for styling, and <span class="font-bold">MySQL</span> for database storage.
            </p>
        </section>

        <section class="mb-6">
            <h2 class="text-2xl font-semibold mb-2">Conclusion</h2>
            <p>
                This CRUD project demonstrates how Livewire makes it easy to create reactive applications in Laravel 
                without writing complex JavaScript. You can add more features like search, filters, notifications, and export functionality as needed.
            </p>
        </section>

        <div class="text-center mt-8">
            <a href="/" class="bg-blue-500 hover:bg-blue-600 text-white font-semibold py-2 px-4 rounded">
                Back to Home
            </a>
        </div>
    </div>
</body>
</html>
