                            <div @click.away="showAddModal = false"
                                class="bg-white rounded-lg shadow-lg w-full max-w-2xl max-h-[80vh] overflow-y-auto p-6">
                                <div class="flex justify-end items-center mb-4">
                                    <button @click="showAddModal = false"
                                        class="text-gray-500 hover:text-gray-700">✕</button>
                                </div>

                                <form method="POST" action="{{ route('employees.documents.store', $employee->id) }}"
                                    enctype="multipart/form-data">
                                    @csrf


                                    <label>Name
                                        <input type="text" name="file_name" required>
                                    </label>
                                    <label>File</label>
                                    <input type="file" name="document" required>

                                    <input type="hidden" name="category" :value="docType">

                                    <button type="submit">Add</button>
                                </form>
                            </div>
