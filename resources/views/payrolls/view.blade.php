<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Payroll Details</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100">
  <div class="p-8 bg-white rounded-lg shadow-lg max-w-full mx-auto mt-12">


    <div class="overflow-x-auto mb-8">
      <table class="w-full border border-gray-800 text-sm">
        <caption class="text-lg font-semibold  ">Daily Time Record</caption>
        <thead class="bg-gray-100 text-gray-700">
          <tr>

            <th class="px-4 border"> Employee Name</th>
            <th class="px-4 border"># of Hours Rendered</th>
            <th class="px-4 border">Gross Pay</th>
            <th class="px-4 border">Holiday Pay</th>
            <th class="px-4 border">Overtime Pay</th>
            <th class="px-4 border">Salary</th>
            <th class="px-4 border">SSS</th>
            <th class="px-4 border">Philhealth</th>
            <th class="px-4 border">HDMF</th>
            <th class="px-4 border">Others</th>
            <th class="px-4 border">Total Deductions</th>
            <th class="px-4 border">Net Pay</th>
            <th class="px-4 border">Back Pay/Allowance</th>
            <th class="px-4 border">Signature</th>
            <th class="px-4 border">Change</th>

          </tr>
        </thead>
        <tbody>

          @forelse($payrolls->employee as $record)
            <tr>
              <td class="px-4 border">{{ $record->employee->name }}</td>

            </tr>
          @empty
            <tr>
              <td colspan="10" class="px-4   border text-center text-gray-500">No DTR Payrolls found.</td>
            </tr>
          @endforelse
        </tbody>
      </table>
    </div>








  </div>
</body>
</html>
