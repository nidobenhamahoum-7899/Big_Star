@extends('layouts.admin')

@section('title', 'إدارة المنتجات')
@section('header', 'المنتجات')

@section('content')
<!-- ================= MAIN CARD ================= -->
<div class="bg-[#181818] border border-gray-800 rounded-2xl p-6 shadow-lg relative overflow-hidden">
    <div class="absolute top-0 left-0 right-0 h-[2px] bg-gradient-to-r from-transparent via-gray-400 to-transparent opacity-30"></div>
    
    <!-- Header & Add Button -->
    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 mb-6 border-b border-gray-800/50 pb-4 text-right">
        <h5 class="text-xl font-bold text-white">قائمة المنتجات</h5>
        <a href="{{ route('admin.products.create') }}" class="inline-flex items-center px-5 py-2.5 bg-gradient-to-r from-gray-200 to-gray-400 text-black font-bold rounded-xl hover:from-gray-100 hover:to-gray-300 transition shadow-lg transform hover:scale-[1.02] duration-200 text-sm">
            <i class="fas fa-plus mr-2"></i> إضافة منتج جديد
        </a>
    </div>

    <!-- DataTables Wrapper -->
    <div class="overflow-x-auto">
        <table class="w-full text-right border-collapse" id="productsTable">
            <thead>
                <tr class="bg-[#0c0c0c] border-b border-gray-800 text-xs text-gray-400 uppercase tracking-wider">
                    <th class="py-4 px-4 font-bold text-white text-center">#</th>
                    <th class="py-4 px-4 font-bold text-white text-center">الصورة</th>
                    <th class="py-4 px-4 font-bold text-white text-right">الاسم</th>
                    <th class="py-4 px-4 font-bold text-white text-right">الفئة</th>
                    <th class="py-4 px-4 font-bold text-white text-center">السعر (د.ج)</th>
                    <th class="py-4 px-4 font-bold text-white text-center">المخزون</th>
                    <th class="py-4 px-4 font-bold text-white text-center">إجراءات</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-800/50">
                @foreach($products as $product)
                <tr class="hover:bg-[#1f1f1f] transition duration-200">
                    <td class="py-4 px-4 text-gray-400 text-sm text-center">{{ $product->id }}</td>
                    <td class="py-4 px-4 text-center">
                        @if($product->images->first())
                            <img src="{{ asset('storage/' . $product->images->first()->image_path) }}" 
                                 class="w-12 h-12 rounded-lg object-cover border border-gray-700 mx-auto"
                                 alt="{{ $product->nom_produit }}">
                        @else
                            <div class="w-12 h-12 bg-[#0c0c0c] rounded-lg flex items-center justify-center border border-gray-700 mx-auto">
                                <i class="fas fa-image text-gray-600"></i>
                            </div>
                        @endif
                    </td>
                    <td class="py-4 px-4 text-white font-medium text-sm text-right">{{ $product->nom_produit }}</td>
                    <td class="py-4 px-4 text-gray-300 text-sm text-right">{{ $product->categorie->nom ?? 'N/A' }}</td>
                    <td class="py-4 px-4 text-gray-300 text-sm text-center font-medium">{{ number_format($product->prix, 2) }}</td>
                    
                    <!-- Stock Badge -->
                    <td class="py-4 px-4 text-center">
                        @if($product->nb_rest < 5)
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-red-900/30 text-red-400 border border-red-800/50">
                                <span class="w-1.5 h-1.5 bg-red-400 rounded-full mr-2"></span> {{ $product->nb_rest }}
                            </span>
                        @elseif($product->nb_rest < 10)
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-yellow-900/30 text-yellow-400 border border-yellow-800/50">
                                <span class="w-1.5 h-1.5 bg-yellow-400 rounded-full mr-2"></span> {{ $product->nb_rest }}
                            </span>
                        @else
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-900/30 text-green-400 border border-green-800/50">
                                <span class="w-1.5 h-1.5 bg-green-400 rounded-full mr-2"></span> {{ $product->nb_rest }}
                            </span>
                        @endif
                    </td>
                    
                    <!-- Actions -->
                    <td class="py-4 px-4 text-center">
                        <div class="flex items-center justify-center gap-2">
                            <a href="{{ route('admin.products.edit', $product->id) }}" class="inline-flex items-center px-3 py-1.5 border border-gray-700 text-xs font-bold rounded-lg text-gray-300 bg-transparent hover:bg-gray-900 hover:text-white hover:border-gray-500 transition-all duration-300">
                                <i class="fas fa-edit mr-1"></i> تعديل
                            </a>
                            
                            <form action="{{ route('admin.products.destroy', $product->id) }}" method="POST" class="inline-block">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="inline-flex items-center px-3 py-1.5 border border-red-900/50 text-xs font-bold rounded-lg text-red-400 bg-transparent hover:bg-red-900/20 hover:text-red-300 hover:border-red-800 transition-all duration-300" onclick="return confirm('هل أنت متأكد من حذف هذا المنتج؟')">
                                    <i class="fas fa-trash mr-1"></i> حذف
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    
    <!-- Pagination -->
    <div class="mt-6 flex justify-center border-t border-gray-800 pt-6">
        {{ $products->links('pagination::tailwind') }}
    </div>
