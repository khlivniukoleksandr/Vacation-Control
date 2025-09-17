    <div x-show="showGeneralModal" x-transition x-cloak
        class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50">
        <div @click.away="showGeneralModal = false"
            class="bg-white rounded-lg shadow-lg w-full max-w-2xl max-h-[80vh] overflow-y-auto p-6">
            <div class="flex justify-between items-center mb-4">
                <h2 class="text-xl font-semibold">General documents</h2>
                <button @click="showGeneralModal = false" class="text-gray-500 hover:text-gray-700">✕</button>
            </div>

            <ul class=" mb-4">
                @foreach ($generalDocuments as $doc)
                    <li class="flex gap-3 pb-2.5 items-center">
                        <a href="{{ asset('storage/' . $doc->file_path) }}" target="_blank" class="link mr-auto">
                            {{ $doc->file_name }} - {{ $doc->added_at->format('Y-m-d') }}
                        </a>
                        <span class="dots"></span>
                        

                        <form id="delete-form-{{ $doc->id }}"
                            action="{{ route('employees.documents.destroy', ['employee' => $employee->id, 'document' => $doc->id]) }}"
                            method="POST">
                            @csrf
                            @method('DELETE')
                            <button type="submit"
                                onclick="return confirm('Are you sure you want to delete the document?')">
                                <svg x-show="editing" width="20" height="20" class="svg-delete">
                                    <use href="/img/icons.svg#icon-bin"></use>
                                </svg>
                            </button>

                        </form>
                    </li>
                @endforeach
            </ul>
