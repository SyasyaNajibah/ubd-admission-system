@extends('layouts.apply')

@section('content')
<style>
    /* Container and typography */
    .app-container {
        width: 85%;
        max-width: 1100px;
        margin: 40px auto;
        font-family: 'Poppins', sans-serif;
        color: #333;
    }

    h2, h3 {
        color: #880e4f;
        font-weight: 600;
    }

    label {
        display: block;
        margin-bottom: 6px;
        font-weight: 500;
        color: #333;
    }

    .save_button {
        margin-top: 20px;
        margin-bottom: 10px;
        background-color: #880e4f;
        color: #fff;
        padding: 10px 20px;
        border-radius: 5px;
        border: none;
        cursor: pointer;
        font-weight: 600;
        text-align: right;
    }

    /* Step navigation icons */
    i.fas {
        font-family: "Font Awesome 6 Free"; 
        font-weight: 900; /* Required for solid icons */
    }

    .steps {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 15px;
        margin: 30px 0 25px 0;
    }

    .step-icon {
        background: #c2185b;
        border-radius: 50%;
        color: #fff;
        width: 65px;
        height: 65px;
        display: flex;
        justify-content: center;
        align-items: center;
        cursor: pointer;
        font-size: 22px;
        transition: all 0.3s ease;
        box-shadow: 0 3px 6px rgba(0,0,0,0.2);
    }

    .step-icon.active {
        background: #29a4d1ff;
        transform: scale(1.1);
        box-shadow: 0 4px 10px rgba(0,0,0,0.3);
    }

    .step-icon:hover {
        background: #ad1457;
        transform: scale(1.05);
    }

    /* Progress text */
    .progress-text {
        text-align: right;
        font-size: 15px;
        color: #555;
        margin-bottom: 10px;
        font-weight: 500;
    }

    /* Section cards */
    .form-section {
        display: none;
        background: #ffffff;
        border-radius: 14px;
        padding: 30px 40px;
        margin-top: 25px;
        box-shadow: 0 4px 15px rgba(0,0,0,0.08);
        border: 1px solid #e0e0e0;
    }

    .form-section.active {
        display: block;
        animation: fadeIn 0.4s ease;
    }

    @keyframes fadeIn {
        from {opacity: 0; transform: translateY(10px);}
        to {opacity: 1; transform: translateY(0);}
    }

    /* Input styling */
    input[type="text"],
    input[type="email"],
    input[type="date"],
    input[type="number"],
    input[type="file"],
    select,
    textarea {
        width: 100%;
        padding: 10px 12px;
        margin-bottom: 15px;
        border: 1.5px solid #ccc;
        border-radius: 8px;
        font-size: 15px;
        color: #333;
        background-color: #fafafa;
        transition: all 0.2s ease-in-out;
    }

    input:focus,
    select:focus,
    textarea:focus {
        outline: none;
        border-color: #c2185b;
        background-color: #fff;
        box-shadow: 0 0 4px rgba(194, 24, 91, 0.3);
    }

    /* Buttons */
    .btn {
        border: none;
        padding: 10px 22px;
        border-radius: 8px;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.3s ease;
    }

    .btn-primary {
        background-color: #c2185b;
        color: #fff;
    }

    .btn-primary:hover {
        background-color: #ad1457;
        box-shadow: 0 3px 6px rgba(0,0,0,0.2);
    }

    .btn-secondary {
        background-color: #f1f1f1;
        color: #333;
    }

    .btn-secondary:hover {
        background-color: #ddd;
    }

    .btn-success {
        background-color: #388e3c;
        color: #fff;
    }

    .btn-success:hover {
        background-color: #2e7d32;
    }

    /* Navigation button layout */
    .form-nav {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-top: 25px;
    }

    /* Tooltips */
    .tooltip {
        border-bottom: 1px dotted #555;
        cursor: help;
        color: #c2185b;
    }

    /* Responsive */
    @media (max-width: 768px) {
        .app-container { width: 95%; padding: 10px; }
        .steps { justify-content: center; gap: 10px; }
        .step-icon { width: 55px; height: 55px; font-size: 18px; }
        .form-section { padding: 20px; }
    }
</style>


