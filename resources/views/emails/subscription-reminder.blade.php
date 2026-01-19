<!DOCTYPE html>
<html>

<head>
  <style>
    body {
      font-family: sans-serif;
      color: #333;
    }

    .container {
      padding: 20px;
      border: 1px solid #eee;
      border-radius: 10px;
      max-width: 600px;
    }

    .header {
      background: #50c878;
      color: white;
      padding: 15px;
      border-radius: 8px 8px 0 0;
      font-size: 20px;
      font-bold;
    }

    .content {
      padding: 20px;
      line-height: 1.6;
    }

    .footer {
      font-size: 12px;
      color: #777;
      margin-top: 20px;
      text-align: center;
    }

    .btn {
      background: #4a90e2;
      color: white;
      padding: 10px 20px;
      text-decoration: none;
      border-radius: 5px;
      display: inline-block;
    }
  </style>
</head>

<body>
  <div class="container">
    <div class="header">Subscription Renewal Alert! 🔔</div>
    <div class="content">
      <p>Hello,</p>
      <p>Your subscription for <strong>{{ $subscription->name }}</strong> is renewing in
        <strong>{{ $daysBefore }}</strong> days.
      </p>
      <p>
        <strong>Details:</strong><br>
        - Cost: {{ $subscription->currency }} {{ number_format($subscription->cost, 2) }}<br>
        - Renewal Date: {{ $subscription->renewal_date->format('M d, Y') }}<br>
        - Billing: {{ ucfirst($subscription->billing_cycle) }}
      </p>
      <p>Please ensure you have adequate funds and that this subscription is still needed.</p>
      <p><a href="{{ config('app.url') }}" class="btn">View Subscription Details</a></p>
    </div>
    <div class="footer">
      This is an automated reminder from TrackMySubs.
    </div>
  </div>
</body>

</html>