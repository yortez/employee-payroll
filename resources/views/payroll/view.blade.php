<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Payroll Details</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100">
  <div class="p-8 bg-white rounded-lg shadow-lg max-w-6xl mx-auto mt-12">
    {{-- Header --}}
    <div class="mb-6 text-center">
      <h1 class="text-2xl font-bold text-gray-800">
        {{ $payroll->employee->name ?? 'N/A' }}
      </h1>
      <p class="text-sm text-gray-600">
        {{ $payroll->employee->department ?? '' }}
        {{ $payroll->employee->position ?? '' }}
      </p>
      <p class="mt-1 text-sm font-medium text-gray-700">
        {{ optional($payroll)->from ? \Carbon\Carbon::parse($payroll->from)->format('F j, Y') : 'N/A' }}
        -
        {{ optional($payroll)->to ? \Carbon\Carbon::parse($payroll->to)->format('F j, Y') : 'N/A' }}
      </p>
    </div>

    {{-- DTR Table --}}
    <div class="overflow-x-auto mb-8">
      <table class="w-full border border-gray-800 text-sm">
        <caption class="text-lg font-semibold  ">Daily Time Record</caption>
        <thead class="bg-gray-100 text-gray-700">
          <tr>
            <th class="px-4 border">Type</th>
            <th class="px-4 border">Date</th>
            <th class="px-4 border">Shift</th>
            <th class="px-4 border">Time In</th>
            <th class="px-4 border">Break (Out)</th>
            <th class="px-4 border">Break (In)</th>
            <th class="px-4 border">Time Out</th>
            <th class="px-4 border text-center">Hours</th>
            <th class="px-4 border text-right">Rate/Hour</th>
            <th class="px-4 border text-right">Subtotal</th>
          </tr>
        </thead>
        <tbody>
                    @php $totalHours = 0; @endphp

          @forelse($payroll->dtrPayrolls as $dtr)
            @php
              $baseRate = $payroll->employee->rate ?? 0;
              $rate = $baseRate;
              if (strtolower($dtr->shift) === 'overtime' && strtolower($dtr->type) === 'special holiday') {
                $rate = $payroll->employee->overtime_rate ?? ($baseRate * 1.69);
              } elseif (strtolower($dtr->shift) === 'overtime' && strtolower($dtr->type) === 'legal holiday') {
                $rate = $payroll->employee->overtime_rate ?? ($baseRate * 2.60);
              } elseif (strtolower($dtr->shift) === 'overtime' && strtolower($dtr->type) === 'regular') {
                $rate = $payroll->employee->overtime_rate ?? ($baseRate * 1.25);
              } elseif (strtolower($dtr->type) === 'special holiday' && strtolower($dtr->shift) !== 'overtime') {
                $rate *= 1.30;
              } elseif (strtolower($dtr->type) === 'legal holiday' && strtolower($dtr->shift) !== 'overtime') {
                $rate *= 2;
              }
              $total = ($dtr->hours ?? 0) * $rate;
                    $totalHours += $dtr->hours ?? 0;

            @endphp

            <tr
              @style([
                'text-white' => in_array($dtr->shift, ['absent','rest day','overtime']) || in_array($dtr->type, ['legal holiday','special holiday']),
                'background-color: red; color: white;' => $dtr->shift === 'absent',
                'background-color: blue; color: white;' => $dtr->shift === 'rest day',
                'background-color: gray; color: white;' => $dtr->shift === 'overtime',
                'background-color: yellow; color: black;' => in_array($dtr->type, ['legal holiday','special holiday']),
              ])
            >
              <td class="px-4 border">{{ $dtr->shift === 'rest day' || $dtr->shift === 'absent' ? '-' : ucfirst($dtr->type ?? '-') }}</td>
              <td class="px-4 border">{{ \Carbon\Carbon::parse($dtr->date)->format('F j, Y') }}</td>
              <td class="px-4 border">{{ ucfirst($dtr->shift ?? '-') }}</td>
              <td class="px-4 border">{{ $dtr->shift === 'rest day' || $dtr->shift === 'absent' ? null : \Carbon\Carbon::parse($dtr->time_in)->format('h:i A') }}</td>
              <td class="px-4 border">{{ $dtr->shift === 'rest day' || $dtr->shift === 'absent' || $dtr->shift === 'overtime' ? null : \Carbon\Carbon::parse($dtr->time_out_break)->format('h:i A') }}</td>
              <td class="px-4 border">{{ $dtr->shift === 'rest day' || $dtr->shift === 'absent' || $dtr->shift === 'overtime' ? null : \Carbon\Carbon::parse($dtr->time_in_break)->format('h:i A') }}</td>
              <td class="px-4 border">{{ $dtr->shift === 'rest day' || $dtr->shift === 'absent' ? null : \Carbon\Carbon::parse($dtr->time_out)->format('h:i A') }}</td>
              <td class="px-4 border text-center">{{ $dtr->hours ?? '-' }}</td>
              <td class="px-4 border text-right">{{ $dtr->shift === 'rest day' || $dtr->shift === 'absent' ? null : number_format($rate, 2) }}</td>
              <td class="px-4 border text-right">₱{{ number_format($total, 2) }}</td>
            </tr>
          @empty
            <tr>
              <td colspan="10" class="px-4   border text-center text-gray-500">No DTR Payrolls found.</td>
            </tr>
          @endforelse
        </tbody>
      </table>
    </div>


