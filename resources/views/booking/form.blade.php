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
                                    <div class="form-floating position-relative">
                                        <select class="form-select" name="country" id="country" required>
                                            <option value="">Select Country</option>
                                            <option value="Afghanistan"
                                                {{ old('country') == 'Afghanistan' ? 'selected' : '' }}>Afghanistan</option>
                                            <option value="Åland Islands"
                                                {{ old('country') == 'Åland Islands' ? 'selected' : '' }}>Åland Islands
                                            </option>
                                            <option value="Albania" {{ old('country') == 'Albania' ? 'selected' : '' }}>
                                                Albania</option>
                                            <option value="Algeria" {{ old('country') == 'Algeria' ? 'selected' : '' }}>
                                                Algeria</option>
                                            <option value="American Samoa"
                                                {{ old('country') == 'American Samoa' ? 'selected' : '' }}>American Samoa
                                            </option>
                                            <option value="Andorra" {{ old('country') == 'Andorra' ? 'selected' : '' }}>
                                                Andorra</option>
                                            <option value="Angola" {{ old('country') == 'Angola' ? 'selected' : '' }}>
                                                Angola</option>
                                            <option value="Anguilla" {{ old('country') == 'Anguilla' ? 'selected' : '' }}>
                                                Anguilla</option>
                                            <option value="Antarctica"
                                                {{ old('country') == 'Antarctica' ? 'selected' : '' }}>Antarctica</option>
                                            <option value="Antigua and Barbuda"
                                                {{ old('country') == 'Antigua and Barbuda' ? 'selected' : '' }}>Antigua and
                                                Barbuda</option>
                                            <option value="Argentina"
                                                {{ old('country') == 'Argentina' ? 'selected' : '' }}>Argentina</option>
                                            <option value="Armenia" {{ old('country') == 'Armenia' ? 'selected' : '' }}>
                                                Armenia</option>
                                            <option value="Aruba" {{ old('country') == 'Aruba' ? 'selected' : '' }}>Aruba
                                            </option>
                                            <option value="Australia"
                                                {{ old('country') == 'Australia' ? 'selected' : '' }}>Australia</option>
                                            <option value="Austria" {{ old('country') == 'Austria' ? 'selected' : '' }}>
                                                Austria</option>
                                            <option value="Azerbaijan"
                                                {{ old('country') == 'Azerbaijan' ? 'selected' : '' }}>Azerbaijan</option>
                                            <option value="Bahamas" {{ old('country') == 'Bahamas' ? 'selected' : '' }}>
                                                Bahamas</option>
                                            <option value="Bahrain" {{ old('country') == 'Bahrain' ? 'selected' : '' }}>
                                                Bahrain</option>
                                            <option value="Bangladesh"
                                                {{ old('country') == 'Bangladesh' ? 'selected' : '' }}>Bangladesh</option>
                                            <option value="Barbados" {{ old('country') == 'Barbados' ? 'selected' : '' }}>
                                                Barbados</option>
                                            <option value="Belarus" {{ old('country') == 'Belarus' ? 'selected' : '' }}>
                                                Belarus</option>
                                            <option value="Belgium" {{ old('country') == 'Belgium' ? 'selected' : '' }}>
                                                Belgium</option>
                                            <option value="Belize" {{ old('country') == 'Belize' ? 'selected' : '' }}>
                                                Belize</option>
                                            <option value="Benin" {{ old('country') == 'Benin' ? 'selected' : '' }}>Benin
                                            </option>
                                            <option value="Bermuda" {{ old('country') == 'Bermuda' ? 'selected' : '' }}>
                                                Bermuda</option>
                                            <option value="Bhutan" {{ old('country') == 'Bhutan' ? 'selected' : '' }}>
                                                Bhutan</option>
                                            <option value="Bolivia" {{ old('country') == 'Bolivia' ? 'selected' : '' }}>
                                                Bolivia</option>
                                            <option value="Bosnia and Herzegovina"
                                                {{ old('country') == 'Bosnia and Herzegovina' ? 'selected' : '' }}>Bosnia
                                                and Herzegovina</option>
                                            <option value="Botswana" {{ old('country') == 'Botswana' ? 'selected' : '' }}>
                                                Botswana</option>
                                            <option value="Bouvet Island"
                                                {{ old('country') == 'Bouvet Island' ? 'selected' : '' }}>Bouvet Island
                                            </option>
                                            <option value="Brazil" {{ old('country') == 'Brazil' ? 'selected' : '' }}>
                                                Brazil</option>
                                            <option value="British Indian Ocean Territory"
                                                {{ old('country') == 'British Indian Ocean Territory' ? 'selected' : '' }}>
                                                British Indian Ocean Territory</option>
                                            <option value="Brunei Darussalam"
                                                {{ old('country') == 'Brunei Darussalam' ? 'selected' : '' }}>Brunei
                                                Darussalam</option>
                                            <option value="Bulgaria" {{ old('country') == 'Bulgaria' ? 'selected' : '' }}>
                                                Bulgaria</option>
                                            <option value="Burkina Faso"
                                                {{ old('country') == 'Burkina Faso' ? 'selected' : '' }}>Burkina Faso
                                            </option>
                                            <option value="Burundi" {{ old('country') == 'Burundi' ? 'selected' : '' }}>
                                                Burundi</option>
                                            <option value="Cambodia" {{ old('country') == 'Cambodia' ? 'selected' : '' }}>
                                                Cambodia</option>
                                            <option value="Cameroon" {{ old('country') == 'Cameroon' ? 'selected' : '' }}>
                                                Cameroon</option>
                                            <option value="Canada" {{ old('country') == 'Canada' ? 'selected' : '' }}>
                                                Canada</option>
                                            <option value="Cape Verde"
                                                {{ old('country') == 'Cape Verde' ? 'selected' : '' }}>Cape Verde</option>
                                            <option value="Cayman Islands"
                                                {{ old('country') == 'Cayman Islands' ? 'selected' : '' }}>Cayman Islands
                                            </option>
                                            <option value="Central African Republic"
                                                {{ old('country') == 'Central African Republic' ? 'selected' : '' }}>
                                                Central African Republic</option>
                                            <option value="Chad" {{ old('country') == 'Chad' ? 'selected' : '' }}>Chad
                                            </option>
                                            <option value="Chile" {{ old('country') == 'Chile' ? 'selected' : '' }}>Chile
                                            </option>
                                            <option value="China" {{ old('country') == 'China' ? 'selected' : '' }}>China
                                            </option>
                                            <option value="Christmas Island"
                                                {{ old('country') == 'Christmas Island' ? 'selected' : '' }}>Christmas
                                                Island</option>
                                            <option value="Cocos (Keeling) Islands"
                                                {{ old('country') == 'Cocos (Keeling) Islands' ? 'selected' : '' }}>Cocos
                                                (Keeling) Islands</option>
                                            <option value="Colombia" {{ old('country') == 'Colombia' ? 'selected' : '' }}>
                                                Colombia</option>
                                            <option value="Comoros" {{ old('country') == 'Comoros' ? 'selected' : '' }}>
                                                Comoros</option>
                                            <option value="Congo" {{ old('country') == 'Congo' ? 'selected' : '' }}>Congo
                                            </option>
                                            <option value="Congo" {{ old('country') == 'Congo' ? 'selected' : '' }}>Congo
                                            </option>
                                            <option value="Cook Islands"
                                                {{ old('country') == 'Cook Islands' ? 'selected' : '' }}>Cook Islands
                                            </option>
                                            <option value="Costa Rica"
                                                {{ old('country') == 'Costa Rica' ? 'selected' : '' }}>Costa Rica</option>
                                            <option value="Cote dIvoire"
                                                {{ old('country') == 'Cote dIvoire' ? 'selected' : '' }}>Cote dIvoire
                                            </option>
                                            <option value="Croatia" {{ old('country') == 'Croatia' ? 'selected' : '' }}>
                                                Croatia</option>
                                            <option value="Cuba" {{ old('country') == 'Cuba' ? 'selected' : '' }}>Cuba
                                            </option>
                                            <option value="Curaçao" {{ old('country') == 'Curaçao' ? 'selected' : '' }}>
                                                Curaçao</option>
                                            <option value="Cyprus" {{ old('country') == 'Cyprus' ? 'selected' : '' }}>
                                                Cyprus</option>
                                            <option value="Czech Republic"
                                                {{ old('country') == 'Czech Republic' ? 'selected' : '' }}>Czech Republic
                                            </option>
                                            <option value="Denmark" {{ old('country') == 'Denmark' ? 'selected' : '' }}>
                                                Denmark</option>
                                            <option value="Djibouti" {{ old('country') == 'Djibouti' ? 'selected' : '' }}>
                                                Djibouti</option>
                                            <option value="Dominica" {{ old('country') == 'Dominica' ? 'selected' : '' }}>
                                                Dominica</option>
                                            <option value="Dominican Republic"
                                                {{ old('country') == 'Dominican Republic' ? 'selected' : '' }}>Dominican
                                                Republic</option>
                                            <option value="Ecuador" {{ old('country') == 'Ecuador' ? 'selected' : '' }}>
                                                Ecuador</option>
                                            <option value="Egypt" {{ old('country') == 'Egypt' ? 'selected' : '' }}>Egypt
                                            </option>
                                            <option value="El Salvador"
                                                {{ old('country') == 'El Salvador' ? 'selected' : '' }}>El Salvador
                                            </option>
                                            <option value="Equatorial Guinea"
                                                {{ old('country') == 'Equatorial Guinea' ? 'selected' : '' }}>Equatorial
                                                Guinea</option>
                                            <option value="Eritrea" {{ old('country') == 'Eritrea' ? 'selected' : '' }}>
                                                Eritrea</option>
                                            <option value="Estonia" {{ old('country') == 'Estonia' ? 'selected' : '' }}>
                                                Estonia</option>
                                            <option value="Ethiopia" {{ old('country') == 'Ethiopia' ? 'selected' : '' }}>
                                                Ethiopia</option>
                                            <option value="Falkland Islands (Malvinas)"
                                                {{ old('country') == 'Falkland Islands (Malvinas)' ? 'selected' : '' }}>
                                                Falkland Islands (Malvinas)</option>
                                            <option value="Faroe Islands"
                                                {{ old('country') == 'Faroe Islands' ? 'selected' : '' }}>Faroe Islands
                                            </option>
                                            <option value="Fiji" {{ old('country') == 'Fiji' ? 'selected' : '' }}>Fiji
                                            </option>
                                            <option value="Finland" {{ old('country') == 'Finland' ? 'selected' : '' }}>
                                                Finland</option>
                                            <option value="France" {{ old('country') == 'France' ? 'selected' : '' }}>
                                                France</option>
                                            <option value="French Guiana"
                                                {{ old('country') == 'French Guiana' ? 'selected' : '' }}>French Guiana
                                            </option>
                                            <option value="French Polynesia"
                                                {{ old('country') == 'French Polynesia' ? 'selected' : '' }}>French
                                                Polynesia</option>
                                            <option value="French Southern Territories"
                                                {{ old('country') == 'French Southern Territories' ? 'selected' : '' }}>
                                                French Southern Territories</option>
                                            <option value="Gabon" {{ old('country') == 'Gabon' ? 'selected' : '' }}>Gabon
                                            </option>
                                            <option value="Gambia" {{ old('country') == 'Gambia' ? 'selected' : '' }}>
                                                Gambia</option>
                                            <option value="Georgia" {{ old('country') == 'Georgia' ? 'selected' : '' }}>
                                                Georgia</option>
                                            <option value="Germany" {{ old('country') == 'Germany' ? 'selected' : '' }}>
                                                Germany</option>
                                            <option value="Ghana" {{ old('country') == 'Ghana' ? 'selected' : '' }}>Ghana
                                            </option>
                                            <option value="Gibraltar"
                                                {{ old('country') == 'Gibraltar' ? 'selected' : '' }}>Gibraltar</option>
                                            <option value="Greece" {{ old('country') == 'Greece' ? 'selected' : '' }}>
                                                Greece</option>
                                            <option value="Greenland"
                                                {{ old('country') == 'Greenland' ? 'selected' : '' }}>Greenland</option>
                                            <option value="Grenada" {{ old('country') == 'Grenada' ? 'selected' : '' }}>
                                                Grenada</option>
                                            <option value="Guadeloupe"
                                                {{ old('country') == 'Guadeloupe' ? 'selected' : '' }}>Guadeloupe</option>
                                            <option value="Guam" {{ old('country') == 'Guam' ? 'selected' : '' }}>Guam
                                            </option>
                                            <option value="Guatemala"
                                                {{ old('country') == 'Guatemala' ? 'selected' : '' }}>Guatemala</option>
                                            <option value="Guernsey" {{ old('country') == 'Guernsey' ? 'selected' : '' }}>
                                                Guernsey</option>
                                            <option value="Guinea" {{ old('country') == 'Guinea' ? 'selected' : '' }}>
                                                Guinea</option>
                                            <option value="Guinea-bissau"
                                                {{ old('country') == 'Guinea-bissau' ? 'selected' : '' }}>Guinea-bissau
                                            </option>
                                            <option value="Guyana" {{ old('country') == 'Guyana' ? 'selected' : '' }}>
                                                Guyana</option>
                                            <option value="Haiti" {{ old('country') == 'Haiti' ? 'selected' : '' }}>Haiti
                                            </option>
                                            <option value="Heard Island and Mcdonald Islands"
                                                {{ old('country') == 'Heard Island and Mcdonald Islands' ? 'selected' : '' }}>
                                                Heard Island and Mcdonald Islands</option>
                                            <option value="Holy See (Vatican City State)"
                                                {{ old('country') == 'Holy See (Vatican City State)' ? 'selected' : '' }}>
                                                Holy See (Vatican City State)</option>
                                            <option value="Honduras"
                                                {{ old('country') == 'Honduras' ? 'selected' : '' }}>Honduras</option>
                                            <option value="Hong Kong"
                                                {{ old('country') == 'Hong Kong' ? 'selected' : '' }}>Hong Kong</option>
                                            <option value="Hungary" {{ old('country') == 'Hungary' ? 'selected' : '' }}>
                                                Hungary</option>
                                            <option value="Iceland" {{ old('country') == 'Iceland' ? 'selected' : '' }}>
                                                Iceland</option>
                                            <option value="India" {{ old('country') == 'India' ? 'selected' : '' }}>
                                                India</option>
                                            <option value="Indonesia"
                                                {{ old('country') == 'Indonesia' ? 'selected' : '' }}>Indonesia</option>
                                            <option value="Iran" {{ old('country') == 'Iran' ? 'selected' : '' }}>Iran
                                            </option>
                                            <option value="Iraq" {{ old('country') == 'Iraq' ? 'selected' : '' }}>Iraq
                                            </option>
                                            <option value="Ireland" {{ old('country') == 'Ireland' ? 'selected' : '' }}>
                                                Ireland</option>
                                            <option value="Isle of Man"
                                                {{ old('country') == 'Isle of Man' ? 'selected' : '' }}>Isle of Man
                                            </option>
                                            <option value="Israel" {{ old('country') == 'Israel' ? 'selected' : '' }}>
                                                Israel</option>
                                            <option value="Italy" {{ old('country') == 'Italy' ? 'selected' : '' }}>
                                                Italy</option>
                                            <option value="Jamaica" {{ old('country') == 'Jamaica' ? 'selected' : '' }}>
                                                Jamaica</option>
                                            <option value="Japan" {{ old('country') == 'Japan' ? 'selected' : '' }}>
                                                Japan</option>
                                            <option value="Jersey" {{ old('country') == 'Jersey' ? 'selected' : '' }}>
                                                Jersey</option>
                                            <option value="Jordan" {{ old('country') == 'Jordan' ? 'selected' : '' }}>
                                                Jordan</option>
                                            <option value="Kazakhstan"
                                                {{ old('country') == 'Kazakhstan' ? 'selected' : '' }}>Kazakhstan</option>
                                            <option value="Kenya" {{ old('country') == 'Kenya' ? 'selected' : '' }}>
                                                Kenya</option>
                                            <option value="Kiribati"
                                                {{ old('country') == 'Kiribati' ? 'selected' : '' }}>Kiribati</option>
                                            <option value="North Korea"
                                                {{ old('country') == 'North Korea' ? 'selected' : '' }}>North Korea
                                            </option>
                                            <option value="South Korea"
                                                {{ old('country') == 'South Korea' ? 'selected' : '' }}>South Korea
                                            </option>
                                            <option value="Kosovo" {{ old('country') == 'Kosovo' ? 'selected' : '' }}>
                                                Kosovo</option>
                                            <option value="Kuwait" {{ old('country') == 'Kuwait' ? 'selected' : '' }}>
                                                Kuwait</option>
                                            <option value="Kyrgyzstan"
                                                {{ old('country') == 'Kyrgyzstan' ? 'selected' : '' }}>Kyrgyzstan</option>
                                            <option value="Laos" {{ old('country') == 'Laos' ? 'selected' : '' }}>Laos
                                            </option>
                                            <option value="Latvia" {{ old('country') == 'Latvia' ? 'selected' : '' }}>
                                                Latvia</option>
                                            <option value="Lebanon" {{ old('country') == 'Lebanon' ? 'selected' : '' }}>
                                                Lebanon</option>
                                            <option value="Lesotho" {{ old('country') == 'Lesotho' ? 'selected' : '' }}>
                                                Lesotho</option>
                                            <option value="Liberia" {{ old('country') == 'Liberia' ? 'selected' : '' }}>
                                                Liberia</option>
                                            <option value="Libyan Arab Jamahiriya"
                                                {{ old('country') == 'Libyan Arab Jamahiriya' ? 'selected' : '' }}>Libyan
                                                Arab Jamahiriya</option>
                                            <option value="Liechtenstein"
                                                {{ old('country') == 'Liechtenstein' ? 'selected' : '' }}>Liechtenstein
                                            </option>
                                            <option value="Lithuania"
                                                {{ old('country') == 'Lithuania' ? 'selected' : '' }}>Lithuania</option>
                                            <option value="Luxembourg"
                                                {{ old('country') == 'Luxembourg' ? 'selected' : '' }}>Luxembourg</option>
                                            <option value="Macao" {{ old('country') == 'Macao' ? 'selected' : '' }}>
                                                Macao</option>
                                            <option value="North Macedonia"
                                                {{ old('country') == 'North Macedonia' ? 'selected' : '' }}>North
                                                Macedonia</option>
                                            <option value="Madagascar"
                                                {{ old('country') == 'Madagascar' ? 'selected' : '' }}>Madagascar</option>
                                            <option value="Malawi" {{ old('country') == 'Malawi' ? 'selected' : '' }}>
                                                Malawi</option>
                                            <option value="Malaysia"
                                                {{ old('country') == 'Malaysia' ? 'selected' : '' }}>Malaysia</option>
                                            <option value="Maldives"
                                                {{ old('country') == 'Maldives' ? 'selected' : '' }}>Maldives</option>
                                            <option value="Mali" {{ old('country') == 'Mali' ? 'selected' : '' }}>Mali
                                            </option>
                                            <option value="Malta" {{ old('country') == 'Malta' ? 'selected' : '' }}>
                                                Malta</option>
                                            <option value="Marshall Islands"
                                                {{ old('country') == 'Marshall Islands' ? 'selected' : '' }}>Marshall
                                                Islands</option>
                                            <option value="Martinique"
                                                {{ old('country') == 'Martinique' ? 'selected' : '' }}>Martinique</option>
                                            <option value="Mauritania"
                                                {{ old('country') == 'Mauritania' ? 'selected' : '' }}>Mauritania</option>
                                            <option value="Mauritius"
                                                {{ old('country') == 'Mauritius' ? 'selected' : '' }}>Mauritius</option>
                                            <option value="Mayotte" {{ old('country') == 'Mayotte' ? 'selected' : '' }}>
                                                Mayotte</option>
                                            <option value="Mexico" {{ old('country') == 'Mexico' ? 'selected' : '' }}>
                                                Mexico</option>
                                            <option value="Micronesia"
                                                {{ old('country') == 'Micronesia' ? 'selected' : '' }}>Micronesia</option>
                                            <option value="Moldova" {{ old('country') == 'Moldova' ? 'selected' : '' }}>
                                                Moldova</option>
                                            <option value="Monaco" {{ old('country') == 'Monaco' ? 'selected' : '' }}>
                                                Monaco</option>
                                            <option value="Mongolia"
                                                {{ old('country') == 'Mongolia' ? 'selected' : '' }}>Mongolia</option>
                                            <option value="Montenegro"
                                                {{ old('country') == 'Montenegro' ? 'selected' : '' }}>Montenegro</option>
                                            <option value="Montserrat"
                                                {{ old('country') == 'Montserrat' ? 'selected' : '' }}>Montserrat</option>
                                            <option value="Morocco" {{ old('country') == 'Morocco' ? 'selected' : '' }}>
                                                Morocco</option>
                                            <option value="Mozambique"
                                                {{ old('country') == 'Mozambique' ? 'selected' : '' }}>Mozambique</option>
                                            <option value="Myanmar" {{ old('country') == 'Myanmar' ? 'selected' : '' }}>
                                                Myanmar</option>
                                            <option value="Namibia" {{ old('country') == 'Namibia' ? 'selected' : '' }}>
                                                Namibia</option>
                                            <option value="Nauru" {{ old('country') == 'Nauru' ? 'selected' : '' }}>
                                                Nauru</option>
                                            <option value="Nepal" {{ old('country') == 'Nepal' ? 'selected' : '' }}>
                                                Nepal</option>
                                            <option value="Netherlands"
                                                {{ old('country') == 'Netherlands' ? 'selected' : '' }}>Netherlands
                                            </option>
                                            <option value="New Caledonia"
                                                {{ old('country') == 'New Caledonia' ? 'selected' : '' }}>New Caledonia
                                            </option>
                                            <option value="New Zealand"
                                                {{ old('country') == 'New Zealand' ? 'selected' : '' }}>New Zealand
                                            </option>
                                            <option value="Nicaragua"
                                                {{ old('country') == 'Nicaragua' ? 'selected' : '' }}>Nicaragua</option>
                                            <option value="Niger" {{ old('country') == 'Niger' ? 'selected' : '' }}>
                                                Niger</option>
                                            <option value="Nigeria" {{ old('country') == 'Nigeria' ? 'selected' : '' }}>
                                                Nigeria</option>
                                            <option value="Niue" {{ old('country') == 'Niue' ? 'selected' : '' }}>Niue
                                            </option>
                                            <option value="Norfolk Island"
                                                {{ old('country') == 'Norfolk Island' ? 'selected' : '' }}>Norfolk Island
                                            </option>
                                            <option value="Northern Mariana Islands"
                                                {{ old('country') == 'Northern Mariana Islands' ? 'selected' : '' }}>
                                                Northern Mariana Islands</option>
                                            <option value="Norway" {{ old('country') == 'Norway' ? 'selected' : '' }}>
                                                Norway</option>
                                            <option value="Oman" {{ old('country') == 'Oman' ? 'selected' : '' }}>Oman
                                            </option>
                                            <option value="Pakistan"
                                                {{ old('country') == 'Pakistan' ? 'selected' : '' }}>Pakistan</option>
                                            <option value="Palau" {{ old('country') == 'Palau' ? 'selected' : '' }}>
                                                Palau</option>
                                            <option value="Palestinian Territory"
                                                {{ old('country') == 'Palestinian Territory' ? 'selected' : '' }}>
                                                Palestinian Territory</option>
                                            <option value="Panama" {{ old('country') == 'Panama' ? 'selected' : '' }}>
                                                Panama</option>
                                            <option value="Papua New Guinea"
                                                {{ old('country') == 'Papua New Guinea' ? 'selected' : '' }}>Papua New
                                                Guinea</option>
                                            <option value="Paraguay"
                                                {{ old('country') == 'Paraguay' ? 'selected' : '' }}>Paraguay</option>
                                            <option value="Peru" {{ old('country') == 'Peru' ? 'selected' : '' }}>Peru
                                            </option>
                                            <option value="Philippines"
                                                {{ old('country') == 'Philippines' ? 'selected' : '' }}>Philippines
                                            </option>
                                            <option value="Pitcairn"
                                                {{ old('country') == 'Pitcairn' ? 'selected' : '' }}>Pitcairn</option>
                                            <option value="Poland" {{ old('country') == 'Poland' ? 'selected' : '' }}>
                                                Poland</option>
                                            <option value="Portugal"
                                                {{ old('country') == 'Portugal' ? 'selected' : '' }}>Portugal</option>
                                            <option value="Puerto Rico"
                                                {{ old('country') == 'Puerto Rico' ? 'selected' : '' }}>Puerto Rico
                                            </option>
                                            <option value="Qatar" {{ old('country') == 'Qatar' ? 'selected' : '' }}>
                                                Qatar</option>
                                            <option value="Reunion" {{ old('country') == 'Reunion' ? 'selected' : '' }}>
                                                Reunion</option>
                                            <option value="Romania" {{ old('country') == 'Romania' ? 'selected' : '' }}>
                                                Romania</option>
                                            <option value="Russia" {{ old('country') == 'Russia' ? 'selected' : '' }}>
                                                Russia</option>
                                            <option value="Rwanda" {{ old('country') == 'Rwanda' ? 'selected' : '' }}>
                                                Rwanda</option>
                                            <option value="Saint Helena"
                                                {{ old('country') == 'Saint Helena' ? 'selected' : '' }}>Saint Helena
                                            </option>
                                            <option value="Saint Kitts and Nevis"
                                                {{ old('country') == 'Saint Kitts and Nevis' ? 'selected' : '' }}>Saint
                                                Kitts and Nevis</option>
                                            <option value="Saint Lucia"
                                                {{ old('country') == 'Saint Lucia' ? 'selected' : '' }}>Saint Lucia
                                            </option>
                                            <option value="Saint Pierre and Miquelon"
                                                {{ old('country') == 'Saint Pierre and Miquelon' ? 'selected' : '' }}>
                                                Saint Pierre and Miquelon</option>
                                            <option value="Saint Vincent and The Grenadines"
                                                {{ old('country') == 'Saint Vincent and The Grenadines' ? 'selected' : '' }}>
                                                Saint Vincent and The Grenadines</option>
                                            <option value="Samoa" {{ old('country') == 'Samoa' ? 'selected' : '' }}>
                                                Samoa</option>
                                            <option value="San Marino"
                                                {{ old('country') == 'San Marino' ? 'selected' : '' }}>San Marino</option>
                                            <option value="Sao Tome and Principe"
                                                {{ old('country') == 'Sao Tome and Principe' ? 'selected' : '' }}>Sao Tome
                                                and Principe</option>
                                            <option value="Saudi Arabia"
                                                {{ old('country') == 'Saudi Arabia' ? 'selected' : '' }}>Saudi Arabia
                                            </option>
                                            <option value="Senegal" {{ old('country') == 'Senegal' ? 'selected' : '' }}>
                                                Senegal</option>
                                            <option value="Serbia" {{ old('country') == 'Serbia' ? 'selected' : '' }}>
                                                Serbia</option>
                                            <option value="Seychelles"
                                                {{ old('country') == 'Seychelles' ? 'selected' : '' }}>Seychelles</option>
                                            <option value="Sierra Leone"
                                                {{ old('country') == 'Sierra Leone' ? 'selected' : '' }}>Sierra Leone
                                            </option>
                                            <option value="Singapore"
                                                {{ old('country') == 'Singapore' ? 'selected' : '' }}>Singapore</option>
                                            <option value="Slovakia"
                                                {{ old('country') == 'Slovakia' ? 'selected' : '' }}>Slovakia</option>
                                            <option value="Slovenia"
                                                {{ old('country') == 'Slovenia' ? 'selected' : '' }}>Slovenia</option>
                                            <option value="Solomon Islands"
                                                {{ old('country') == 'Solomon Islands' ? 'selected' : '' }}>Solomon
                                                Islands</option>
                                            <option value="Somalia" {{ old('country') == 'Somalia' ? 'selected' : '' }}>
                                                Somalia</option>
                                            <option value="South Africa"
                                                {{ old('country') == 'South Africa' ? 'selected' : '' }}>South Africa
                                            </option>
                                            <option value="South Georgia and The South Sandwich Islands"
                                                {{ old('country') == 'South Georgia and The South Sandwich Islands' ? 'selected' : '' }}>
                                                South Georgia and The South Sandwich Islands</option>
                                            <option value="South Sudan"
                                                {{ old('country') == 'South Sudan' ? 'selected' : '' }}>South Sudan
                                            </option>
                                            <option value="Spain" {{ old('country') == 'Spain' ? 'selected' : '' }}>
                                                Spain</option>
                                            <option value="Sri Lanka"
                                                {{ old('country') == 'Sri Lanka' ? 'selected' : '' }}>Sri Lanka</option>
                                            <option value="Sudan" {{ old('country') == 'Sudan' ? 'selected' : '' }}>
                                                Sudan</option>
                                            <option value="Suriname"
                                                {{ old('country') == 'Suriname' ? 'selected' : '' }}>Suriname</option>
                                            <option value="Svalbard and Jan Mayen"
                                                {{ old('country') == 'Svalbard and Jan Mayen' ? 'selected' : '' }}>
                                                Svalbard and Jan Mayen</option>
                                            <option value="Swaziland"
                                                {{ old('country') == 'Swaziland' ? 'selected' : '' }}>Swaziland</option>
                                            <option value="Sweden" {{ old('country') == 'Sweden' ? 'selected' : '' }}>
                                                Sweden</option>
                                            <option value="Switzerland"
                                                {{ old('country') == 'Switzerland' ? 'selected' : '' }}>Switzerland
                                            </option>
                                            <option value="Syria" {{ old('country') == 'Syria' ? 'selected' : '' }}>
                                                Syria</option>
                                            <option value="Taiwan" {{ old('country') == 'Taiwan' ? 'selected' : '' }}>
                                                Taiwan</option>
                                            <option value="Tajikistan"
                                                {{ old('country') == 'Tajikistan' ? 'selected' : '' }}>Tajikistan</option>
                                            <option value="Tanzania"
                                                {{ old('country') == 'Tanzania' ? 'selected' : '' }}>Tanzania</option>
                                            <option value="Thailand"
                                                {{ old('country') == 'Thailand' ? 'selected' : '' }}>Thailand</option>
                                            <option value="Timor-leste"
                                                {{ old('country') == 'Timor-leste' ? 'selected' : '' }}>Timor-leste
                                            </option>
                                            <option value="Togo" {{ old('country') == 'Togo' ? 'selected' : '' }}>Togo
                                            </option>
                                            <option value="Tokelau" {{ old('country') == 'Tokelau' ? 'selected' : '' }}>
                                                Tokelau</option>
                                            <option value="Tonga" {{ old('country') == 'Tonga' ? 'selected' : '' }}>
                                                Tonga</option>
                                            <option value="Trinidad and Tobago"
                                                {{ old('country') == 'Trinidad and Tobago' ? 'selected' : '' }}>Trinidad
                                                and Tobago</option>
                                            <option value="Tunisia" {{ old('country') == 'Tunisia' ? 'selected' : '' }}>
                                                Tunisia</option>
                                            <option value="Turkey" {{ old('country') == 'Turkey' ? 'selected' : '' }}>
                                                Turkey</option>
                                            <option value="Turkmenistan"
                                                {{ old('country') == 'Turkmenistan' ? 'selected' : '' }}>Turkmenistan
                                            </option>
                                            <option value="Turks and Caicos Islands"
                                                {{ old('country') == 'Turks and Caicos Islands' ? 'selected' : '' }}>Turks
                                                and Caicos Islands</option>
                                            <option value="Tuvalu" {{ old('country') == 'Tuvalu' ? 'selected' : '' }}>
                                                Tuvalu</option>
                                            <option value="Uganda" {{ old('country') == 'Uganda' ? 'selected' : '' }}>
                                                Uganda</option>
                                            <option value="Ukraine" {{ old('country') == 'Ukraine' ? 'selected' : '' }}>
                                                Ukraine</option>
                                            <option value="United Arab Emirates"
                                                {{ old('country') == 'United Arab Emirates' ? 'selected' : '' }}>United
                                                Arab Emirates</option>
                                            <option value="United Kingdom"
                                                {{ old('country') == 'United Kingdom' ? 'selected' : '' }}>United Kingdom
                                            </option>
                                            <option value="United States"
                                                {{ old('country') == 'United States' ? 'selected' : '' }}>United States
                                            </option>
                                            <option value="United States Minor Outlying Islands"
                                                {{ old('country') == 'United States Minor Outlying Islands' ? 'selected' : '' }}>
                                                United States Minor Outlying Islands</option>
                                            <option value="Uruguay" {{ old('country') == 'Uruguay' ? 'selected' : '' }}>
                                                Uruguay</option>
                                            <option value="Uzbekistan"
                                                {{ old('country') == 'Uzbekistan' ? 'selected' : '' }}>Uzbekistan</option>
                                            <option value="Vanuatu" {{ old('country') == 'Vanuatu' ? 'selected' : '' }}>
                                                Vanuatu</option>
                                            <option value="Venezuela"
                                                {{ old('country') == 'Venezuela' ? 'selected' : '' }}>Venezuela</option>
                                            <option value="Vietnam" {{ old('country') == 'Vietnam' ? 'selected' : '' }}>
                                                Vietnam</option>
                                            <option value="Virgin Islands, British"
                                                {{ old('country') == 'Virgin Islands, British' ? 'selected' : '' }}>Virgin
                                                Islands, British</option>
                                            <option value="Virgin Islands, U.S."
                                                {{ old('country') == 'Virgin Islands, U.S.' ? 'selected' : '' }}>Virgin
                                                Islands, U.S.</option>
                                            <option value="Wallis and Futuna"
                                                {{ old('country') == 'Wallis and Futuna' ? 'selected' : '' }}>Wallis and
                                                Futuna</option>
                                            <option value="Western Sahara"
                                                {{ old('country') == 'Western Sahara' ? 'selected' : '' }}>Western Sahara
                                            </option>
                                            <option value="Yemen" {{ old('country') == 'Yemen' ? 'selected' : '' }}>
                                                Yemen</option>
                                            <option value="Zambia" {{ old('country') == 'Zambia' ? 'selected' : '' }}>
                                                Zambia</option>
                                            <option value="Zimbabwe"
                                                {{ old('country') == 'Zimbabwe' ? 'selected' : '' }}>Zimbabwe</option>
                                        </select>
                                        <label for="country">Country *</label>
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
                                    <div class="form-floating position-relative">
                                        <select class="form-select" name="guest_count" id="guest_count"
                                            onchange="toggleGuestFields()">
                                            <option value="">Select Number of Guests</option>
                                            <option value="1" {{ old('guest_count') == '1' ? 'selected' : '' }}>1
                                                Guest</option>
                                            <option value="2" {{ old('guest_count') == '2' ? 'selected' : '' }}>2
                                                Guests</option>
                                        </select>
                                        <label for="guest_count" class="form-label ms-2">Number of Guests</label>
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
            const guest1FirstInput = document.getElementById('guest1_first');
            const guest1LastInput = document.getElementById('guest1_last');
            const guest2FirstInput = document.getElementById('guest2_first');
            const guest2LastInput = document.getElementById('guest2_last');

            // Hide all fields first
            guest1Field.classList.remove('show');
            guest2Field.classList.remove('show');
            guest1FirstInput.required = false;
            guest1LastInput.required = false;
            guest2FirstInput.required = false;
            guest2LastInput.required = false;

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
