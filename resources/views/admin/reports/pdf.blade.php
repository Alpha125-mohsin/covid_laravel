<!DOCTYPE html>
<html>
<head>
    <title>{{ ucfirst($report_type) }} Report</title>
    <style>
        body { font-family: Arial, sans-serif; }
        .header { text-align: center; margin-bottom: 20px; }
        .title { font-size: 24px; font-weight: bold; }
        .subtitle { font-size: 16px; color: #666; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid #ddd; padding: 8px; text-align: left; }
        th { background-color: #f2f2f2; }
        .footer { margin-top: 30px; text-align: center; font-size: 12px; color: #777; }
    </style>
</head>
<body>
    <div class="header">
        <div class="title">{{ ucfirst($report_type) }} Report</div>
        <div class="subtitle">Generated on {{ $generated_at->format('Y-m-d H:i:s') }}</div>
    </div>
    
    <table>
        @if($report_type == 'patients')
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Phone</th>
                    <th>Address</th>
                    <th>City</th>
                    <th>State</th>
                    <th>Registration Date</th>
                </tr>
            </thead>
            <tbody>
                @foreach($report_data as $patient)
                <tr>
                    <td>{{ $patient->id }}</td>
                    <td>{{ $patient->name }}</td>
                    <td>{{ $patient->email }}</td>
                    <td>{{ $patient->phone }}</td>
                    <td>{{ $patient->address }}</td>
                    <td>{{ $patient->city }}</td>
                    <td>{{ $patient->state }}</td>
                    <td>{{ $patient->created_at->format('Y-m-d') }}</td>
                </tr>
                @endforeach
            </tbody>
        @elseif($report_type == 'hospitals')
            <!-- Similar structure for other report types -->
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Hospital Name</th>
                    <th>License Number</th>
                    <th>Contact Person</th>
                    <th>Phone</th>
                    <th>Address</th>
                    <th>City</th>
                    <th>State</th>
                    <th>Status</th>
                    <th>Registration Date</th>
                </tr>
            </thead>
            <tbody>
                @foreach($report_data as $hospital)
                <tr>
                    <td>{{ $hospital->id }}</td>
                    <td>{{ $hospital->hospital_name }}</td>
                    <td>{{ $hospital->license_number }}</td>
                    <td>{{ $hospital->contact_person }}</td>
                    <td>{{ $hospital->contact_phone }}</td>
                    <td>{{ $hospital->address }}</td>
                    <td>{{ $hospital->city }}</td>
                    <td>{{ $hospital->state }}</td>
                    <td>{{ ucfirst($hospital->status) }}</td>
                    <td>{{ $hospital->created_at->format('Y-m-d') }}</td>
                </tr>
                @endforeach
            </tbody>
        @endif
    </table>
    
    <div class="footer">
        <p>Total Records: {{ count($report_data) }}</p>
        <p>© {{ date('Y') }} COVID Management System - Admin Panel</p>
    </div>
</body>
</html>