<div class="w-full flex  justify-end gap-4">

{{-- Hours Table --}}
    <div class="mb-6" style="width: 200px">
      <table class="w-full border border-gray-200 text-sm">
        <caption class="text-lg font-semibold  ">Total Hours Worked</caption>
        <tbody>
          <tr><td class="px-4  ">Regular</td><td class="px-4   text-right">{{ number_format($payroll->total_hours, 2) }}</td></tr>
          <tr class="bg-gray-500 text-white"><td class="px-4  ">Overtime</td><td class="px-4   text-right">{{ number_format($payroll->total_overtime, 2) }}</td></tr>
          <tr class="bg-yellow-300 text-black"><td class="px-4  ">Holiday</td><td class="px-4   text-right">{{ number_format($payroll->total_holiday, 2) }}</td></tr>
          <tr class="bg-red-500 text-white"><td class="px-4  ">Absent</td><td class="px-4   text-right">{{ number_format($payroll->dtrPayrolls->where('shift', 'absent')->count()) }}</td></tr>
        </tbody>
      </table>
    </div>

     {{-- Deductions --}}
    <div class="mb-6 overflow-x-auto">
      <table class=" border border-gray-200 text-sm">
        <caption class="text-lg font-semibold  ">Deductions</caption>
        <thead class="bg-gray-100">
          <tr>
            <th class="px-4   border">Date</th>
            <th class="px-4   border">Description</th>
            <th class="px-4   border text-center">Amount</th>
          </tr>
        </thead>
        <tbody>
          @forelse($payroll->deductions as $deduction)
            <tr class="hover:bg-gray-50">
              <td class="px-4   border">{{ \Carbon\Carbon::parse($deduction->date)->format('F j, Y') }}</td>
              <td class="px-4   border">{{ $deduction->description }}</td>
              <td class="px-4   border text-right">₱{{ number_format($deduction->amount, 2) }}</td>
            </tr>
          @empty
            <tr>
              <td colspan="3" class="px-4   border text-center text-gray-500">No Deductions found.</td>
            </tr>
          @endforelse
        </tbody>
      </table>
    </div>

    {{-- Pay Summary --}}
    <div>
      <table class="border border-gray-200 text-sm">
        <caption class="text-lg font-semibold  ">Pay Summary</caption>
        <tbody>
          <tr><td class="px-4  ">Basic Pay</td><td class="px-4   text-right">₱{{ number_format($payroll->base_pay, 2) }}</td></tr>
          <tr><td class="px-4  ">Overtime Pay</td><td class="px-4   text-right">₱{{ number_format($payroll->overtime_pay, 2) }}</td></tr>
          <tr><td class="px-4  ">Holiday Pay</td><td class="px-4   text-right">₱{{ number_format($payroll->holiday_pay, 2) }}</td></tr>
          <tr class="font-medium border-t"><td class="px-4  ">Gross Pay</td><td class="px-4   text-right">₱{{ number_format($payroll->base_pay + $payroll->overtime_pay + $payroll->holiday_pay, 2) }}</td></tr>
          <tr class="border-t"><td class="px-4  ">Deductions</td><td class="px-4   text-right">₱{{ number_format($payroll->total_deductions, 2) ?? ' '}}</td></tr>
          <tr class="text-xl font-bold border-t"><td class="px-4  ">Net Pay</td><td class="px-4   text-right">₱{{ number_format($payroll->amount, 2) }}</td></tr>
        </tbody>
      </table>
    </div>
</div>





  </div>
</body>
</html>
