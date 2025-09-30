<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>New Vendor Pending Approval</title>
</head>
<body>
    <h2>New Vendor Pending Approval</h2>
    <p><strong>Vendor Name:</strong> {{ $vendorName }}</p>
    <p><strong>Vendor Type:</strong> {{ $vendorType }}</p>
    <p><strong>Submitted By Physician:</strong> {{ $physician }}</p>
    <p><strong>Submitted At:</strong> {{ $createdAt }}</p>


    <p>Please login to the admin panel to review this vendor.</p>
      <!-- ✅ Add clickable link -->
    <p>

       <!-- <a href="{{ url('/org/vendor') }}" style="display: inline-block; padding: 10px 15px; background-color: #3490dc; color: white; text-decoration: none; border-radius: 5px;">
    Review Vendor
</a> -->
<!-- <a href="{{ url('/login') }}?redirect=email_vendor"
  style="display: inline-block; padding: 10px 15px; background-color: #3490dc; color: white; text-decoration: none; border-radius: 5px;">
   Review Vendor
</a> -->
<a href="{{ url('/set-redirect/email_vendor') }}">Review Vendor</a>

    </p>
</body>
</html>