<div class="app-container">
    <h2>UBD Application Form</h2>

    <p>Complete all 8 sections to submit your application. Progress is automatically saved.</p>

    <div class="steps">
        <div class="step-icon active" data-step="info" title="Instructions">ℹ️</div>
        <div class="step-icon" data-step="programme" title="Programme">📋</div>
        <div class="step-icon" data-step="personal" title="Personal">👤</div>
        <div class="step-icon" data-step="contact" title="Contact">📞</div>
        <div class="step-icon" data-step="kin" title="Next of Kin">👥</div>
        <div class="step-icon" data-step="employment" title="Employment">💼</div>
        <div class="step-icon" data-step="funding" title="Funding">💰</div>
        <div class="step-icon" data-step="academic" title="Academic">🎓</div>
        <div class="step-icon" data-step="upload" title="Uploads">⬆️</div>
        <div class="step-icon" data-step="submit" title="Submit">✅</div>
    </div>


    <div class="progress-text" id="progressText">Step 0 of 8</div>
    {{-- <form action="{{ route('application.save', $applicant->id) }}" method="POST" style="display:inline;">
        @csrf
        <button type="submit" class="save_button" id="save_button">Save Progress For Now</button>
    </form> --}}
    <form id="applicationForm" method="POST" enctype="multipart/form-data" action="{{ route('application.submit') }}">
        @csrf
        <!-- Hidden input for applicant ID -->
        <input type="hidden" name="id" value="{{ $applicant->id }}">

        <!-- Save Progress Button -->
        <button type="submit" formaction="{{ route('application.save', $applicant->id) }}" class="save_button" id="save_button">Save Progress For Now</button>

        <!-- SECTION 0: INFO -->
        <div class="form-section active" id="section-info">
            <h3>Application Information</h3>
            <p>Before you begin, ensure you have your ID, transcripts, and references ready. Your data will auto-save.</p>
            <button type="button" class="btn btn-primary next-btn">Start</button>
        </div>

        <!-- SECTION 1: PROGRAMME -->
        <div class="form-section" id="section-programme">
            <h3>Programme of Study</h3>
            <label>Programme of Study:</label>
            <select name="programme_study" class="form-control">
                <option value="">-- Select Programme --</option>
                <option value="Undergraduate" {{ ($applicant->programme_study ?? '') == 'Undergraduate' ? 'selected' : '' }}>Undergraduate</option>
                <option value="Postgraduate" {{ ($applicant->programme_study ?? '') == 'Postgraduate' ? 'selected' : '' }}>Postgraduate</option>
            </select>
            <label>First Choice:</label>
            <input type="text" name="first_choice" class="form-control" value="{{ $applicant->first_choice ?? '' }}">
            <label>Second Choice:</label>
            <input type="text" name="second_choice" class="form-control" value="{{ $applicant->second_choice ?? '' }}">
            <div class="form-nav">
                <button type="button" class="btn btn-primary next-btn">Save & Continue</button>
            </div>
        </div>

        <!-- SECTION 2: PERSONAL DETAILS -->
        <div class="form-section" id="section-personal">
            <h3>Personal Details</h3>
            <label>Full Name:</label>
            <input type="text" name="full_name" class="form-control" value="{{ $applicant->full_name ?? '' }}">
            <label>Date of Birth:</label>
            <input type="date" name="dob" class="form-control" value="{{ $applicant->date_of_birth ?? '' }}">
            <label>Gender:</label>
            <select name="gender" class="form-control">
                <option value="">-- Select Gender --</option>
                <option value="Male" {{ ($applicant->gender ?? '') == 'Male' ? 'selected' : '' }}>Male</option>
                <option value="Female" {{ ($applicant->gender ?? '') == 'Female' ? 'selected' : '' }}>Female</option>
            </select>
            <label>Nationality:</label>
            <input type="text" name="nationality" class="form-control" value="{{ $applicant->nationality ?? '' }}">
            <label class="tooltip" title="As shown in your ID or passport">Identification Card No.</label>
            <input type="text" name="id_card_no" class="form-control" value="{{ $applicant->identification_no ?? '' }}">
            <div class="form-nav">
                <button type="button" class="btn btn-secondary prev-btn">Back</button>
                <button type="button" class="btn btn-primary next-btn">Save & Continue</button>
            </div>
        </div>

        <!-- SECTION 3: CONTACT -->
        <div class="form-section" id="section-contact">
            <h3>Contact Details</h3>
            <label>Permanent Address:</label>
            <input type="text" name="perm_address" class="form-control" value="{{ $applicant->perm_address ?? '' }}">
            <label>Mobile Phone:</label>
            <input type="text" name="mobile_phone" class="form-control" value="{{ $applicant->mobile_phone ?? '' }}">
            <label>Email:</label>
            <input type="email" name="email" class="form-control" value="{{ $applicant->email ?? '' }}">
            <div class="form-nav">
                <button type="button" class="btn btn-secondary prev-btn">Back</button>
                <button type="button" class="btn btn-primary next-btn">Save & Continue</button>
            </div>
        </div>

        <!-- SECTION 4: NEXT OF KIN -->
        <div class="form-section" id="section-kin">
            <h3>Next of Kin</h3>
            <label>Name:</label>
            <input type="text" name="kin_name" class="form-control" value="{{ $applicant->kin_name ?? '' }}">
            <label>Relationship:</label>
            <input type="text" name="kin_relationship" class="form-control" value="{{ $applicant->kin_relationship ?? '' }}">
            <label>Phone:</label>
            <input type="text" name="kin_phone" class="form-control" value="{{ $applicant->kin_phone ?? '' }}">
            <div class="form-nav">
                <button type="button" class="btn btn-secondary prev-btn">Back</button>
                <button type="button" class="btn btn-primary next-btn">Save & Continue</button>
            </div>
        </div>

        <!-- SECTION 5: EMPLOYMENT -->
        <div class="form-section" id="section-employment">
            <h3>Employment History</h3>
            <label>Have you worked before?</label>
            <select name="worked" class="form-control">
                <option value="No" {{ ($applicant->worked ?? '') == 'No' ? 'selected' : '' }}>No</option>
                <option value="Yes" {{ ($applicant->worked ?? '') == 'Yes' ? 'selected' : '' }}>Yes</option>
            </select>
            <label>Employer Name:</label>
            <input type="text" name="employer_name" class="form-control" value="{{ $applicant->employer_name ?? '' }}">
            <label>Employer Address:</label>
            <input type="text" name="employer_address" class="form-control" value="{{ $applicant->employer_address ?? '' }}">
            <label>Job Title:</label>
            <input type="text" name="job_title" class="form-control" value="{{ $applicant->job_title ?? '' }}">
            <label>From:</label>
            <input type="date" name="from_date" class="form-control" value="{{ $applicant->from_date ?? '' }}">
            <label>To:</label>
            <input type="date" name="to_date" class="form-control" value="{{ $applicant->to_date ?? '' }}">
            <label>Currently Employed?</label>
            <select name="currently_employed" class="form-control">
                <option value="No" {{ ($applicant->currently_employed ?? '') == 'No' ? 'selected' : '' }}>No</option>
                <option value="Yes" {{ ($applicant->currently_employed ?? '') == 'Yes' ? 'selected' : '' }}>Yes</option>
            </select>
            <div class="form-nav">
                <button type="button" class="btn btn-secondary prev-btn">Back</button>
                <button type="button" class="btn btn-primary next-btn">Save & Continue</button>
            </div>
        </div>

        <!-- SECTION 6: FUNDING -->
        <div class="form-section" id="section-funding">
            <h3>Funding Details</h3>
            <label>Applying for a scholarship?</label>
            <select name="scholarship" class="form-control">
                <option value="No" {{ ($applicant->scholarship ?? '') == 'No' ? 'selected' : '' }}>No</option>
                <option value="Yes" {{ ($applicant->scholarship ?? '') == 'Yes' ? 'selected' : '' }}>Yes</option>
            </select>
            <label>Scholarship Name:</label>
            <input type="text" name="scholarship_name" class="form-control" value="{{ $applicant->scholarship_name ?? '' }}">
            <div class="form-nav">
                <button type="button" class="btn btn-secondary prev-btn">Back</button>
                <button type="button" class="btn btn-primary next-btn">Save & Continue</button>
            </div>
        </div>

        <!-- SECTION 7: ACADEMIC -->
        <div class="form-section" id="section-academic">
            <h3>Academic History</h3>
            <label>Highest Qualification:</label>
            <input type="text" name="qualification" class="form-control" value="{{ $applicant->qualification ?? '' }}">
            <label>Institution:</label>
            <input type="text" name="institution" class="form-control" value="{{ $applicant->institution ?? '' }}">
            <div class="form-nav">
                <button type="button" class="btn btn-secondary prev-btn">Back</button>
                <button type="button" class="btn btn-primary next-btn">Save & Continue</button>
            </div>
        </div>

        <!-- SECTION 8: UPLOADS -->
        <div class="form-section" id="section-upload">
            <h3>References & Uploads</h3>
            <label>Upload Passport Photo:</label>
            <input type="file" name="photo" class="form-control">
            <div class="form-nav">
                <button type="button" class="btn btn-secondary prev-btn">Back</button>
                <button type="button" class="btn btn-primary next-btn">Save & Continue</button>
            </div>
        </div>

        <!-- SECTION 9: DECLARATION -->
        <div class="form-section" id="section-submit">
            <h3>Declaration</h3>
            <p>By submitting this application, I confirm that all the information provided is true and accurate to the best of my knowledge.</p>
            <div class="form-nav">
                <button type="button" class="btn btn-secondary prev-btn">Back</button>
                <button type="submit" class="btn btn-success" id="submitBtn">Submit Application</button>
            </div>
        </div>
    </form>
</div>

<script>
    const steps = ['info','programme','personal','contact','kin','employment','funding','academic','upload','submit'];
    let currentStep = 0;
    const totalSteps = steps.length - 1;

    function showSection(index) {
        document.querySelectorAll('.form-section').forEach(s => s.classList.remove('active'));
        document.getElementById('section-' + steps[index]).classList.add('active');
        document.getElementById('progressText').innerText = `Step ${index} of 9`;
        document.querySelectorAll('.step-icon').forEach(i => i.classList.remove('active'));
        document.querySelector(`.step-icon[data-step="${steps[index]}"]`).classList.add('active');
    }

    document.querySelectorAll('.step-icon').forEach((icon, idx) => {
        icon.addEventListener('click', () => { currentStep = idx; showSection(idx); });
    });
    document.querySelectorAll('.next-btn').forEach(btn => btn.addEventListener('click', () => { 
        if (currentStep < totalSteps) showSection(++currentStep); 
    }));
    document.querySelectorAll('.prev-btn').forEach(btn => btn.addEventListener('click', () => { 
        if (currentStep > 0) showSection(--currentStep); 
    }));

</script>
@endsection
