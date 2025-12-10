<!DOCTYPE html>
<html>
<head>
    <title>Test Form</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">
</head>
<body>
    <h1>Test Appointment Booking</h1>
    
    <form method="POST" action="{{ route('patient.hospitals.book-appointment', 1) }}" id="testForm">
        @csrf
        <div>
            <label>Type:</label>
            <select name="type" required>
                <option value="test">Test</option>
                <option value="vaccination">Vaccination</option>
            </select>
        </div>
        
        <div>
            <label>Date:</label>
            <input type="date" name="appointment_date" value="{{ date('Y-m-d', strtotime('+1 day')) }}" required>
        </div>
        
        <div>
            <label>Time:</label>
            <input type="time" name="appointment_time" value="09:00" required>
        </div>
        
        <div>
            <label>Vaccine ID (if vaccination):</label>
            <input type="number" name="vaccine_id" value="1">
        </div>
        
        <div>
            <label>Reason:</label>
            <textarea name="reason">Test reason</textarea>
        </div>
        
        <div>
            <input type="checkbox" name="terms" value="1" checked required>
            <label>Agree to terms</label>
        </div>
        
        <button type="submit">Test Submit</button>
    </form>
    
    <script>
        document.getElementById('testForm').addEventListener('submit', function(e) {
            console.log('Form submitting...');
            console.log('Form data:', new FormData(this));
        });
    </script>
</body>
</html>