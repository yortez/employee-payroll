<x-filament-panels::page>
    <div class="space-y-8" x-data="{ showFilters: true }" style="margin-top: 20px; padding: 20px;">
        {{-- Toggle Button --}}
        <div class="grid gap-6 md:grid-col-1">
            <div class=" items-center space-x-4">
                <h1 class="text-center text-xl font-bold text-gray-900 dark:text-gray-100">GRYK'S FOOD CORPORATION - PAYROLL FORM</h1>
                @if(isset($this->data['from_date']) && isset($this->data['to_date']))
                    <div class="text-center text-sm font-bold text-blue-700 dark:text-blue-300 mt-1">
                        <span> Payroll for the period: </span>
                        <span class="font-medium">{{ \Carbon\Carbon::parse($this->data['from_date'])->format('F d, Y') }}</span>
                        <span> - </span>
                        <span class="font-medium">{{ \Carbon\Carbon::parse($this->data['to_date'])->format('F d, Y') }}</span>
                    </div>
                @endif
            </div>
        </div>
        <tr>
    <td><br></td>
</tr>
        <div class="flex justify-end">

            <button
                @click="showFilters = !showFilters"
                class="inline-flex items-center px-4 py-2 bg-gray-100 dark:bg-gray-700 hover:bg-gray-200 dark:hover:bg-gray-600 text-gray-700 dark:text-gray-300 text-sm font-medium rounded-lg transition-colors duration-200 border border-gray-300 dark:border-gray-600">
                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path x-show="!showFilters" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z"/>
                    <path x-show="showFilters" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                </svg>
                <span x-text="showFilters ? '' : ''"></span>
            </button>
        </div>

        {{-- Form --}}
        <div x-show="showFilters" style="margin-top: 20px;"
             x-transition:enter="transition ease-out duration-300"
             x-transition:enter-start="opacity-0 transform -translate-y-2"
             x-transition:enter-end="opacity-100 transform translate-y-0"
             x-transition:leave="transition ease-in duration-200"
             x-transition:leave-start="opacity-100 transform translate-y-0"
             x-transition:leave-end="opacity-0 transform -translate-y-2"
             class="bg-white dark:bg-gray-800 p-6 rounded-xl shadow-sm border border-gray-200 dark:border-gray-700">
            {{ $this->form }}
        </div>
<tr>
    <td><br></td>
</tr>
        {{-- Payroll Summary --}}
        @if(count($payrollData) > 0)
            <div class="bg-white dark:bg-gray-800 p-6 rounded-xl shadow-sm border border-gray-200 dark:border-gray-700">
                <h3 class="text-lg font-semibold text-gray-900 dark:text-gray-100 mb-5">Summary Totals</h3>

                <div class="grid gap-6 md:grid-cols-3">
                    {{-- Gross Pay --}}
                    <div class="bg-blue-50 dark:bg-blue-900/20 p-5 rounded-xl border border-blue-200 dark:border-blue-800 transition hover:shadow-md">
                            <div style="padding: 10px">
                                <p class="text-xs font-medium text-blue-600 dark:text-blue-400 uppercase tracking-wide">Total Gross Pay</p>
                                <p class="text-2xl font-bold text-blue-700 dark:text-blue-300 mt-1">₱{{ number_format($totalGrossPay, 2) }}</p>
                            </div>

                    </div>

                    {{-- Total Deductions --}}
                    <div class="bg-red-50 dark:bg-red-900/20 p-5 rounded-xl border border-red-200 dark:border-red-800 transition hover:shadow-md">
                        <div class="flex items-center justify-between">
                            <div style="padding: 10px">
                                <p class="text-xs font-medium text-red-600 dark:text-red-400 uppercase tracking-wide">Total Deductions</p>
                                <p class="text-2xl font-bold text-red-700 dark:text-red-300 mt-1">₱{{ number_format($totalDeductions, 2) }}</p>
                            </div>

                        </div>
                    </div>

                    {{-- Net Pay --}}
                    <div class="bg-green-50 dark:bg-green-900/20 p-5 rounded-xl border border-green-200 dark:border-green-800 transition hover:shadow-md">
                        <div class="flex items-center justify-between">
                            <div style="padding: 10px">
                                <p class="text-xs font-medium text-green-600 dark:text-green-400 uppercase tracking-wide">Total Net Pay</p>
                                <p class="text-2xl font-bold text-green-700 dark:text-green-300 mt-1">₱{{ number_format($totalNetPay, 2) }}</p>
                            </div>

                        </div>
                    </div>
                </div>
            </div>
