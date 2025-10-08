<x-filament-panels::page>
    <div class="space-y-8" x-data="{ showFilters: true }" style="margin-top: 20px; padding: 20px;">
        <div >
            <div class=" items-center space-y-0">
                <h1 class="text-center text-xl font-bold text-gray-900 dark:text-gray-200">GRYK'S FOOD CORPORATION - PAYROLL FORM</h1>
                @if(isset($this->data['from_date']) && isset($this->data['to_date']))
                    <div class="text-center text-sm font-bold text-gray dark:text-gray-200 mt-1">
                        <span> Payroll for the period: </span>
                        <span class="font-medium">{{ \Carbon\Carbon::parse($this->data['from_date'])->format('F d, Y') }}</span>
                        <span> - </span>
                        <span class="font-medium">{{ \Carbon\Carbon::parse($this->data['to_date'])->format('F d, Y') }}</span>
                    </div>
                @endif
            </div>
        </div>

         {{-- Toggle Button --}}
        <div class="flex justify-end">
            <button
                @click="showFilters = !showFilters"
                class="inline-flex items-center px-4 py-2 bg-gray-300 dark:bg-gray-800 hover:bg-gray-200 dark:hover:bg-gray-600 text-gray dark:text-gray-200 text-sm font-medium rounded-lg transition-colors duration-200 border border-gray dark:border-gray-600">
                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path x-show="showFilters" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z"/>
                    <path x-show="!showFilters" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                </svg>
                <span x-text="showFilters ? '' : ''"></span>
            </button>
        </div>

        {{-- Form --}}
        <div x-show="!showFilters" style="margin-top: 20px;"
             x-transition:enter="transition ease-out duration-300"
             x-transition:enter-start="opacity-0 transform -translate-y-2"
             x-transition:enter-end="opacity transform translate-y-0"
             x-transition:leave="transition ease-in duration-200"
             x-transition:leave-start="opacity transform translate-y-0"
             x-transition:leave-end="opacity-0 transform -translate-y-2"
             class="bg-gray dark:bg-gray-800 p-6 rounded-xl shadow-sm border border-gray dark:border-gray-700">
            {{ $this->form }}
        </div>
<tr>
    <td><br></td>
</tr>
        {{-- Payroll Summary --}}
        @if(count($payrollData) > 0)
 <div class="dark:bg-white bg-gray p-6 rounded-xl shadow-sm border border-gray dark:border-white">
        <h3 class="text-lg font-semibold text-gray dark:text-white mb-5">Summary Totals</h3>
<div class="grid grid-cols-1 md:grid-cols-3 gap-4">
        {{-- Gross Pay --}}
    <div class="  p-4 sm:p-5 rounded-xl border border-gray dark:border-gray-800 transition hover:shadow-md">
        <p class="text-xs font-medium text-gray-600 dark:text-gray-200 uppercase tracking-wide">Total Gross Pay</p>
        <p class="text-lg font-bold text-gray dark:text-gray-200 mt-1">₱{{ number_format($totalGrossPay, 2) }}</p>
    </div>


    {{-- Total Deductions --}}
    <div class="  p-4 sm:p-5 rounded-xl border border-gray dark:border-gray-800 transition hover:shadow-md">
        <p class="text-xs font-medium text-gray-600 dark:text-gray-200 uppercase tracking-wide">Total Deductions</p>
        <p class="text-lg font-bold text-gray dark:text-gray-200 mt-1">₱{{ number_format($totalDeductions, 2) }}</p>
    </div>

    {{-- Net Pay --}}
    <div class="  p-4 sm:p-5 rounded-xl border border-gray dark:border-gray-800 transition hover:shadow-md">
        <p class="text-xs font-medium  text-gray-600 dark: dark:text-gray-200 uppercase tracking-wide">Total Net Pay</p>
        <p class="text-lg font-bold  text-gray dark: dark:text-gray-200 mt-1">₱{{ number_format($totalNetPay, 2) }}</p>
    </div>

    {{-- SSS --}}
    <div class="  p-4 sm:p-5 rounded-xl border border-gray dark:border-gray-800 transition hover:shadow-md">
        <p class="text-xs font-medium text-gray-600 dark:text-gray-200 uppercase tracking-wide">Total SSS</p>
        <p class="text-lg font-bold text-gray dark:text-gray-200 mt-1">₱{{ number_format($totalSSS, 2) }}</p>
    </div>

    {{-- PhilHealth --}}
    <div class="  p-4 sm:p-5 rounded-xl border border-gray dark:border-gray-800 transition hover:shadow-md">
        <p class="text-xs font-medium text-gray-600 dark:text-gray-200 uppercase tracking-wide">Total PhilHealth</p>
        <p class="text-lg font-bold text-gray dark:text-gray-200 mt-1">₱{{ number_format($totalPhilhealth, 2) }}</p>
    </div>

    {{-- HDMF --}}
    <div class="  p-4 sm:p-5 rounded-xl border border-gray dark:border-gray-800 transition hover:shadow-md">
        <p class="text-xs font-medium text-gray-600 dark:text-gray-200 uppercase tracking-wide">Total HDMF</p>
        <p class="text-lg font-bold text-gray dark:text-gray-200 mt-1">₱{{ number_format($totalHdmf, 2) }}</p>
    </div>
