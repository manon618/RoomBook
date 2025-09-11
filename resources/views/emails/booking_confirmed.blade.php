<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Booking Confirmation</title>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            line-height: 1.6;
            color: #333;
            max-width: 600px;
            margin: 0 auto;
            padding: 20px;
            background-color: #f8f9fa;
        }
        
        .email-container {
            background: white;
            border-radius: 12px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
            overflow: hidden;
        }
        
        .header {
            background: linear-gradient(135deg, #667eea, #764ba2);
            color: white;
            padding: 30px 20px;
            text-align: center;
        }
        
        .header h1 {
            margin: 0;
            font-size: 28px;
            font-weight: 700;
        }
        
        .header p {
            margin: 10px 0 0 0;
            font-size: 16px;
            opacity: 0.9;
        }
        
        .success-badge {
            background: rgba(255, 255, 255, 0.2);
            border-radius: 50px;
            padding: 10px 20px;
            margin: 20px auto 0;
            display: inline-block;
            font-weight: 600;
        }
        
        .content {
            padding: 30px;
        }
        
        .booking-details {
            background: #f8f9fa;
            border-radius: 8px;
            padding: 25px;
            margin: 20px 0;
        }
        
        .section-title {
            color: #667eea;
            font-weight: 600;
            font-size: 18px;
            margin-bottom: 15px;
            border-bottom: 2px solid #667eea;
            padding-bottom: 5px;
        }
        
        .info-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
            margin-bottom: 20px;
        }
        
        .info-item {
            display: flex;
            justify-content: space-between;
            padding: 8px 0;
            border-bottom: 1px solid #e9ecef;
        }
        
        .info-item:last-child {
            border-bottom: none;
        }
        
        .info-label {
            font-weight: 600;
            color: #6c757d;
        }
        
        .info-value {
            color: #212529;
            text-align: right;
        }
        
        .booking-number {
            font-weight: bold;
            color: #667eea;
            font-size: 18px;
        }
        
        .status-badge {
            background: #28a745;
            color: white;
            padding: 4px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
        }
        
        .guest-list {
            background: #e9ecef;
            border-radius: 6px;
            padding: 15px;
            margin-top: 10px;
        }
        
        .guest-item {
            padding: 5px 0;
            border-bottom: 1px solid #dee2e6;
        }
        
        .guest-item:last-child {
            border-bottom: none;
        }
        
        .footer-note {
            background: #f8f9fa;
            padding: 20px;
            margin-top: 20px;
            border-radius: 8px;
            border-left: 4px solid #667eea;
        }
        
        .footer-note p {
            margin: 5px 0;
            font-size: 14px;
            color: #6c757d;
        }
        
        .company-footer {
            text-align: center;
            padding: 20px;
            background: #f8f9fa;
            color: #6c757d;
            font-size: 14px;
        }
        
        @media (max-width: 600px) {
            .info-grid {
                grid-template-columns: 1fr;
                gap: 10px;
            }
            
            .info-item {
                flex-direction: column;
                align-items: flex-start;
            }
            
            .info-value {
                text-align: left;
                margin-top: 5px;
            }
        }
    </style>
