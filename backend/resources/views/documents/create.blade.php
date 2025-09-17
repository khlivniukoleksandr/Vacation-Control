                            <div @click.away="showAddModal = false" x-cloak
                                class="bg-white rounded-lg shadow-lg w-full max-w-2xl max-h-[80vh] overflow-y-auto p-6">
                                <div class="flex justify-end items-center mb-4">
                                    <button @click="showAddModal = false"
                                        class="text-gray-500 hover:text-gray-700">✕</button>
                                </div>

                                <form method="POST" action="{{ route('employees.documents.store', $employee->id) }}"
                                    enctype="multipart/form-data">
                                    @csrf

                                        <input type="text" name="file_name" required placeholder="FileName"
                                            class="mt-1 block rounded-md border-gray-300 shadow-sm
                                            focus:border-blue-500 focus:ring-blue-500 sm:text-sm
                                            mb-2">

                                    <input type="file" name="document" required
                                        class="block w-full text-sm text-gray-900 py-2 file:mr-4 file:py-2
                                        file:px-4 file:rounded-md file:border-0 file:bg-blue-600 border-none
                                        file:text-white hover:file:bg-blue-700 transition duration-200 ease" style="border:none !important;">

                                    <input type="hidden" name="category" :value="docType">

                                    <button type="submit" class="ml-auto button button-edit hover:bg-blue-700">Add</button>
                                </form>
                            </div>
