<div @click.away="showAddModal = false" x-cloak
    class="bg-white rounded-lg shadow-lg w-full max-w-2xl max-h-[80vh] overflow-y-auto p-6">
    <div class="flex justify-end items-center mb-4">
        <button @click="showAddModal = false" class="text-gray-500 hover:text-gray-700">✕</button>
    </div>

    <form id="add-document-form" method="POST" action="{{ route('employees.documents.store', $employee->id) }}"
        enctype="multipart/form-data">
        @csrf

        <input type="text" name="file_name" id="file_name_input" required placeholder="FileName"
            maxlength="100"
            class="mt-1 block rounded-md border-gray-300 shadow-sm
            focus:border-blue-500 focus:ring-blue-500 sm:text-sm mb-2">

        <input type="file" name="document" id="document_file_input" required
            class="block w-full text-sm text-gray-900 py-2 file:mr-4 file:py-2
            file:px-4 file:rounded-md file:border-0 file:bg-blue-600 border-none
            file:text-white hover:file:bg-blue-700 transition duration-200 ease" style="border:none !important;">

        <div id="file-size-error" class="text-red-500 text-sm mt-2 hidden">
            Attention! Files exceed the maximum size of 30 Mb and will not be uploaded. Please select another file.
        </div>

        <input type="hidden" name="category" :value="docType">

        <button type="submit" id="add-document-button" class="ml-auto button button-edit hover:bg-blue-700">Add</button>
    </form>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const fileInput = document.getElementById('document_file_input');
        const submitButton = document.getElementById('add-document-button');
        const form = document.getElementById('add-document-form');
        const errorDiv = document.getElementById('file-size-error');
        const maxSize = 30 * 1024 * 1024; 

        fileInput.addEventListener('change', function() {
            if (this.files.length > 0) {
                const fileSize = this.files[0].size;
                if (fileSize > maxSize) {
                    errorDiv.classList.remove('hidden');
                    submitButton.disabled = true;
                    submitButton.classList.add('bg-gray-400', 'cursor-not-allowed');
                } else {
                    errorDiv.classList.add('hidden');
                    submitButton.disabled = false;
                    submitButton.classList.remove('bg-gray-400', 'cursor-not-allowed');
                }
            } else {
                errorDiv.classList.add('hidden');
                submitButton.disabled = false;
                submitButton.classList.remove('bg-gray-400', 'cursor-not-allowed');
            }
        });
    });
</script>