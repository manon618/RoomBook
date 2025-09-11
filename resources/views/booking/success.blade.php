@extends('layouts.app')
@section('content')
<div class="container mt-4">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <!-- Success Alert -->
            <div class="alert alert-success border-0 shadow-sm mb-4" role="alert">
                <div class="d-flex align-items-center">
                    <i class="fas fa-check-circle fa-2x text-success me-3"></i>
                    <div>
                        <h4 class="alert-heading mb-1">Booking Successful!</h4>
                        <p class="mb-0">Thank you for choosing our service</p>
                    </div>
                </div>
            </div>

            <!-- Booking Confirmation Card -->
            <div class="card shadow-sm border-0" id="booking-confirmation">
                <div class="card-header bg-primary text-white">
                    <div class="d-flex justify-content-between align-items-center">
                        <h5 class="mb-0">
                            <i class="fas fa-file-alt me-2"></i>
                            Booking Confirmation
                        </h5>
                        <button class="btn btn-light btn-sm" onclick="printConfirmation()">
                            <i class="fas fa-print me-1"></i>
                            Print Confirmation
                        </button>
                    </div>
                </div>
                
                <div class="card-body p-4">
                    <!-- Booking Header -->
                    <div class="text-center mb-4 print-header">
                        <h3 class="text-primary mb-1">RoomBook</h3>
                        <p class="text-muted mb-0">Room Booking Confirmation</p>
                        <hr class="my-3">
                    </div>

                    <!-- Booking Details -->
                    <div class="row">
                        <div class="col-md-6">
                            <div class="booking-section">
                                <h6 class="text-primary mb-3">
                                    <i class="fas fa-user me-2"></i>
                                    Guest Information
                                </h6>
                                <div class="booking-info">
                                    <div class="info-row">
                                        <span class="label">Full Name:</span>
                                        <span class="value">{{ $booking->first_name }} {{ $booking->middle_name ? $booking->middle_name . ' ' : '' }}{{ $booking->last_name }}</span>
                                    </div>
                                    <div class="info-row">
                                        <span class="label">Country:</span>
                                        <span class="value">{{ $booking->country ?? 'Not specified' }}</span>
                                    </div>
                                    <div class="info-row">
                                        <span class="label">Phone Number:</span>
                                        <span class="value">{{ $booking->phone ?? 'Not specified' }}</span>
                                    </div>
                                    <div class="info-row">
                                        <span class="label">Email:</span>
                                        <span class="value">{{ $booking->email }}</span>
                                    </div>
                                    <div class="info-row">
                                        <span class="label">Payment Slip:</span>
                                        <span class="value">
                                            @if($booking->payment_slip)
                                                <div class="mt-2">
                                                    <div class="mb-2">
                                                        <i class="fas fa-check-circle text-success me-1"></i>
                                                        <strong>Payment Confirmed</strong>
                                                    </div>
                                                    <img src="{{ asset('storage/' . $booking->payment_slip) }}" 
                                                         alt="Payment Slip" 
                                                         class="img-fluid border rounded shadow-sm" 
                                                         style="max-height: 300px; max-width: 100%;">
                                                    <div class="mt-2">
                                                        <a href="{{ asset('storage/' . $booking->payment_slip) }}" target="_blank" class="btn btn-sm btn-outline-primary">
                                                            <i class="fas fa-external-link-alt me-1"></i>View Full Size
                                                        </a>
                                                    </div>
                                                </div>
                                            @else
                                                <i class="fas fa-times-circle text-danger me-1"></i>
                                                Not uploaded
                                            @endif
                                        </span>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <div class="col-md-6">
                            <div class="booking-section">
                                <h6 class="text-primary mb-3">
                                    <i class="fas fa-info-circle me-2"></i>
                                    Booking Details
                                </h6>
                                <div class="booking-info">
                                    <div class="info-row">
                                        <span class="label">Booking Number:</span>
                                        <span class="value font-weight-bold">#{{ str_pad($booking->id, 6, '0', STR_PAD_LEFT) }}</span>
                                    </div>
                                    <div class="info-row">
                                        <span class="label">Number of Guests:</span>
                                        <span class="value">{{ $booking->guest_count }} {{ $booking->guest_count == 1 ? 'person' : 'people' }}</span>
                                    </div>
                                    <div class="info-row">
                                        <span class="label">Booking Date:</span>
                                        <span class="value">{{ $booking->created_at->format('d/m/Y H:i') }}</span>
                                    </div>
                                    <div class="info-row">
                                        <span class="label">Status:</span>
                                        <span class="badge bg-success">Confirmed</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    @if($booking->guests && $booking->guests->count() > 0)
                    <!-- Guest List -->
                    <div class="booking-section mt-4">
                        <h6 class="text-primary mb-3">
                            <i class="fas fa-users me-2"></i>
                            Guest List
                        </h6>
                        <div class="guest-list">
                            @foreach($booking->guests as $index => $guest)
                            <div class="guest-item">
                                <span class="guest-number">{{ $index + 1 }}.</span>
                                <span class="guest-name">{{ $guest->first_name }} {{ $guest->middle_name ? $guest->middle_name . ' ' : '' }}{{ $guest->last_name }}</span>
                            </div>
                            @endforeach
                        </div>
                    </div>
                    @endif

                    <!-- Footer Note -->
                    <div class="booking-footer mt-5 pt-4 border-top">
                        <div class="row">
                            <div class="col-12">
                                <p class="text-muted mb-2">
                                    <i class="fas fa-envelope me-2"></i>
                                    @if($booking->email)
                                        Confirmation email has been sent to {{ $booking->email }}
                                    @else
                                        No confirmation email sent (email not provided)
                                    @endif
                                </p>
                                <p class="text-muted mb-0">
                                    <i class="fas fa-info-circle me-2"></i>
                                    Please keep this confirmation as proof of your booking
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Action Buttons -->
            <div class="text-center mt-4 no-print mb-4">
                <button class="btn btn-primary me-2" onclick="printConfirmation()">
                    <i class="fas fa-print me-2"></i>
                    Print Confirmation
                </button>
                <a href="{{ route('booking.form') }}" class="btn btn-outline-secondary">
                    <i class="fas fa-plus me-2"></i>
                    New Booking
                </a>
            </div>
        </div>
    </div>
