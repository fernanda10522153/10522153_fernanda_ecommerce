@extends('layouts.app') <!-- Sesuaikan dengan layout utama Anda -->

@section('content')
<div class="mx-auto max-w-screen-2xl p-4 md:p-6 2xl:p-10">
    <div class="mb-6 flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
        <h2 class="text-title-md2 font-bold text-black dark:text-white">Data Kategori</h2>
    </div>

    <div class="rounded-sm border border-stroke bg-white px-5 pt-6 pb-2.5 shadow-default dark:border-strokedark dark:bg-boxdark sm:px-7.5 xl:pb-1">
        <div class="max-w-full overflow-x-auto">
            <table class="w-full table-auto">
                <thead>
                    <tr class="bg-gray-2 text-left dark:bg-meta-4">
                        <th class="py-4 px-4 font-medium text-black dark:text-white">No</th>
                        <th class="py-4 px-4 font-medium text-black dark:text-white">Nama Kategori</th>
                        <th class="py-4 px-4 font-medium text-black dark:text-white">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td class="border-b border-[#eee] py-5 px-4 dark:border-strokedark">1</td>
                        <td class="border-b border-[#eee] py-5 px-4 dark:border-strokedark">Elektronik</td>
                        <td class="border-b border-[#eee] py-5 px-4 dark:border-strokedark">Edit | Hapus</td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection