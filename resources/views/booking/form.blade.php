<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="Content-Language" content="en">
    <meta name="language" content="English">
    <title>Room Booking - Grand Prince Osaka</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css" rel="stylesheet">
    <style>
        .booking-container {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            padding: 2rem 0;
        }

        .booking-card {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            border-radius: 20px;
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.1);
            border: 1px solid rgba(255, 255, 255, 0.2);
        }

        .booking-title {
            background: linear-gradient(135deg, #667eea, #764ba2);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            font-weight: 700;
            font-size: 2.5rem;
            text-align: center;
            margin-bottom: 2rem;
        }

        .form-floating {
            position: relative;
        }

        .form-floating>.form-control,
        .form-floating>.form-select {
            height: calc(3.5rem + 2px);
            padding: 1rem 0.75rem;
            border: 2px solid #e9ecef;
            border-radius: 12px;
            transition: all 0.3s ease;
            background: rgba(255, 255, 255, 0.8);
        }

        .form-floating>.form-control:focus,
        .form-floating>.form-select:focus {
            border-color: #667eea;
            box-shadow: 0 0 0 0.25rem rgba(102, 126, 234, 0.25);
            background: rgba(255, 255, 255, 1);
        }

        .form-floating>label {
            padding: 1rem 0.75rem;
            color: #6c757d;
            font-weight: 500;
        }

        .input-icon {
            position: absolute;
            right: 15px;
            top: 50%;
            transform: translateY(-50%);
            color: #667eea;
            z-index: 10;
        }

        .guest-section {
            background: linear-gradient(135deg, rgba(102, 126, 234, 0.1), rgba(118, 75, 162, 0.1));
            border-radius: 15px;
            padding: 1.5rem;
            margin: 1rem 0;
            border: 1px solid rgba(102, 126, 234, 0.2);
        }

        .guest-section-title {
            color: #667eea;
            font-weight: 600;
            margin-bottom: 1rem;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .btn-booking {
            background: linear-gradient(135deg, #667eea, #764ba2);
            border: none;
            border-radius: 12px;
            padding: 1rem 2rem;
            font-weight: 600;
            font-size: 1.1rem;
            color: white;
            transition: all 0.3s ease;
            box-shadow: 0 4px 15px rgba(102, 126, 234, 0.4);
            width: 100%;
        }

        .btn-booking:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(102, 126, 234, 0.6);
            background: linear-gradient(135deg, #764ba2, #667eea);
        }

        .alert-danger {
            background: linear-gradient(135deg, rgba(220, 53, 69, 0.1), rgba(220, 53, 69, 0.05));
            border: 1px solid rgba(220, 53, 69, 0.3);
            border-radius: 12px;
            color: #dc3545;
        }

        .floating-elements {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            overflow: hidden;
            pointer-events: none;
        }

        .floating-elements::before,
        .floating-elements::after {
            content: '';
            position: absolute;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.1);
            animation: float 6s ease-in-out infinite;
        }

        .floating-elements::before {
            width: 100px;
            height: 100px;
            top: 20%;
            left: 10%;
            animation-delay: 0s;
        }

        .floating-elements::after {
            width: 150px;
            height: 150px;
            top: 60%;
            right: 10%;
            animation-delay: 3s;
        }

        @keyframes float {

            0%,
            100% {
                transform: translateY(0px);
            }

            50% {
                transform: translateY(-20px);
            }
        }

        /* Toast Styles */
        .toast-container {
            position: fixed;
            top: 20px;
            right: 20px;
            z-index: 9999;
        }

        .toast {
            background: linear-gradient(135deg, #dc3545, #c82333);
            color: white;
            border: none;
            border-radius: 12px;
            box-shadow: 0 4px 15px rgba(220, 53, 69, 0.4);
        }

        .guest-name-field {
            display: none;
        }

        .guest-name-field.show {
            display: block;
        }

        @media (max-width: 768px) {
            .booking-title {
                font-size: 2rem;
            }

            .booking-container {
                padding: 1rem 0;
            }
        }

        .loading-overlay {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.5);
            display: none;
            justify-content: center;
            align-items: center;
            z-index: 9999;
        }

        .loading-overlay.show {
            display: flex;
        }

        .loading-spinner {
            border: 8px solid rgba(255, 255, 255, 0.1);
            border-top: 8px solid #667eea;
            border-radius: 50%;
            width: 60px;
            height: 60px;
            animation: spin 2s linear infinite;
        }

        @keyframes spin {
            0% {
                transform: rotate(0deg);
            }

            100% {
                transform: rotate(360deg);
            }
        }
    </style>

    <div class="booking-container position-relative">
        <div class="floating-elements"></div>
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-8 col-xl-7">
                    <div class="booking-card p-5">
                        <h1 class="booking-title">🏨 Grand Prince Osaka Booking <br> 18-19 December</h1>

                        @if ($errors->any())
                            <div class="alert alert-danger mb-4">
                                <div class="d-flex align-items-center mb-2">
                                    <i class="fas fa-exclamation-triangle me-2"></i>
                                    <strong>Please check the following information:</strong>
                                </div>
                                <ul class="mb-0 ps-4">
                                    @foreach ($errors->all() as $e)
                                        <li>{{ $e }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif

                        <form id="bookingForm" method="POST" action="{{ route('booking.store') }}" enctype="multipart/form-data" novalidate>
                            @csrf
                            <div class="row g-4">
                                <!-- Personal Information Section -->
                                <div class="col-12">
                                    <h5 class="text-muted mb-3 d-flex align-items-center">
                                        <i class="fas fa-user me-2 text-primary"></i>
                                        Personal Information
                                    </h5>
                                </div>

                                <div class="col-md-4">
                                    <div class="form-floating position-relative">
                                        <input class="form-control" name="first_name" id="first_name" required
                                            value="{{ old('first_name') }}" placeholder="First Name">
                                        <label for="first_name">First Name *</label>
                                        <i class="fas fa-user input-icon"></i>
                                    </div>
                                </div>

                                <div class="col-md-4">
                                    <div class="form-floating position-relative">
                                        <input class="form-control" name="middle_name" id="middle_name"
                                            value="{{ old('middle_name') }}" placeholder="Middle Name">
                                        <label for="middle_name">Middle Name</label>
                                        <i class="fas fa-user input-icon"></i>
                                    </div>
                                </div>

                                <div class="col-md-4">
                                    <div class="form-floating position-relative">
                                        <input class="form-control" name="last_name" id="last_name" required
                                            value="{{ old('last_name') }}" placeholder="Last Name">
                                        <label for="last_name">Last Name *</label>
                                        <i class="fas fa-user input-icon"></i>
                                    </div>
                                </div>

                                <div class="col-12">
                                    <div class="position-relative">
                                        <label for="country" class="form-label">Country <span class="text-danger">*</span></label>
                                        <select class="form-control" name="country" id="country" required>
                                            <option value="">Select Country</option>
                                            <option value="Thailand" {{ old('country') == 'Thailand' ? 'selected' : '' }}>Thailand</option>
                                            <option value="Japan" {{ old('country') == 'Japan' ? 'selected' : '' }}>Japan</option>
                                            <option value="South Korea" {{ old('country') == 'South Korea' ? 'selected' : '' }}>South Korea</option>
                                            <option value="China" {{ old('country') == 'China' ? 'selected' : '' }}>China</option>
                                            <option value="Singapore" {{ old('country') == 'Singapore' ? 'selected' : '' }}>Singapore</option>
                                            <option value="Malaysia" {{ old('country') == 'Malaysia' ? 'selected' : '' }}>Malaysia</option>
                                            <option value="Indonesia" {{ old('country') == 'Indonesia' ? 'selected' : '' }}>Indonesia</option>
                                            <option value="Philippines" {{ old('country') == 'Philippines' ? 'selected' : '' }}>Philippines</option>
                                            <option value="Vietnam" {{ old('country') == 'Vietnam' ? 'selected' : '' }}>Vietnam</option>
                                            <option value="India" {{ old('country') == 'India' ? 'selected' : '' }}>India</option>
                                            <option value="United States" {{ old('country') == 'United States' ? 'selected' : '' }}>United States</option>
                                            <option value="United Kingdom" {{ old('country') == 'United Kingdom' ? 'selected' : '' }}>United Kingdom</option>
                                            <option value="Australia" {{ old('country') == 'Australia' ? 'selected' : '' }}>Australia</option>
                                            <option value="Canada" {{ old('country') == 'Canada' ? 'selected' : '' }}>Canada</option>
                                            <option value="Germany" {{ old('country') == 'Germany' ? 'selected' : '' }}>Germany</option>
                                            <option value="France" {{ old('country') == 'France' ? 'selected' : '' }}>France</option>
                                            <option value="Other" {{ old('country') == 'Other' ? 'selected' : '' }}>Other</option>
                                        </select>
                                        <i class="fas fa-globe input-icon"></i>
                                    </div>
                                </div>

                                <!-- Contact Information Section -->
                                <div class="col-12 mt-5">
                                    <h5 class="text-muted mb-3 d-flex align-items-center">
                                        <i class="fas fa-address-book me-2 text-primary"></i>
                                        Contact Information
                                    </h5>
                                </div>

                                <div class="col-md-6">
                                    <div class="form-floating position-relative">
                                        <input class="form-control" name="phone" id="phone" required
                                            value="{{ old('phone') }}" placeholder="Phone Number">
                                        <label for="phone">Phone Number *</label>
                                        <i class="fas fa-phone input-icon"></i>
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <div class="form-floating position-relative">
                                        <input type="email" class="form-control" name="email" id="email" required
                                            value="{{ old('email') }}" placeholder="Email">
                                        <label for="email">Email (for confirmation) *</label>
                                        <i class="fas fa-envelope input-icon"></i>
                                    </div>
                                </div>

                                <!-- Payment Information Section -->
                                <div class="col-12 mt-5">
                                    <h5 class="text-muted mb-3 d-flex align-items-center">
                                        <i class="fas fa-credit-card me-2 text-primary"></i>
                                        Payment Information
                                    </h5>
                                </div>

                                <div class="col-12">
                                    <div class="position-relative" lang="en">
                                        <label for="payment_slip" class="form-label fw-bold" lang="en">
                                            <i class="fas fa-receipt me-2 text-primary"></i>
                                            Payment Slip (Bank Transfer Receipt) *
                                        </label>
                                        
                                        <!-- Hidden file input -->
                                        <input type="file" id="payment_slip" name="payment_slip" 
                                               accept="image/jpeg,image/jpg,image/png" 
                                               style="display: none;" 
                                               required>
                                        
                                        <!-- Custom upload button -->
                                        <div class="d-flex align-items-center gap-3">
                                            <button type="button" class="btn btn-primary" id="uploadBtn">
                                                <i class="fas fa-upload me-2"></i>Choose File
                                            </button>
                                            <span id="fileName" class="text-muted">No file selected</span>
                                        </div>
                                        
                                        <!-- File preview -->
                                        <div id="filePreview" class="mt-3" style="display: none;">
                                            <img id="previewImage" src="" alt="Payment Slip Preview" class="img-thumbnail" style="max-width: 200px; max-height: 200px;">
                                        </div>
                                        
                                        <div class="form-text mt-2" lang="en">
                                            <i class="fas fa-info-circle text-primary me-1"></i>
                                            Please upload your bank transfer receipt or payment slip (JPG, PNG format only)
                                        </div>
                                    </div>
                                </div>

                                <!-- Booking Details Section -->
                                <div class="col-12 mt-5">
                                    <h5 class="text-muted mb-3 d-flex align-items-center">
                                        <i class="fas fa-bed me-2 text-primary"></i>
                                        Booking Details
                                    </h5>
                                </div>

                                <div class="col-12">
                                    <div class="position-relative">
                                        <label for="guest_count" class="form-label">Number of Guests</label>
                                        <select class="form-select" name="guest_count" id="guest_count"
                                            onchange="toggleGuestFields()">
                                            <option value="">Select Number of Guests</option>
                                            <option value="1" {{ old('guest_count') == '1' ? 'selected' : '' }}>1
                                                Guest</option>
                                            <option value="2" {{ old('guest_count') == '2' ? 'selected' : '' }}>2
                                                Guests</option>
                                                <option value="3" {{ old('guest_count') == '3' ? 'selected' : '' }}>3
                                                    Guests</option>
                                        </select>
                                        <i class="fas fa-users input-icon"></i>
                                    </div>
                                </div>

                                <!-- Guest Names Section -->
                                <div class="col-12" id="guestNamesSection" style="display: none;">
                                    <div class="guest-section">
                                        <div class="guest-section-title">
                                            <i class="fas fa-user-friends"></i>
                                            Additional Guest Names (Optional)
                                        </div>
                                        <div class="row g-3">
                                            <div class="col-12 guest-name-field" id="guest1Field">
                                                <div class="row g-2">
                                                    <div class="col-md-4">
                                                        <div class="form-floating">
                                                            <input class="form-control" name="guest_first_names[]" id="guest1_first"
                                                                placeholder="Guest 1 First Name" value="{{ old('guest_first_names.0') }}">
                                                            <label for="guest1_first">Guest 1 First Name</label>
                                                        </div>
                                                    </div>
                                                    <div class="col-md-4">
                                                        <div class="form-floating">
                                                            <input class="form-control" name="guest_middle_names[]" id="guest1_middle"
                                                                placeholder="Guest 1 Middle Name" value="{{ old('guest_middle_names.0') }}">
                                                            <label for="guest1_middle">Guest 1 Middle Name</label>
                                                        </div>
                                                    </div>
                                                    <div class="col-md-4">
                                                        <div class="form-floating">
                                                            <input class="form-control" name="guest_last_names[]" id="guest1_last"
                                                                placeholder="Guest 1 Last Name" value="{{ old('guest_last_names.0') }}">
                                                            <label for="guest1_last">Guest 1 Last Name</label>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-12 guest-name-field" id="guest2Field">
                                                <div class="row g-2">
                                                    <div class="col-md-4">
                                                        <div class="form-floating">
                                                            <input class="form-control" name="guest_first_names[]" id="guest2_first"
                                                                placeholder="Guest 2 First Name" value="{{ old('guest_first_names.1') }}">
                                                            <label for="guest2_first">Guest 2 First Name</label>
                                                        </div>
                                                    </div>
                                                    <div class="col-md-4">
                                                        <div class="form-floating">
                                                            <input class="form-control" name="guest_middle_names[]" id="guest2_middle"
                                                                placeholder="Guest 2 Middle Name" value="{{ old('guest_middle_names.1') }}">
                                                            <label for="guest2_middle">Guest 2 Middle Name</label>
                                                        </div>
                                                    </div>
                                                    <div class="col-md-4">
                                                        <div class="form-floating">
                                                            <input class="form-control" name="guest_last_names[]" id="guest2_last"
                                                                placeholder="Guest 2 Last Name" value="{{ old('guest_last_names.1') }}">
                                                            <label for="guest2_last">Guest 2 Last Name</label>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-12 guest-name-field" id="guest3Field">
                                                <div class="row g-2">
                                                    <div class="col-md-4">
                                                        <div class="form-floating">
                                                            <input class="form-control" name="guest_first_names[]" id="guest3_first"
                                                                placeholder="Guest 3 First Name" value="{{ old('guest_first_names.2') }}">
                                                            <label for="guest3_first">Guest 3 First Name</label>
                                                        </div>
                                                    </div>
                                                    <div class="col-md-4">
                                                        <div class="form-floating">
                                                            <input class="form-control" name="guest_middle_names[]" id="guest3_middle"
                                                                placeholder="Guest 3 Middle Name" value="{{ old('guest_middle_names.2') }}">
                                                            <label for="guest3_middle">Guest 3 Middle Name</label>
                                                        </div>
                                                    </div>
                                                    <div class="col-md-4">
                                                        <div class="form-floating">
                                                            <input class="form-control" name="guest_last_names[]" id="guest3_last"
                                                                placeholder="Guest 3 Last Name" value="{{ old('guest_last_names.2') }}">
                                                            <label for="guest3_last">Guest 3 Last Name</label>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="col-12 mt-4">
                                    <button type="submit" class="btn btn-booking">
                                        <i class="fas fa-check-circle me-2"></i>
                                        Confirm Booking
                                    </button>
                                </div>
                            </div>
                        </form>

                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Loading Overlay -->
    <div class="loading-overlay" id="loadingOverlay">
        <div class="loading-spinner"></div>
    </div>

    <!-- Toast Container -->
    <div class="toast-container">
        <div class="toast" id="validationToast" role="alert" aria-live="assertive" aria-atomic="true">
            <div class="toast-header">
                <i class="fas fa-exclamation-triangle text-danger me-2"></i>
                <strong class="me-auto">Validation Error</strong>
                <button type="button" class="btn-close" onclick="closeToast()" aria-label="Close">×</button>
            </div>
            <div class="toast-body" id="toastMessage">
                Please fill in all required fields.
            </div>
        </div>
    </div>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>
    <script>
        function toggleGuestFields() {
            const guestCount = document.getElementById('guest_count').value;
            const guestSection = document.getElementById('guestNamesSection');
            const guest1Field = document.getElementById('guest1Field');
            const guest2Field = document.getElementById('guest2Field');
            const guest3Field = document.getElementById('guest3Field');
            const guest1FirstInput = document.getElementById('guest1_first');
            const guest1LastInput = document.getElementById('guest1_last');
            const guest2FirstInput = document.getElementById('guest2_first');
            const guest2LastInput = document.getElementById('guest2_last');
            const guest3FirstInput = document.getElementById('guest3_first');
            const guest3LastInput = document.getElementById('guest3_last');

            // Hide all fields first
            guest1Field.classList.remove('show');
            guest2Field.classList.remove('show');
            guest3Field.classList.remove('show');
            guest1FirstInput.required = false;
            guest1LastInput.required = false;
            guest2FirstInput.required = false;
            guest2LastInput.required = false;
            guest3FirstInput.required = false;
            guest3LastInput.required = false;

            if (guestCount === '1') {
                guestSection.style.display = 'block';
                guest1Field.classList.add('show');
                guest1FirstInput.required = true;
                guest1LastInput.required = true;
            } else if (guestCount === '2') {
                guestSection.style.display = 'block';
                guest1Field.classList.add('show');
                guest2Field.classList.add('show');
                guest1FirstInput.required = true;
                guest1LastInput.required = true;
                guest2FirstInput.required = true;
                guest2LastInput.required = true;
            } else if (guestCount === '3') {
                guestSection.style.display = 'block';
                guest1Field.classList.add('show');
                guest2Field.classList.add('show');
                guest3Field.classList.add('show');
                guest1FirstInput.required = true;
                guest1LastInput.required = true;
                guest2FirstInput.required = true;
                guest2LastInput.required = true;
                guest3FirstInput.required = true;
                guest3LastInput.required = true;
            } else {
                guestSection.style.display = 'none';
            }
        }

        function closeToast() {
            const toastElement = document.getElementById('validationToast');
            if (toastElement) {
                toastElement.classList.remove('show');
                setTimeout(() => {
                    toastElement.style.display = 'none';
                }, 300);
            }
        }

        function showLoading() {
            const loadingOverlay = document.getElementById('loadingOverlay');
            if (loadingOverlay) {
                loadingOverlay.classList.add('show');
            }
        }

        function hideLoading() {
            const loadingOverlay = document.getElementById('loadingOverlay');
            if (loadingOverlay) {
                loadingOverlay.classList.remove('show');
            }
        }

        function showToast(message) {
            const toastElement = document.getElementById('validationToast');
            const toastMessage = document.getElementById('toastMessage');
            toastMessage.textContent = message;

            // Show toast with vanilla JavaScript
            toastElement.style.display = 'block';
            toastElement.classList.add('show');
            
            // Auto hide after 5 seconds
            setTimeout(() => {
                toastElement.classList.remove('show');
                setTimeout(() => {
                    toastElement.style.display = 'none';
                }, 300);
            }, 5000);
        }

        document.getElementById('bookingForm').addEventListener('submit', function(e) {
            const requiredFields = [{
                    id: 'first_name',
                    name: 'First Name'
                },
                {
                    id: 'last_name',
                    name: 'Last Name'
                },
                {
                    id: 'country',
                    name: 'Country'
                },
                {
                    id: 'phone',
                    name: 'Phone Number'
                },
                {
                    id: 'email',
                    name: 'Email'
                }
            ];

            let missingFields = [];

            requiredFields.forEach(field => {
                const element = document.getElementById(field.id);
                if (!element.value.trim()) {
                    missingFields.push(field.name);
                }
            });

            // Check payment slip file upload
            const paymentSlipInput = document.getElementById('payment_slip');
            if (!paymentSlipInput.files || paymentSlipInput.files.length === 0) {
                missingFields.push('Payment Slip');
            } else {
                // Validate file type
                const file = paymentSlipInput.files[0];
                const allowedTypes = ['image/jpeg', 'image/jpg', 'image/png'];
                if (!allowedTypes.includes(file.type)) {
                    missingFields.push('Payment Slip (Invalid file type - please use JPG or PNG)');
                }
            }

            // Check guest names if guest_count is selected
            const guestCount = document.getElementById('guest_count').value;
            if (guestCount === '1') {
                const guest1First = document.getElementById('guest1_first');
                const guest1Last = document.getElementById('guest1_last');
                if (!guest1First.value.trim()) {
                    missingFields.push('Guest 1 First Name');
                }
                if (!guest1Last.value.trim()) {
                    missingFields.push('Guest 1 Last Name');
                }
            } else if (guestCount === '2') {
                const guest1First = document.getElementById('guest1_first');
                const guest1Last = document.getElementById('guest1_last');
                const guest2First = document.getElementById('guest2_first');
                const guest2Last = document.getElementById('guest2_last');
                if (!guest1First.value.trim()) {
                    missingFields.push('Guest 1 First Name');
                }
                if (!guest1Last.value.trim()) {
                    missingFields.push('Guest 1 Last Name');
                }
                if (!guest2First.value.trim()) {
                    missingFields.push('Guest 2 First Name');
                }
                if (!guest2Last.value.trim()) {
                    missingFields.push('Guest 2 Last Name');
                }
            } else if (guestCount === '3') {
                const guest1First = document.getElementById('guest1_first');
                const guest1Last = document.getElementById('guest1_last');
                const guest2First = document.getElementById('guest2_first');
                const guest2Last = document.getElementById('guest2_last');
                const guest3First = document.getElementById('guest3_first');
                const guest3Last = document.getElementById('guest3_last');
                if (!guest1First.value.trim()) {
                    missingFields.push('Guest 1 First Name');
                }
                if (!guest1Last.value.trim()) {
                    missingFields.push('Guest 1 Last Name');
                }
                if (!guest2First.value.trim()) {
                    missingFields.push('Guest 2 First Name');
                }
                if (!guest2Last.value.trim()) {
                    missingFields.push('Guest 2 Last Name');
                }
                if (!guest3First.value.trim()) {
                    missingFields.push('Guest 3 First Name');
                }
                if (!guest3Last.value.trim()) {
                    missingFields.push('Guest 3 Last Name');
                }
            }

            if (missingFields.length > 0) {
                e.preventDefault();
                const message = `Please fill in the following required fields: ${missingFields.join(', ')}`;
                showToast(message);
            } else {
                showLoading();
            }
        });

        // Initialize guest fields on page load
        document.addEventListener('DOMContentLoaded', function() {
            toggleGuestFields();
            
            // File input handlers
            const uploadBtn = document.getElementById('uploadBtn');
            const paymentSlipInput = document.getElementById('payment_slip');
            const fileName = document.getElementById('fileName');
            let fileDialogOpen = false;

            // Handle button click to trigger file input
            uploadBtn.addEventListener('click', function(e) {
                e.preventDefault();
                e.stopPropagation();
                if (!fileDialogOpen) {
                    fileDialogOpen = true;
                    paymentSlipInput.click();
                }
            });

            // Handle file input change
            paymentSlipInput.addEventListener('change', function(e) {
                e.stopPropagation();
                const file = e.target.files[0];
                
                if (file) {
                    // Update file name display
                    fileName.textContent = file.name;
                    fileName.classList.remove('text-muted');
                    fileName.classList.add('text-success');
                    
                    // Update button text and style
                    uploadBtn.innerHTML = '<i class="fas fa-check me-2"></i>File Selected';
                    uploadBtn.classList.remove('btn-primary');
                    uploadBtn.classList.add('btn-success');
                } else {
                    // Reset to default state
                    fileName.textContent = 'No file selected';
                    fileName.classList.remove('text-success');
                    fileName.classList.add('text-muted');
                    
                    uploadBtn.innerHTML = '<i class="fas fa-upload me-2"></i>Choose File';
                    uploadBtn.classList.remove('btn-success');
                    uploadBtn.classList.add('btn-primary');
                }
                fileDialogOpen = false;
            });
        });
    </script>
</body>
</html>