<tr>
    <td><br></td>
</tr>
            {{-- Payroll Table --}}
            <div class="overflow-x-auto rounded-xl border border-gray-200 dark:border-gray-700 bg-white dark:bg-gray-800 shadow-sm">
                <table class="min-w-full text-sm text-left text-gray-700 dark:text-gray-200">
                    <thead class="bg-gray-100 dark:bg-gray-700 text-gray-700 dark:text-gray-300">
                        <tr>
                            @foreach(['Employee Name', 'Total Hours', 'Base Pay', 'Overtime Hours', 'Overtime Pay', 'Holiday Pay', 'Gross Pay', 'SSS', 'Philhealth', 'HDMF', 'Other Deductions', 'Total Deductions', 'Net Pay'] as $heading)
                                <th class="px-4 py-3 font-semibold uppercase tracking-wide border-b border-gray-200 dark:border-gray-600 whitespace-nowrap">
                                    {{ $heading }}
                                </th>
                            @endforeach
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200 dark:divide-gray-700">
                        @foreach($payrollData as $data)
                            <tr class="hover:bg-gray-50 dark:hover:bg-gray-700/50 transition">
                                <td class="px-4 py-3 font-medium text-gray-900 dark:text-gray-100">{{ $data['employee_name'] }}</td>
                                <td class="px-4 py-3 text-right">{{ number_format($data['total_hours'], 2) }}</td>
                                <td class="px-4 py-3 text-right">₱{{ number_format($data['base_pay'], 2) }}</td>
                                <td class="px-4 py-3 text-right">{{ number_format($data['overtime_hours'], 2) }}</td>
                                <td class="px-4 py-3 text-right">₱{{ number_format($data['overtime_pay'], 2) }}</td>
                                <td class="px-4 py-3 text-right">₱{{ number_format($data['holiday_pay'], 2) }}</td>
                                <td class="px-4 py-3 text-right font-semibold">₱{{ number_format($data['gross_pay'], 2) }}</td>
                                <td class="px-4 py-3 text-right">₱{{ number_format($data['sss'], 2) }}</td>
                                <td class="px-4 py-3 text-right">₱{{ number_format($data['philhealth'], 2) }}</td>
                                <td class="px-4 py-3 text-right">₱{{ number_format($data['hdmf'], 2) }}</td>
                                <td class="px-4 py-3 text-right">₱{{ number_format($data['other_deductions'], 2) }}</td>
                                <td class="px-4 py-3 text-right text-red-600 dark:text-red-400 font-medium">₱{{ number_format($data['total_deductions'], 2) }}</td>
                                <td class="px-4 py-3 text-right text-green-600 dark:text-green-400 font-bold">₱{{ number_format($data['net_pay'], 2) }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <p class="mt-4 text-xs text-gray-600 dark:text-gray-400">
                Showing {{ count($payrollData) }} payroll record{{ count($payrollData) > 1 ? 's' : '' }}
            </p>
        @else
            {{-- No Records --}}
            <div class="bg-yellow-50 dark:bg-yellow-900/30 border border-yellow-200 dark:border-yellow-700 rounded-xl p-6 text-yellow-800 dark:text-yellow-100">
                <div class="flex items-center space-x-3">
                    <x-heroicon-o-exclamation-circle class="w-6 h-6 text-yellow-500 dark:text-yellow-400"/>
                    <p>No payroll records found for the selected date range.</p>
                </div>
            </div>
        @endif
    </div>
</x-filament-panels::page>
