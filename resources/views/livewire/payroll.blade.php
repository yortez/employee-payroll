<x-layouts.app>
    <div class="p-6 bg-white rounded shadow max-w-3xl mx-auto flex flex-col items-center">
        {{-- Header --}}
        <div class="mb-4 flex flex-col items-center">
            <div class="text-4xl font-medium">
                {{ $dtrPayrolls->first()->payroll->employee->name ?? 'N/A' }}
            </div>
            <div class="text-md font-medium">
                {{ $dtrPayrolls->first()->payroll->employee->department ?? '' }}
                {{ $dtrPayrolls->first()->payroll->employee->position ?? '' }}
            </div>
            <div class="mb-2 text-md">
                {{ optional($dtrPayrolls->first()->payroll)->from
                ? \Carbon\Carbon::parse($dtrPayrolls->first()->payroll->from)->format('F j, Y')
                : 'N/A' }}
                -
                {{ optional($dtrPayrolls->first()->payroll)->to
                ? \Carbon\Carbon::parse($dtrPayrolls->first()->payroll->to)->format('F j, Y')
                : 'N/A' }}
            </div>
        </div>


        {{-- Detailed DTR Table --}}
        <div class="overflow-x-auto">
            <table class="w-full border border-gray-200">
                <caption>Daily Time Record</caption>
                <thead class="bg-gray-100">
                    <tr>
                        <th class="px-4   border">Type</th>
                        <th class="px-4   border">Date</th>
                        <th class="px-4   border">Shift</th>
                        <th class="px-4   border">Time In</th>
                        <th class="px-4   border">Break (Out)</th>
                        <th class="px-4   border">Break (In)</th>
                        <th class="px-4   border">Time Out</th>
                        <th class="px-4   border "># of Hours</th>
                        <th class="px-4   border text-right">Rate/Hour</th>
                        <th class="px-4   border text-right">Subtotal</th>
                    </tr>
                </thead>
                <tbody>
                    @php $totalHours = 0; @endphp
                    @forelse($dtrPayrolls as $dtr)
                    @php
                    $baseRate = $dtr->payroll->employee->rate ?? 0;
                    $rate = $baseRate;


                    if (strtolower($dtr->shift) === 'overtime') {
                    $rate = $dtr->payroll->employee->overtime_rate ?? ($baseRate * 1.25);

                    }

                    if (strtolower($dtr->type) === 'special holiday') {
                    $rate *= 1.30;
                    }

                    $total = ($dtr->hours ?? 0) * $rate;
                    $totalHours += $dtr->hours ?? 0;
                    @endphp

<tr
    @if($dtr->shift === 'absent')
        style="background-color: #dc143c; color: black;" {{-- Red for absent --}}
    @elseif($dtr->shift === 'rest day')
        style="background-color: #483D8B; color: white;" {{-- Blue for rest day --}}
    @endif
>                        <td class="px-4 border">
                            {{ $dtr->shift === 'rest day' || $dtr->shift === 'absent' ? '-' :
                            ucfirst($dtr->type ?? '-') }}
                        </td>
                        <td class="px-4   border">
                            {{ \Carbon\Carbon::parse($dtr->date)->format('F j, Y') }}
                        </td>
                        <td class="px-4   border">{{ ucfirst($dtr->shift ?? '-') }}</td>
                        <td class="px-4 border">
                            {{ $dtr->shift === 'rest day' || $dtr->shift === 'absent' ? null :
                            \Carbon\Carbon::parse($dtr->time_in)->format('h:i A') }}
                        </td>

                        <td class="px-4 border">
                            {{ $dtr->shift === 'rest day' || $dtr->shift === 'absent' || $dtr->shift === 'overtime' ? null :
                            \Carbon\Carbon::parse($dtr->time_out_break)->format('h:i A') }}
                        </td>
                        <td class="px-4 border">
                            {{ $dtr->shift === 'rest day' || $dtr->shift === 'absent' || $dtr->shift === 'overtime' ? null :
                            \Carbon\Carbon::parse($dtr->time_in_break)->format('h:i A') }}
                        </td>
                        <td class="px-4 border">
                            {{ $dtr->shift === 'rest day' || $dtr->shift === 'absent' ? null :
                            \Carbon\Carbon::parse($dtr->time_out)->format('h:i A') }}
                        </td>


                        <td class="px-4   border text-center">{{ $dtr->hours ?? '-' }}</td>

                        <td class="px-4 border">
                            {{ $dtr->shift === 'rest day' || $dtr->shift === 'absent' ? null :
                            number_format($rate, 2) }}
                        </td>

                        <td class="px-4   border text-right">₱{{ number_format($total, 2) }}</td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="10" class="px-4   border text-center text-gray-500">
                            No DTR Payrolls found.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <tr>
            <td><br></td>
        </tr>
        {{-- Deductions Table --}}
        <div class="overflow-x-auto">
            <table class="w-1/2 border border-gray-200">
                <caption>Deductions</caption>
                <thead class="bg-gray-100">
                    <tr>
                        <th class="px-4   border">Date</th>
                        <th class="px-4   border">Description</th>
                        <th class="px-4   border text-center">Amount</th>
                    </tr>
                </thead>
                <tbody>
                    @php $totalHours = 0; @endphp
                    @forelse($deductions as $deduction)

                    <tr class="hover:bg-gray-50">
                        <td class="px-4   border">
                            {{ \Carbon\Carbon::parse($deduction->date)->format('F j, Y') }}
                        </td>
                        <td class="px-4   border">{{ $deduction->description }}</td>
                        <td class="px-4   border text-right">₱{{ number_format($deduction->amount, 2) }}</td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="10" class="px-4   border text-center text-gray-500">
                            No Deductions found.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <tr>
            <td><br></td>
        </tr>
        {{-- Summary Table --}}
        <div class="mt-6 flex justify-start">
            <table class="w-1/2 border border-gray-200">
                <caption>Summary</caption>

                <tbody>
                    <tr>
                        <td class="px-4  ">Basic Pay</td>
                        <td class="px-4   text-right">
                            ₱{{ number_format($dtrPayrolls->first()->payroll->base_pay, 2) }}
                        </td>
                    </tr>
                    <tr>
                        <td class="px-4  ">Overtime Pay</td>
                        <td class="px-4   text-right">
                            ₱{{ number_format($dtrPayrolls->first()->payroll->overtime_pay, 2) }}
                        </td>
                    </tr>
                    <tr>
                        <td class="px-4  ">Holiday Pay</td>
                        <td class="px-4   text-right">
                            ₱{{ number_format($dtrPayrolls->first()->payroll->holiday_pay, 2) }}
                        </td>
                    </tr>
                    <tr class="border">
                        <td class="px-4  ">Deductions</td>
                        <td class="px-4   text-right">
                            ₱{{ number_format($deductions->first()->payroll->total_deductions, 2) }}
                        </td>
                    </tr>
                    <tr class="font-bold border">
                        <td class="px-4  ">Total Pay</td>
                        <td class="px-4   text-right">
                            ₱{{ number_format($dtrPayrolls->first()->payroll->amount, 2) }}
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</x-layouts.app>
