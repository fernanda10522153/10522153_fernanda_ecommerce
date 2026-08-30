@extends('layouts.app')

@section('content')
<div class="mx-auto max-w-screen-2xl p-4 md:p-6 2xl:p-10">
    <div class="mb-6 flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
        <h2 class="text-title-md2 font-bold text-black dark:text-white">Data Produk</h2>
    </div>

    <div class="rounded-sm border border-stroke bg-white px-5 pt-6 pb-2.5 shadow-default dark:border-strokedark dark:bg-boxdark sm:px-7.5 xl:pb-1">
        <div class="max-w-full overflow-x-auto">
            <table class="w-full table-auto">
                <thead>
                    <tr class="bg-gray-2 text-left dark:bg-meta-4">
                        <th class="py-4 px-4 font-medium text-black dark:text-white">Nama Produk</th>
                        <th class="py-4 px-4 font-medium text-black dark:text-white">Kategori</th>
                        <th class="py-4 px-4 font-medium text-black dark:text-white">Harga</th>
                        <th class="py-4 px-4 font-medium text-black dark:text-white">Stok</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td class="border-b border-[#eee] py-5 px-4 dark:border-strokedark">Laptop ASUS</td>
                        <td class="border-b border-[#eee] py-5 px-4 dark:border-strokedark">Elektronik</td>
                        <td class="border-b border-[#eee] py-5 px-4 dark:border-strokedark">Rp 10.000.000</td>
                        <td class="border-b border-[#eee] py-5 px-4 dark:border-strokedark">15</td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection