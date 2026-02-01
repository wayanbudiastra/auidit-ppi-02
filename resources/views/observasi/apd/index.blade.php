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
                              <div class="px-4 py-3 bg-gray-50 text-right sm:px-6">
                                        <a href="{{ route('apd.tambah') }}"
                                            class="inline-flex justify-center py-2 px-4 border border-transparent shadow-sm text-sm font-medium rounded-md text-white bg-green-400 hover:bg-green-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-green-00">
                                            Tambah
                                        </a>
                                       
                                    </div>
                            <table class="w-full whitespace-no-wrap" wire:loading.remove>
                                <thead>
                                    <tr
                                        class="text-xs font-semibold tracking-wide text-left text-gray-500 uppercase border-b dark:border-gray-700 bg-gray-50 dark:text-gray-400 dark:bg-gray-800">
                                        <th class="px-4 py-3">#Id</th>
                                        <th class="px-4 py-3">Periode Audit</th>
                                        <th class="px-4 py-3">Tanggal Audit</th>
                                        <th class="px-4 py-3 text-center">Rekap Fasilitas (YA) </th>
                                        <th class="px-4 py-3">Persentase</th>
                                        <th class="px-4 py-3">Petugas</th>
                                        <th class="px-4 py-3">Aksi</th>
                                    </tr>

                                </thead>
                                <tbody>
                                    @forelse ($data as $dd)
                                    <tr class="text-gray-700 dark:text-gray-400">
                                        <th class="px-4 py-3">{{ $no++ }}</th>
                                        <td class="px-4 py-3">
                                            {{ $dd->periode->nama_periode }}</td>
                                        <td class="px-4 py-3">
                                            {{ tgl_indo($dd->tgl_audit) }}</td>
                                        <td class="px-4 py-3 text-center">
                                            {{ rekap_apd($dd->id)}}
                                        </td>

                                        <td class="px-4 py-3 text-center">
                                            {{ ceil((rekap_apd($dd->id) / 11) * 100) }}
                                            %
                                        </td>
                                        <td class="px-4 py-3 text-center">
                                            {{ $dd->users_id }}
                                        </td>
                                        <td class="px-4 py-3">

                                            <button wire:click="edit({{ $dd->id }})"
                                                class="px-4 py-2 font-medium leading-5 text-white transition-colors duration-150 bg-green-600 border border-transparent rounded-lg active:bg-green-600 hover:bg-green-700 focus:outline-none focus:shadow-outline-red"><i
                                                    class="fas fa-fw fa-pencil" title="Edit"></i></button>
                                            <button target="_BLANK" wire:click="cetak({{ $dd->id }})"
                                                class="px-4 py-2 font-medium leading-5 text-white transition-colors duration-150 bg-blue-600 border border-transparent rounded-lg active:bg-blue-600 hover:bg-blue-700 focus:outline-none focus:shadow-outline-red"><i
                                                    class="fas fa-fw fa-print" title="Cetak"></i>Edit</button>
                                            <button wire:click="hapus({{ $dd->id }})"
                                                onclick="return confirm('Apakah yakin akan menghapus data  ini?') || event.stopImmediatePropagation();"
                                                class="px-4 py-2 font-medium leading-5 text-white transition-colors duration-150 bg-red-600 border border-transparent rounded-lg active:bg-red-600 hover:bg-red-700 focus:outline-none focus:shadow-outline-red"><i
                                                    class="fas fa-fw fa-trash" title="Hapus"></i>Hapus</button>
                                        </td>
                                    </tr>

                                    @empty
                                    <tr>
                                        <th>No Results</th>
                                    </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                        <div class="px-4 py-3 mb-5 mt-5 bg-white rounded-lg shadow-md dark:bg-gray-800">

                            {{ $data->links() }}

                        </div>
                    </div>

                                    <div class="px-4 py-3 bg-gray-50 text-right sm:px-6">
                                        <a href="{{ route('apd.list') }}"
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
