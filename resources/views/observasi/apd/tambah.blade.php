@extends('layouts.main')
@section('content')
    <main class="w-full pb-16 overflow-y-auto">
        <div class="container px-6 mx-auto grid mt-2">
            <!-- CTA -->
            <form action="{{ route('apd.simpan') }}" method="POST">
                {{ csrf_field() }}
                @if (session()->has('success'))
                    <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative" role="alert">
                        <strong class="font-bold">Success!</strong>
                        <span class="block sm:inline"> {{ session('success') }}</span>
                        <span class="absolute top-0 bottom-0 right-0 px-4 py-3">
                            <svg class="fill-current h-6 w-6 text-green-500" role="button" xmlns="http://www.w3.org/2000/svg"
                                viewBox="0 0 20 20">
                                <title>Close</title>
                                <path
                                    d="M14.348 14.849a1.2 1.2 0 0 1-1.697 0L10 11.819l-2.651 3.029a1.2 1.2 0 1 1-1.697-1.697l2.758-3.15-2.759-3.152a1.2 1.2 0 1 1 1.697-1.697L10 8.183l2.651-3.031a1.2 1.2 0 1 1 1.697 1.697l-2.758 3.152 2.758 3.15a1.2 1.2 0 0 1 0 1.698z" />
                            </svg>
                        </span>
                    </div>
                @endif
                @if (session()->has('error'))
                    <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative" role="alert">
                        <strong class="font-bold">Error!</strong>
                        <span class="block sm:inline"> {{ session('error') }}</span>
                        <span class="absolute top-0 bottom-0 right-0 px-4 py-3">
                            <svg class="fill-current h-6 w-6 text-red-500" role="button" xmlns="http://www.w3.org/2000/svg"
                                viewBox="0 0 20 20">
                                <title>Close</title>
                                <path
                                    d="M14.348 14.849a1.2 1.2 0 0 1-1.697 0L10 11.819l-2.651 3.029a1.2 1.2 0 1 1-1.697-1.697l2.758-3.15-2.759-3.152a1.2 1.2 0 1 1 1.697-1.697L10 8.183l2.651-3.031a1.2 1.2 0 1 1 1.697 1.697l-2.758 3.152 2.758 3.15a1.2 1.2 0 0 1 0 1.698z" />
                            </svg>
                        </span>
                    </div>
                @endif

                <div class="mt-10 sm:mt-0">
                    <div class="md:grid md:grid-cols-1 md:gap-6">
                        <div class="md:col-span-1">
                            <div class="px-6 sm:px-0  justify-between text-center">
                                <h3 class="text-lg font-medium leading-8 text-gray-900">
                                    Form Audit Penggunaan APD
                                </h3>
                            </div>
                        </div>
                        <div class="mt-5 md:mt-0 md:col-span-2">
                            <div class="shadow overflow-hidden sm:rounded-md">
                                <div class="px-4 py-5 bg-white sm:p-6">
                                   <div class="w-full overflow-hidden rounded-lg shadow-xs mt-5">
                     
                                    <div class="w-full overflow-x-auto">
                            <div class="mb-3">
                                    <label for="exampleText0"
                                        class="form-label inline-block mb-2 text-gray-700">Periode</label>
                                    <select class="form-select form-control block w-full px-3 py-1.5 text-base font-normal text-gray-700 bg-white bg-clip-padding border border-solid border-gray-300 rounded transition ease-in-out m-0
                                        focus:text-gray-700 focus:bg-white focus:border-green-400 focus:outline-none"
                                        aria-label="Default select example" name="periode_id"
                                         required>
                                        <option selected>-- Pilih Periode --</option>
                                        @foreach ($periode as $master)
                                        <option value="{{ $master->id }}">{{ $master->nama_periode }}</option>
                                        @endforeach
                                    </select>
                                    @error('periode_id')
                                    <div class="mb-2 text-sm text-red-700  rounded-lg dark:bg-red-200 dark:text-red-800"
                                        role="alert">
                                        <span class="font-medium"></span>{{ $message }}
                                    </div>
                                    @enderror
                                </div>

                                 <div class="mb-3">
                                    <label for="exampleText0" class="form-label inline-block mb-2 text-gray-700">Tanggal
                                        Audit</label>
                                    <input type="date" class="form-select form-control block w-full px-3 py-1.5 text-base font-normal text-gray-700 bg-white bg-clip-padding border border-solid border-gray-300 rounded transition ease-in-out m-0
                                    focus:text-gray-700 focus:bg-white focus:border-green-300 focus:outline-none"
                                        aria-label="Default select example" name="tgl_audit"
                                        wire:model.defer="tgl_audit">
                                    @error('tgl_audit')
                                    <div class="mb-2 text-sm text-red-700  rounded-lg dark:bg-red-200 dark:text-red-800"
                                        role="alert">
                                        <span class="font-medium"></span>{{ $message }}
                                    </div>
                                    @enderror
                                </div>

                                <hr>
                                <table class="mt-4 w-full table-auto">
                                    <thead>
                                        <tr>
                                            <th>No</th>
                                            <th>Indikator</th>
                                            <th width="15%">YA/Tidak</th>
                                            <th>Keterangan</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <thead>
                                            <tr>
                                                <th colspan="3" class="text-left">Pemakaian APD</th>

                                            </tr>
                                        </thead>
                                        <tr>
                                            <td>1</td>
                                            <td>Gaun diikat di bagian leher dan pinggang </td>
                                            <td> <input type="radio" wire:model.defer="indikator_1" value="Y"
                                                    name="indikator_1" class="form-check-input" checked> Ya
                                                <input type="radio" wire:model.defer="indikator_1" value="N"
                                                    name="indikator_1" class="form-check-input"> Tidak
                                                <input type="radio" wire:model.defer="indikator_1" value="NA"
                                                    name="indikator_1" class="form-check-input"> N/A
                                            </td>
                                            <td>
                                                <textarea
                                                    class="form-control block w-full px-3 py-1.5 text-base font-normal text-gray-700 bg-white bg-clip-padding border border-solid border-gray-300 rounded transition ease-in-out m-0 focus:text-gray-700 focus:bg-white focus:border-blue-600 focus:outline-none"
                                                    name="indikator_1_keterangan" cols="40" rows="2"
                                                    wire:model.defer="indikator_1_keterangan"></textarea>
                                            </td>
                                        </tr>

                                        <tr>
                                            <td>2</td>
                                            <td>Memilih masker yang sesuai</td>
                                            <td><input type="radio" wire:model.defer="indikator_2" value="Y"
                                                    name="indikator_2" class="form-check-input" checked> Ya
                                                <input type="radio" wire:model.defer="indikator_2" value="N"
                                                    name="indikator_2" class="form-check-input"> Tidak
                                                <input type="radio" wire:model.defer="indikator_2" value="NA"
                                                    name="indikator_2" class="form-check-input"> N/A
                                            </td>
                                            <td>
                                                <textarea
                                                    class="form-control block w-full px-3 py-1.5 text-base font-normal text-gray-700 bg-white bg-clip-padding border border-solid border-gray-300 rounded transition ease-in-out m-0 focus:text-gray-700 focus:bg-white focus:border-blue-600 focus:outline-none"
                                                    name="indikator_2_keterangan" cols="40" rows="2"
                                                    wire:model.defer="indikator_2_keterangan"></textarea>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>3</td>
                                            <td>Menggunakan masker dengan benar</td>
                                            <td><input type="radio" wire:model.defer="indikator_3" value="Y"
                                                    name="indikator_3" class="form-check-input" checked> Ya
                                                <input type="radio" wire:model.defer="indikator_3" value="N"
                                                    name="indikator_3" class="form-check-input"> Tidak
                                                <input type="radio" wire:model.defer="indikator_3" value="NA"
                                                    name="indikator_3" class="form-check-input"> N/A
                                            </td>
                                            <td>
                                                <textarea
                                                    class="form-control block w-full px-3 py-1.5 text-base font-normal text-gray-700 bg-white bg-clip-padding border border-solid border-gray-300 rounded transition ease-in-out m-0 focus:text-gray-700 focus:bg-white focus:border-blue-600 focus:outline-none"
                                                    name="indikator_3_keterangan" cols="40" rows="2"
                                                    wire:model.defer="indikator_3_keterangan"></textarea>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>4</td>
                                            <td>Menggunakan goggle/face shield jika berisiko terpapar darah/cairan tubuh
                                            </td>
                                            <td><input type="radio" wire:model.defer="indikator_4" value="Y"
                                                    name="indikator_4" class="form-check-input" checked> Ya
                                                <input type="radio" wire:model.defer="indikator_4" value="N"
                                                    name="indikator_4" class="form-check-input"> Tidak
                                                <input type="radio" wire:model.defer="indikator_4" value="NA"
                                                    name="indikator_4" class="form-check-input"> N/A
                                            </td>
                                            <td>
                                                <textarea
                                                    class="form-control block w-full px-3 py-1.5 text-base font-normal text-gray-700 bg-white bg-clip-padding border border-solid border-gray-300 rounded transition ease-in-out m-0 focus:text-gray-700 focus:bg-white focus:border-blue-600 focus:outline-none"
                                                    name="indikator_4_keterangan" cols="40" rows="2"
                                                    wire:model.defer="indikator_4_keterangan"></textarea>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>5</td>
                                            <td>Menggunakan cap sesuai indikasi
                                            </td>
                                            <td><input type="radio" wire:model.defer="indikator_5" value="Y"
                                                    name="indikator_5" class="form-check-input" checked> Ya
                                                <input type="radio" wire:model.defer="indikator_5" value="N"
                                                    name="indikator_5" class="form-check-input"> Tidak
                                                <input type="radio" wire:model.defer="indikator_5" value="NA"
                                                    name="indikator_5" class="form-check-input"> N/A
                                            </td>
                                            <td>
                                                <textarea
                                                    class="form-control block w-full px-3 py-1.5 text-base font-normal text-gray-700 bg-white bg-clip-padding border border-solid border-gray-300 rounded transition ease-in-out m-0 focus:text-gray-700 focus:bg-white focus:border-blue-600 focus:outline-none"
                                                    name="indikator_5_keterangan" cols="40" rows="2"
                                                    wire:model.defer="indikator_5_keterangan"></textarea>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>6</td>
                                            <td>Menggunakan sarung tangan
                                            </td>
                                            <td><input type="radio" wire:model.defer="indikator_6" value="Y"
                                                    name="indikator_6" class="form-check-input" checked> Ya
                                                <input type="radio" wire:model.defer="indikator_6" value="N"
                                                    name="indikator_6" class="form-check-input"> Tidak
                                                <input type="radio" wire:model.defer="indikator_6" value="NA"
                                                    name="indikator_6" class="form-check-input"> N/A
                                            </td>
                                            <td>
                                                <textarea
                                                    class="form-control block w-full px-3 py-1.5 text-base font-normal text-gray-700 bg-white bg-clip-padding border border-solid border-gray-300 rounded transition ease-in-out m-0 focus:text-gray-700 focus:bg-white focus:border-blue-600 focus:outline-none"
                                                    name="indikator_6_keterangan" cols="40" rows="2"
                                                    wire:model.defer="indikator_6_keterangan"></textarea>
                                            </td>
                                        </tr>
                                        <thead>
                                            <tr>
                                                <th colspan="3" class="text-left">Pelepasan APD </th>

                                            </tr>
                                        </thead>
                                        <tr>
                                            <td>7</td>
                                            <td>Pelepasan sarung tangan sesuai teknik pelepasan sarung tangan yang benar
                                            </td>
                                            <td><input type="radio" wire:model.defer="indikator_7" value="Y"
                                                    name="indikator_7" class="form-check-input" checked> Ya
                                                <input type="radio" wire:model.defer="indikator_7" value="N"
                                                    name="indikator_7" class="form-check-input"> Tidak
                                                <input type="radio" wire:model.defer="indikator_7" value="NA"
                                                    name="indikator_7" class="form-check-input"> N/A
                                            </td>
                                            <td>
                                                <textarea
                                                    class="form-control block w-full px-3 py-1.5 text-base font-normal text-gray-700 bg-white bg-clip-padding border border-solid border-gray-300 rounded transition ease-in-out m-0 focus:text-gray-700 focus:bg-white focus:border-blue-600 focus:outline-none"
                                                    name="indikator_7_keterangan" cols="40" rows="2"
                                                    wire:model.defer="indikator_7_keterangan"></textarea>
                                            </td>
                                        </tr>

                                        <tr>
                                            <td>8</td>
                                            <td>melepaskan goggle/face shield tanpa menyentuh area muka </td>
                                            <td><input type="radio" wire:model.defer="indikator_8" value="Y"
                                                    name="indikator_8" class="form-check-input" checked> Ya
                                                <input type="radio" wire:model.defer="indikator_8" value="N"
                                                    name="indikator_8" class="form-check-input"> Tidak\
                                                <input type="radio" wire:model.defer="indikator_8" value="NA"
                                                    name="indikator_8" class="form-check-input"> N/A
                                            </td>
                                            <td>
                                                <textarea
                                                    class="form-control block w-full px-3 py-1.5 text-base font-normal text-gray-700 bg-white bg-clip-padding border border-solid border-gray-300 rounded transition ease-in-out m-0 focus:text-gray-700 focus:bg-white focus:border-blue-600 focus:outline-none"
                                                    name="indikator_8_keterangan" cols="40" rows="2"
                                                    wire:model.defer="indikator_8_keterangan"></textarea>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>9</td>
                                            <td>Melepaskan gaun dengan menggulung bagian dalam ke arah luar </td>
                                            <td><input type="radio" wire:model.defer="indikator_9" value="Y"
                                                    name="indikator_9" class="form-check-input" checked> Ya
                                                <input type="radio" wire:model.defer="indikator_9" value="N"
                                                    name="indikator_9" class="form-check-input"> Tidak
                                                <input type="radio" wire:model.defer="indikator_9" value="NA"
                                                    name="indikator_9" class="form-check-input"> N/A
                                            </td>
                                            <td>
                                                <textarea
                                                    class="form-control block w-full px-3 py-1.5 text-base font-normal text-gray-700 bg-white bg-clip-padding border border-solid border-gray-300 rounded transition ease-in-out m-0 focus:text-gray-700 focus:bg-white focus:border-blue-600 focus:outline-none"
                                                    name="indikator_9_keterangan" cols="40" rows="2"
                                                    wire:model.defer="indikator_9_keterangan"></textarea>
                                            </td>
                                        </tr>

                                        <tr>
                                            <td>10</td>
                                            <td>Melepaskan cap dan dibuang ke tempat sampah infeksius </td>
                                            <td><input type="radio" wire:model.defer="indikator_10" value="Y"
                                                    name="indikator_10" class="form-check-input" checked> Ya
                                                <input type="radio" wire:model.defer="indikator_10" value="N"
                                                    name="indikator_10" class="form-check-input"> Tidak
                                                <input type="radio" wire:model.defer="indikator_10" value="NA"
                                                    name="indikator_10" class="form-check-input"> N/A
                                            </td>
                                            <td>
                                                <textarea
                                                    class="form-control block w-full px-3 py-1.5 text-base font-normal text-gray-700 bg-white bg-clip-padding border border-solid border-gray-300 rounded transition ease-in-out m-0 focus:text-gray-700 focus:bg-white focus:border-blue-600 focus:outline-none"
                                                    name="indikator_10_keterangan" cols="40" rows="2"
                                                    wire:model.defer="indikator_10_keterangan"></textarea>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>11</td>
                                            <td>Melakukan kebersihan tangan </td>
                                            <td><input type="radio" wire:model.defer="indikator_11" value="Y"
                                                    name="indikator_11" class="form-check-input" checked> Ya
                                                <input type="radio" wire:model.defer="indikator_11" value="N"
                                                    name="indikator_11" class="form-check-input"> Tidak
                                                <input type="radio" wire:model.defer="indikator_11" value="NA"
                                                    name="indikator_11" class="form-check-input"> N/A
                                            </td>
                                            <td>
                                                <textarea
                                                    class="form-control block w-full px-3 py-1.5 text-base font-normal text-gray-700 bg-white bg-clip-padding border border-solid border-gray-300 rounded transition ease-in-out m-0 focus:text-gray-700 focus:bg-white focus:border-blue-600 focus:outline-none"
                                                    name="indikator_11_keterangan" cols="40" rows="2"
                                                    wire:model.defer="indikator_11_keterangan"></textarea>
                                            </td>
                                        </tr>

                                    </tbody>
                                </table>




                                    <div class="px-4 py-3 bg-gray-50 text-right sm:px-6">
                                         <button type="submit"
                                                    class="inline-flex justify-center py-2 px-4 border border-transparent shadow-sm text-sm font-medium rounded-md text-white bg-green-400 hover:bg-green-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-green-500">
                                                    Simpan
                                                </button>
                                        <a href="{{ route('handhygiene.list') }}"
                                            class="inline-flex justify-center py-2 px-4 border border-transparent shadow-sm text-sm font-medium rounded-md text-white bg-red-400 hover:bg-red-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-red-500">
                                            Kembali
                                        </a>
                                       
                                    </div>
                                </div>
                            </div>
                        </div>

            </form>

        </div>
    </main>
@endsection