</div>

<style>
/* Custom Styles for Booking Confirmation */
.booking-section {
    margin-bottom: 1.5rem;
}

.booking-info .info-row {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 0.5rem 0;
    border-bottom: 1px solid #f8f9fa;
}

.booking-info .info-row:last-child {
    border-bottom: none;
}

.booking-info .label {
    font-weight: 600;
    color: #6c757d;
    flex: 0 0 40%;
}

.booking-info .value {
    flex: 1;
    text-align: right;
    color: #212529;
}

.guest-list {
    background: #f8f9fa;
    border-radius: 0.375rem;
    padding: 1rem;
}

.guest-item {
    display: flex;
    align-items: center;
    padding: 0.25rem 0;
}

.guest-number {
    font-weight: 600;
    color: #6c757d;
    margin-right: 0.5rem;
    min-width: 1.5rem;
}

.guest-name {
    color: #212529;
}

.booking-footer {
    background: #f8f9fa;
    margin: -1.5rem -1.5rem -1.5rem -1.5rem;
    padding: 2rem 1.5rem;
    border-radius: 0 0 0.375rem 0.375rem;
}

/* Print Styles */
@media print {
    .no-print {
        display: none !important;
    }
    
    .card {
        border: none !important;
        box-shadow: none !important;
    }
    
    .card-header {
        background: #000 !important;
        color: #fff !important;
        -webkit-print-color-adjust: exact;
        print-color-adjust: exact;
    }
    
    .print-header {
        page-break-inside: avoid;
    }
    
    .booking-section {
        page-break-inside: avoid;
    }
    
    body {
        font-size: 12pt;
    }
    
    .container {
        max-width: 100% !important;
        margin: 0 !important;
        padding: 0 !important;
    }
    
    .alert {
        display: none !important;
    }
}

/* Responsive adjustments */
@media (max-width: 768px) {
    .booking-info .info-row {
        flex-direction: column;
        align-items: flex-start;
    }
    
    .booking-info .label {
        margin-bottom: 0.25rem;
    }
    
    .booking-info .value {
        text-align: left;
    }
}
</style>

<script>
function printConfirmation() {
    // Hide non-essential elements for printing
    const elements = document.querySelectorAll('.no-print');
    elements.forEach(el => el.style.display = 'none');
    
    // Print the page
    window.print();
    
    // Restore elements after printing
    setTimeout(() => {
        elements.forEach(el => el.style.display = '');
    }, 1000);
}

// Auto-focus print button for accessibility
document.addEventListener('DOMContentLoaded', function() {
    const printBtn = document.querySelector('button[onclick="printConfirmation()"]');
    if (printBtn) {
        printBtn.focus();
    }
});
</script>
@endsection