</div>

@endsection

@push('scripts')
<!-- jQuery and DataTables JS -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.datatables.net/1.13.4/js/jquery.dataTables.min.js"></script>

<script>
    $(document).ready(function() {
        $('#productsTable').DataTable({
            pageLength: 10,
            ordering: true,
            language: {
                "sSearch": "بحث:",
                "sLengthMenu": "عرض _MENU_ مدخلات",
                "sInfo": "عرض _START_ إلى _END_ من أصل _TOTAL_ مدخلات",
                "sInfoEmpty": "عرض 0 إلى 0 من أصل 0 مدخلات",
                "sEmptyTable": "لا توجد بيانات متاحة في الجدول",
                "oPaginate": {
                    "sFirst": "الأول",
                    "sLast": "الأخير",
                    "sNext": "التالي",
                    "sPrevious": "السابق"
                }
            },
            // Force DataTables to be fully responsive and dark-mode compliant
            dom: '<"flex flex-col md:flex-row justify-between items-center gap-4 mb-4 text-right"lf>t<"flex flex-col md:flex-row justify-between items-center gap-4 mt-4"ip>',
            initComplete: function() {
                // Custom Dark Mode overrides for DataTables generated elements
                $('.dataTables_filter input').addClass('bg-[#0c0c0c] border border-gray-700 rounded-lg py-2 px-3 text-gray-300 placeholder-gray-600 focus:outline-none focus:border-gray-500 focus:ring-1 focus:ring-gray-500 transition');
                $('.dataTables_length select').addClass('bg-[#0c0c0c] border border-gray-700 rounded-lg py-2 px-3 text-gray-300 focus:outline-none focus:border-gray-500 focus:ring-1 focus:ring-gray-500 transition');
                $('.dataTables_info').addClass('text-gray-400 text-sm');
                $('.dataTables_paginate .paginate_button').addClass('inline-flex items-center justify-center px-3 py-1 mx-1 rounded-lg text-sm font-medium transition');
                $('.dataTables_paginate .paginate_button.current').addClass('bg-gradient-to-r from-gray-200 to-gray-400 text-black font-bold');
                $('.dataTables_paginate .paginate_button:not(.current)').addClass('text-gray-400 hover:text-white hover:bg-[#1f1f1f] border border-gray-700');
            }
        });
    });
</script>
@endpush

@push('styles')
<style>
    /* DataTables Native Elements Dark Override */
    .dataTables_wrapper .dataTables_length,
    .dataTables_wrapper .dataTables_filter,
    .dataTables_wrapper .dataTables_info,
    .dataTables_wrapper .dataTables_processing,
    .dataTables_wrapper .dataTables_paginate {
        color: #9ca3af !important; /* Tailwind gray-400 */
    }
    
    /* Input fields styling */
    .dataTables_wrapper .dataTables_length select,
    .dataTables_wrapper .dataTables_filter input {
        background-color: #0c0c0c !important;
        color: #e5e7eb !important;
        border: 1px solid #374151 !important;
        border-radius: 0.5rem !important;
        padding: 0.5rem 1rem !important;
        outline: none !important;
    }
    
    .dataTables_wrapper .dataTables_length select:focus,
    .dataTables_wrapper .dataTables_filter input:focus {
        border-color: #6b7280 !important;
        box-shadow: 0 0 0 1px #6b7280 !important;
    }

    /* Table header and row dark overrides */
    table.dataTable thead th {
        background-color: #0c0c0c !important;
        color: #f9fafb !important;
        border-bottom: 1px solid #374151 !important;
        font-weight: 700 !important;
    }
    table.dataTable tbody td {
        border-bottom: 1px solid #1f2937 !important;
        color: #d1d5db !important;
        padding: 1rem !important;
    }
    table.dataTable tbody tr:hover {
        background-color: #1f2937 !important;
    }
</style>
@endpush