</head>
<body>
    <div class="email-container">
        <!-- Header -->
        <div class="header">
            <h1>🏨 RoomBook</h1>
            <p>Room Booking Confirmation</p>
            <div class="success-badge">
                ✓ Booking Confirmed
            </div>
        </div>
        
        <!-- Content -->
        <div class="content">
            <h2>Hello {{ $booking->first_name }} {{ $booking->middle_name ? $booking->middle_name . ' ' : '' }}{{ $booking->last_name }},</h2>
            <p>Thank you for choosing our service! Your booking has been successfully confirmed.</p>
            
            <!-- Booking Details -->
            <div class="booking-details">
                <div class="section-title">📋 Booking Information</div>
                
                <div class="info-grid">
                    <!-- Guest Information -->
                    <div>
                        <h4 style="color: #667eea; margin-bottom: 10px;">👤 Guest Information</h4>
                        <div class="info-item">
                            <span class="info-label">Full Name:</span>
                            <span class="info-value">{{ $booking->first_name }} {{ $booking->middle_name ? $booking->middle_name . ' ' : '' }}{{ $booking->last_name }}</span>
                        </div>
                        <div class="info-item">
                            <span class="info-label">Country:</span>
                            <span class="info-value">{{ $booking->country ?? 'Not specified' }}</span>
                        </div>
                        <div class="info-item">
                            <span class="info-label">Phone:</span>
                            <span class="info-value">{{ $booking->phone ?? 'Not specified' }}</span>
                        </div>
                        <div class="info-item">
                            <span class="info-label">Email:</span>
                            <span class="info-value">{{ $booking->email }}</span>
                        </div>
                        <div class="info-item">
                            <span class="info-label">Payment Slip:</span>
                            <div class="info-value">
                                @if($booking->payment_slip)
                                    <div style="margin-top: 10px;">
                                        <p style="margin-bottom: 8px; color: #28a745; font-weight: bold;">
                                            ✅ Payment slip received and confirmed
                                        </p>
                                        <img src="{{ asset('storage/' . $booking->payment_slip) }}" 
                                             alt="Payment Slip" 
                                             style="max-width: 100%; max-height: 300px; border: 2px solid #ddd; border-radius: 8px; display: block;">
                                    </div>
                                @else
                                    <span style="color: #dc3545;">❌ Payment slip not received</span>
                                @endif
                            </div>
                        </div>
                    </div>
                    
                    <!-- Booking Details -->
                    <div>
                        <h4 style="color: #667eea; margin-bottom: 10px;">ℹ️ Booking Details</h4>
                        <div class="info-item">
                            <span class="info-label">Booking Number:</span>
                            <span class="info-value booking-number">#{{ str_pad($booking->id, 6, '0', STR_PAD_LEFT) }}</span>
                        </div>
                        <div class="info-item">
                            <span class="info-label">Number of Guests:</span>
                            <span class="info-value">{{ $booking->guest_count }} {{ $booking->guest_count == 1 ? 'person' : 'people' }}</span>
                        </div>
                        <div class="info-item">
                            <span class="info-label">Booking Date:</span>
                            <span class="info-value">{{ $booking->created_at->format('d/m/Y H:i') }}</span>
                        </div>
                        <div class="info-item">
                            <span class="info-label">Status:</span>
                            <span class="info-value"><span class="status-badge">Confirmed</span></span>
                        </div>
                    </div>
                </div>
                
                @if($booking->guests && $booking->guests->count() > 0)
                <!-- Guest List -->
                <div style="margin-top: 20px;">
                    <h4 style="color: #667eea; margin-bottom: 10px;">👥 Guest List</h4>
                    <div class="guest-list">
                        @foreach($booking->guests as $index => $guest)
                        <div class="guest-item">
                            <strong>{{ $index + 1 }}.</strong> {{ $guest->first_name }} {{ $guest->middle_name ? $guest->middle_name . ' ' : '' }}{{ $guest->last_name }}
                        </div>
                        @endforeach
                    </div>
                </div>
                @endif
            </div>
            
            <!-- Footer Note -->
            <div class="footer-note">
                <p><strong>📧 Email Confirmation:</strong> This email serves as your booking confirmation.</p>
                <p><strong>💡 Important:</strong> Please keep this email as proof of your booking.</p>
                <p><strong>📞 Need Help?</strong> Contact us if you have any questions about your reservation.</p>
            </div>
        </div>
        
        <!-- Company Footer -->
        <div class="company-footer">
            <p><strong>RoomBook Hotel</strong></p>
            <p>Thank you for choosing our service!</p>
            <p style="font-size: 12px; margin-top: 10px;">
                This is an automated email. Please do not reply to this message.
            </p>
        </div>
    </div>
</body>
</html>
