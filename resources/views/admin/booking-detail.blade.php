<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Booking #{{ str_pad($booking->id, 4, '0', STR_PAD_LEFT) }} - Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        .navbar {
            background: linear-gradient(135deg, #667eea, #764ba2);
            box-shadow: 0 2px 20px rgba(0,0,0,0.1);
        }

        .navbar-brand {
            font-weight: 700;
            color: white !important;
        }

        .main-content {
            padding: 2rem 0;
        }

        .detail-card {
            background: white;
            border-radius: 15px;
            padding: 2rem;
            box-shadow: 0 5px 15px rgba(0,0,0,0.08);
            border: none;
            margin-bottom: 2rem;
        }

        .section-title {
            color: #667eea;
            font-weight: 600;
            margin-bottom: 1.5rem;
            padding-bottom: 0.5rem;
            border-bottom: 2px solid #f8f9fa;
        }

        .info-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 0.75rem 0;
            border-bottom: 1px solid #f8f9fa;
        }

        .info-row:last-child {
            border-bottom: none;
        }

        .label {
            font-weight: 600;
            color: #6c757d;
            min-width: 150px;
        }

        .value {
            color: #495057;
            flex: 1;
            text-align: right;
        }

        .payment-slip-image {
            max-width: 100%;
            max-height: 400px;
            border-radius: 10px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        }

        .guest-item {
            background: #f8f9fa;
            padding: 1rem;
            border-radius: 10px;
            margin-bottom: 0.5rem;
        }

        .badge-status {
            padding: 0.5rem 1rem;
            border-radius: 20px;
            font-weight: 500;
        }

        .badge-confirmed {
            background: linear-gradient(135deg, #56ab2f, #a8e6cf);
            color: white;
        }

        .badge-pending {
            background: linear-gradient(135deg, #f093fb, #f5576c);
            color: white;
        }

        .back-btn {
            background: linear-gradient(135deg, #667eea, #764ba2);
            border: none;
            color: white;
            border-radius: 8px;
            padding: 0.5rem 1rem;
            transition: all 0.3s ease;
        }

        .back-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(102, 126, 234, 0.4);
        }

        .logout-btn {
            background: rgba(255,255,255,0.2);
            border: 1px solid rgba(255,255,255,0.3);
            color: white;
            border-radius: 8px;
            transition: all 0.3s ease;
        }

        .logout-btn:hover {
            background: rgba(255,255,255,0.3);
            color: white;
        }
    </style>
</head>
<body>
    <!-- Navigation -->
    <nav class="navbar navbar-expand-lg">
        <div class="container">
            <a class="navbar-brand" href="/admin">
                <i class="fas fa-hotel me-2"></i>
                Grand Prince Osaka - Admin
            </a>
            <div class="d-flex">
                <form method="POST" action="{{ route('admin.logout') }}" class="d-inline">
                    @csrf
                    <button type="submit" class="btn logout-btn">
                        <i class="fas fa-sign-out-alt me-1"></i>
                        Logout
                    </button>
                </form>
            </div>
        </div>
    </nav>

    <div class="main-content">
        <div class="container">
            <!-- Header -->
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <h2 class="mb-0">Booking #{{ str_pad($booking->id, 4, '0', STR_PAD_LEFT) }}</h2>
                    <p class="text-muted mb-0">Created on {{ $booking->created_at->format('M d, Y \a\t H:i') }}</p>
                </div>
                <a href="/admin" class="btn back-btn">
                    <i class="fas fa-arrow-left me-1"></i>
                    Back to Dashboard
                </a>
            </div>

            <div class="row">
                <!-- Guest Information -->
                <div class="col-lg-6">
                    <div class="detail-card">
                        <h5 class="section-title">
                            <i class="fas fa-user me-2"></i>
                            Guest Information
                        </h5>
                        
                        <div class="info-row">
                            <span class="label">Full Name:</span>
                            <span class="value">{{ $booking->first_name }} {{ $booking->middle_name ? $booking->middle_name . ' ' : '' }}{{ $booking->last_name }}</span>
                        </div>
                        
                        <div class="info-row">
                            <span class="label">Country:</span>
                            <span class="value">
                                <i class="fas fa-globe me-1"></i>
                                {{ $booking->country }}
                            </span>
                        </div>
                        
                        <div class="info-row">
                            <span class="label">Phone:</span>
                            <span class="value">
                                <i class="fas fa-phone me-1"></i>
                                {{ $booking->phone }}
                            </span>
                        </div>
                        
                        <div class="info-row">
                            <span class="label">Email:</span>
                            <span class="value">
                                <i class="fas fa-envelope me-1"></i>
                                {{ $booking->email }}
                            </span>
                        </div>
                    </div>

                    <!-- Additional Guests -->
                    @if($booking->guests->count() > 0)
                    <div class="detail-card">
                        <h5 class="section-title">
                            <i class="fas fa-users me-2"></i>
                            Additional Guests ({{ $booking->guests->count() }})
                        </h5>
                        
                        @foreach($booking->guests as $index => $guest)
                        <div class="guest-item">
                            <strong>{{ $index + 1 }}.</strong> 
                            {{ $guest->first_name }} {{ $guest->middle_name ? $guest->middle_name . ' ' : '' }}{{ $guest->last_name }}
                        </div>
                        @endforeach
                    </div>
                    @endif
                </div>

                <!-- Payment Information -->
                <div class="col-lg-6">
                    <div class="detail-card">
                        <h5 class="section-title">
                            <i class="fas fa-credit-card me-2"></i>
                            Payment Information
                        </h5>
                        
                        <div class="info-row">
                            <span class="label">Status:</span>
                            <span class="value">
                                @if($booking->payment_slip)
                                    <span class="badge-status badge-confirmed">Payment Confirmed</span>
                                @else
                                    <span class="badge-status badge-pending">Payment Pending</span>
                                @endif
                            </span>
                        </div>
                        
                        @if($booking->payment_slip)
                        <div class="mt-3">
                            <h6 class="mb-3">Payment Slip:</h6>
                            <div class="text-center">
                                <img src="{{ asset('storage/' . $booking->payment_slip) }}" 
                                     alt="Payment Slip" 
                                     class="payment-slip-image"
                                     onclick="window.open('{{ asset('storage/' . $booking->payment_slip) }}', '_blank')"
                                     style="cursor: pointer;">
                                <div class="mt-2">
                                    <a href="{{ asset('storage/' . $booking->payment_slip) }}" 
                                       target="_blank" 
                                       class="btn btn-outline-primary btn-sm">
                                        <i class="fas fa-external-link-alt me-1"></i>
                                        View Full Size
                                    </a>
                                </div>
                            </div>
                        </div>
                        @endif
                    </div>

                    <!-- Booking Summary -->
                    <div class="detail-card">
                        <h5 class="section-title">
                            <i class="fas fa-calendar-check me-2"></i>
                            Booking Summary
                        </h5>
                        
                        <div class="info-row">
                            <span class="label">Booking ID:</span>
                            <span class="value">#{{ str_pad($booking->id, 4, '0', STR_PAD_LEFT) }}</span>
                        </div>
                        
                        <div class="info-row">
                            <span class="label">Total Guests:</span>
                            <span class="value">{{ $booking->guest_count ?? 0 }} guests</span>
                        </div>
                        
                        <div class="info-row">
                            <span class="label">Booking Date:</span>
                            <span class="value">{{ $booking->created_at->format('M d, Y \a\t H:i') }}</span>
                        </div>
                        
                        <div class="info-row">
                            <span class="label">Check-in:</span>
                            <span class="value">December 18, 2024</span>
                        </div>
                        
                        <div class="info-row">
                            <span class="label">Check-out:</span>
                            <span class="value">December 19, 2024</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