</div>

            </div>
<tr>
    <td><br></td>
</tr>
            {{-- Payroll Table --}}
            <div class="overflow-x-auto rounded-xl border border-gray dark:border-gray-700 bg-white dark:bg-gray-800 shadow-sm">
                <table class="min-w-full text-sm text-left text-gray dark:text-gray-200">
                    <thead class="bg-gray dark:bg-gray-800 text-gray dark:text-gray-200">
                        <tr>
                            @foreach(['Employee Name', 'Total Hours', 'Base Pay', 'Overtime Pay', 'Holiday Pay', 'Gross Pay', 'SSS', 'Philhealth', 'HDMF', 'Other Deductions', 'Total Deductions', 'Net Pay'] as $heading)
                                <th class="px-4 py-3 font-semibold uppercase tracking-wide border-b border-gray dark:border-gray-600 whitespace-nowrap">
                                    {{ $heading }}
                                </th>
                            @endforeach
                        </tr>
                    </thead>
                    <tbody class="divide-y ">
                        @foreach($payrollData as $data)
                            <tr class="hover:bg-gray dark:hover:bg-white  ">
                                <td class="px-4 py-3 font-medium text-gray-900 dark:text-gray-200">{{ $data['employee_name'] }}</td>
                                <td class="px-4 py-3 text-right dark:text-gray-200">{{ number_format($data['total_hours'], 2) }}</td>
                                <td class="px-4 py-3 text-right dark:text-gray-200">₱{{ number_format($data['base_pay'], 2) }}</td>
                                <td class="px-4 py-3 text-right dark:text-gray-200">₱{{ number_format($data['overtime_pay'], 2) }}</td>
                                <td class="px-4 py-3 text-right dark:text-gray-200">₱{{ number_format($data['holiday_pay'], 2) }}</td>
                                <td class="px-4 py-3 text-right font-semibold dark:text-gray-200">₱{{ number_format($data['gross_pay'], 2) }}</td>
                                <td class="px-4 py-3 text-right dark:text-gray-200">₱{{ number_format($data['sss'], 2) }}</td>
                                <td class="px-4 py-3 text-right dark:text-gray-200">₱{{ number_format($data['philhealth'], 2) }}</td>
                                <td class="px-4 py-3 text-right dark:text-gray-200">₱{{ number_format($data['hdmf'], 2) }}</td>
                                <td class="px-4 py-3 text-right dark:text-gray-200">₱{{ number_format($data['other_deductions'], 2) }}</td>
                                <td class="px-4 py-3 text-right dark:text-gray-200 font-medium">₱{{ number_format($data['total_deductions'], 2) }}</td>
                                <td class="px-4 py-3 text-right font-bold dark:text-gray-200">₱{{ number_format($data['net_pay'], 2) }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <p class="mt-4 text-xs text-gray-600 dark:text-gray-200">
                Showing {{ count($payrollData) }} payroll record{{ count($payrollData) > 1 ? 's' : '' }}
            </p>
        @else
            {{-- No Records --}}
            <div class="bg-yellow-50 dark:bg-yellow-900/30 border border-yellow-200 dark:border-yellow-700 rounded-xl p-6 text-yellow-800 dark:text-yellow">
                <div class="flex items-center space-x-3">
                    <x-heroicon-o-exclamation-circle class="w-6 h-6 text-yellow-500 dark:text-yellow-400"/>
                    <p>No payroll records found for the selected date range.</p>
                </div>
            </div>
        @endif
    </div>
</x-filament-panels::page>
