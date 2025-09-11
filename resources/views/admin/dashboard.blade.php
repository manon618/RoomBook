<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - Grand Prince Osaka</title>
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

        .stats-card {
            background: white;
            border-radius: 15px;
            padding: 1.5rem;
            box-shadow: 0 5px 15px rgba(0,0,0,0.08);
            border: none;
            transition: transform 0.3s ease;
        }

        .stats-card:hover {
            transform: translateY(-5px);
        }

        .stats-icon {
            width: 60px;
            height: 60px;
            border-radius: 15px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
            color: white;
        }

        .stats-icon.primary { background: linear-gradient(135deg, #667eea, #764ba2); }
        .stats-icon.success { background: linear-gradient(135deg, #56ab2f, #a8e6cf); }
        .stats-icon.warning { background: linear-gradient(135deg, #f093fb, #f5576c); }

        .booking-table {
            background: white;
            border-radius: 15px;
            overflow: hidden;
            box-shadow: 0 5px 15px rgba(0,0,0,0.08);
        }

        .table th {
            background: linear-gradient(135deg, #667eea, #764ba2);
            color: white;
            border: none;
            font-weight: 600;
            padding: 1rem;
        }

        .table td {
            padding: 1rem;
            vertical-align: middle;
            border-color: #f8f9fa;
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

        .btn-action {
            border-radius: 8px;
            padding: 0.5rem 1rem;
            font-weight: 500;
            transition: all 0.3s ease;
        }

        .btn-view {
            background: linear-gradient(135deg, #667eea, #764ba2);
            border: none;
            color: white;
        }

        .btn-view:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(102, 126, 234, 0.4);
        }

        .payment-slip-thumb {
            width: 50px;
            height: 50px;
            object-fit: cover;
            border-radius: 8px;
            cursor: pointer;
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
            <!-- Stats Cards -->
            <div class="row mb-4">
                <div class="col-md-4 mb-3">
                    <div class="stats-card">
                        <div class="d-flex align-items-center">
                            <div class="stats-icon primary">
                                <i class="fas fa-calendar-check"></i>
                            </div>
                            <div class="ms-3">
                                <h3 class="mb-0">{{ $bookings->total() }}</h3>
                                <p class="text-muted mb-0">Total Bookings</p>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-4 mb-3">
                    <div class="stats-card">
                        <div class="d-flex align-items-center">
                            <div class="stats-icon success">
                                <i class="fas fa-check-circle"></i>
                            </div>
                            <div class="ms-3">
                                <h3 class="mb-0">{{ $bookings->where('payment_slip', '!=', null)->count() }}</h3>
                                <p class="text-muted mb-0">Confirmed Payments</p>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-4 mb-3">
                    <div class="stats-card">
                        <div class="d-flex align-items-center">
                            <div class="stats-icon warning">
                                <i class="fas fa-clock"></i>
                            </div>
                            <div class="ms-3">
                                <h3 class="mb-0">{{ $bookings->where('payment_slip', null)->count() }}</h3>
                                <p class="text-muted mb-0">Pending Payments</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Bookings Table -->
            <div class="booking-table">
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Guest Name</th>
                                <th>Country</th>
                                <th>Email</th>
                                <th>Guests</th>
                                <th>Payment</th>
                                <th>Date</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($bookings as $booking)
                            <tr>
                                <td>
                                    <strong>#{{ str_pad($booking->id, 4, '0', STR_PAD_LEFT) }}</strong>
                                </td>
                                <td>
                                    <div>
                                        <strong>{{ $booking->first_name }} {{ $booking->middle_name ? $booking->middle_name . ' ' : '' }}{{ $booking->last_name }}</strong>
                                    </div>
                                </td>
                                <td>
                                    <i class="fas fa-globe me-1 text-muted"></i>
                                    {{ $booking->country }}
                                </td>
                                <td>
                                    <i class="fas fa-envelope me-1 text-muted"></i>
                                    {{ $booking->email }}
                                </td>
                                <td>
                                    <span class="badge bg-secondary">
                                        {{ $booking->guest_count ?? 0 }} guests
                                    </span>
                                </td>
                                <td>
                                    @if($booking->payment_slip)
                                        <div class="d-flex align-items-center">
                                            <span class="badge-status badge-confirmed me-2">Confirmed</span>
                                            <img src="{{ asset('storage/' . $booking->payment_slip) }}" 
                                                 alt="Payment Slip" 
                                                 class="payment-slip-thumb"
                                                 onclick="window.open('{{ asset('storage/' . $booking->payment_slip) }}', '_blank')">
                                        </div>
                                    @else
                                        <span class="badge-status badge-pending">Pending</span>
                                    @endif
                                </td>
                                <td>
                                    <small class="text-muted">
                                        {{ $booking->created_at->format('M d, Y') }}<br>
                                        {{ $booking->created_at->format('H:i') }}
                                    </small>
                                </td>
                                <td>
                                    <a href="{{ route('admin.booking.detail', $booking->id) }}" 
                                       class="btn btn-view btn-sm">
                                        <i class="fas fa-eye me-1"></i>
                                        View
                                    </a>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="8" class="text-center py-4">
                                    <i class="fas fa-inbox fa-3x text-muted mb-3"></i>
                                    <p class="text-muted">No bookings found</p>
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                
                @if($bookings->hasPages())
                <div class="p-3">
                    {{ $bookings->links() }}
                </div>
                @endif
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
