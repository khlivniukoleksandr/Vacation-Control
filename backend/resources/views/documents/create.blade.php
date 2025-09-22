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

        <div class="flex items-center gap-2 mb-2">
            <input type="file" name="document" id="document_file_input" required
                class="block w-full text-sm text-gray-900 py-2 file:mr-4 file:py-2
                file:px-4 file:rounded-md file:border-0 file:bg-blue-600 border-none
                file:text-white hover:file:bg-blue-700 transition duration-200 ease" style="border:none !important;">

            <button type="button" id="clear-file-button"
                    class="text-sm px-4 py-2 rounded-md bg-gray-200 text-gray-700 hover:bg-gray-300 transition duration-200 ease hidden">
                Clear
            </button>
        </div>

        <div id="file-size-error" class="text-red-500 text-sm mt-2 hidden">
            Attention! Files exceed the maximum size of 30 Mb and will not be uploaded. Please select another file.
        </div>

        <input type="hidden" name="category" :value="docType">

        <div class="flex justify-end items-center gap-2 mt-4">
            <button type="submit" id="add-document-button" class="button button-edit hover:bg-blue-700">Add</button>
        </div>
    </form>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const fileInput = document.getElementById('document_file_input');
        const submitButton = document.getElementById('add-document-button');
        const errorDiv = document.getElementById('file-size-error');
        const clearFileBtn = document.getElementById('clear-file-button');
        const form = document.getElementById('add-document-form');
        const maxSize = 30 * 1024 * 1024;

        function updateFileState() {
            if (fileInput.files.length > 0) {
                clearFileBtn.classList.remove('hidden');

                const file = fileInput.files[0];
                const fileSize = file.size;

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
                clearFileBtn.classList.add('hidden');
                errorDiv.classList.add('hidden');
                submitButton.disabled = false;
                submitButton.classList.remove('bg-gray-400', 'cursor-not-allowed');
            }
        }


        fileInput.addEventListener('change', updateFileState);


        clearFileBtn.addEventListener('click', function() {
            fileInput.value = null;
            updateFileState();
        });


        form.addEventListener('submit', function(e) {
            if (fileInput.files.length > 0) {
                const fileSize = fileInput.files[0].size;
                if (fileSize > maxSize) {
                    e.preventDefault();
                    errorDiv.classList.remove('hidden');
                }
            }
        });
    });
</script>