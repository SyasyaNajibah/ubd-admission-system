<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        /**
         * ===============================
         * 1. Applicants (Personal Details)
         * ===============================
         */
        Schema::create('applicants', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->string('degree')->nullable();
            $table->string('first_choice')->nullable();
            $table->string('second_choice')->nullable();

            // Basic Info
            $table->string('title')->nullable();
            $table->string('full_name')->nullable();
            $table->string('gender')->nullable();
            $table->date('date_of_birth')->nullable();
            $table->string('nationality')->nullable();
            $table->string('citizenship')->nullable();

            // Identity Info
            $table->string('identification_no')->nullable();
            $table->string('passport_no')->nullable();
            $table->string('place_of_issue')->nullable();
            $table->string('country_of_issue')->nullable();
            $table->date('date_issued')->nullable();
            $table->date('expiry_date')->nullable();

            // Demographic Info
            $table->string('race')->nullable();
            $table->string('religion')->nullable();
            $table->string('marital_status')->nullable();
            $table->string('country_of_birth')->nullable();
            $table->string('country_of_residence')->nullable();

            // Application status
            $table->enum('status', ['draft', 'submitted', 'rejected', 'accepted'])->default('draft');

            $table->timestamps();
        });


        /**
         * ===============================
         * 2. Contact Details
         * ===============================
         */
        Schema::create('contact_details', function (Blueprint $table) {
            $table->id();
            $table->foreignId('applicant_id')->constrained('applicants')->onDelete('cascade');

            // Permanent Address
            $table->text('permanent_address')->nullable();
            $table->string('permanent_postcode')->nullable();
            $table->string('permanent_country')->nullable();

            // Mailing Address
            $table->boolean('same_as_permanent')->default(false);
            $table->text('mailing_address')->nullable();
            $table->string('mailing_postcode')->nullable();
            $table->string('mailing_country')->nullable();

            // Contact Numbers
            $table->string('mobile_phone')->nullable();
            $table->string('home_phone')->nullable();

            // Email
            $table->string('email')->unique();

            $table->timestamps();
        });

        /**
         * ===============================
         * 3. Next of Kin
         * ===============================
         */
        Schema::create('next_of_kins', function (Blueprint $table) {
            $table->id();
            $table->foreignId('applicant_id')->constrained('applicants')->onDelete('cascade');
            $table->string('name');
            $table->string('relationship');
            $table->text('address')->nullable();
            $table->string('nationality')->nullable();
            $table->string('id_card_no')->nullable();
            $table->string('passport_no')->nullable();
            $table->string('phone')->nullable();
            $table->string('email')->nullable();
            $table->string('occupation')->nullable();
            $table->timestamps();
        });

        /**
         * ===============================
         * 4. Employment History
         * ===============================
         */
        Schema::create('employment_histories', function (Blueprint $table) {
            $table->id();
            $table->foreignId('applicant_id')->constrained('applicants')->onDelete('cascade');
            $table->boolean('has_worked')->default(false);
            $table->string('employer_name')->nullable();
            $table->text('employer_address')->nullable();
            $table->string('job_title')->nullable();
            $table->date('from_date')->nullable();
            $table->date('to_date')->nullable();
            $table->boolean('currently_employed')->default(false);
            $table->timestamps();
        });

        /**
         * ===============================
         * 5. Academic History & Qualifications
         * ===============================
         */
        Schema::create('academic_histories', function (Blueprint $table) {
            $table->id();
            $table->foreignId('applicant_id')->constrained('applicants')->onDelete('cascade');
            $table->string('qualification_type'); // e.g., A Level, O Level, Diploma
            $table->string('subject')->nullable();
            $table->string('grade')->nullable();
            $table->string('month_year')->nullable();
            $table->string('file_path')->nullable(); // uploaded scan
            $table->text('extra_curricular')->nullable();
            $table->timestamps();
        });

        /**
         * ===============================
         * 6. Programme of Study
         * ===============================
         */
        Schema::create('programme_choices', function (Blueprint $table) {
            $table->id();
            $table->foreignId('applicant_id')->constrained('applicants')->onDelete('cascade');
            $table->string('programme_of_study');
            // $table->string('first_option')->nullable();
            $table->foreignId('first_option')->constrained('programmes')->onDelete('cascade')->nullable();
            // $table->string('second_option')->nullable();
            $table->foreignId('second_option')->constrained('programmes')->onDelete('cascade')->nullable();
            $table->timestamps();
        });

        /**
         * ===============================
         * 7. Funding Details
         * ===============================
         */
        Schema::create('funding_details', function (Blueprint $table) {
            $table->id();
            $table->foreignId('applicant_id')->constrained('applicants')->onDelete('cascade');
            $table->boolean('applying_scholarship')->default(false);
            $table->string('scholarship_name')->nullable();
            $table->string('sponsor_details')->nullable();
            $table->string('funding_source')->nullable(); // Self-funded or other
            $table->timestamps();
        });

        /**
         * ===============================
         * 8. References
         * ===============================
         */
        Schema::create('references', function (Blueprint $table) {
            $table->id();
            $table->foreignId('applicant_id')->constrained('applicants')->onDelete('cascade');
            $table->string('name');
            $table->string('position')->nullable();
            $table->string('contact_info')->nullable();
            $table->string('relationship')->nullable();
            $table->timestamps();
        });

        /**
         * ===============================
         * 9. File Uploads
         * ===============================
         */
        Schema::create('uploads', function (Blueprint $table) {
            $table->id();
            $table->foreignId('applicant_id')->constrained('applicants')->onDelete('cascade');
            $table->string('file_type'); // e.g., IC, Passport, Transcript, Certificate, Photo
            $table->string('file_path');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('uploads');
        Schema::dropIfExists('references');
        Schema::dropIfExists('funding_details');
        Schema::dropIfExists('programme_choices');
        Schema::dropIfExists('academic_histories');
        Schema::dropIfExists('employment_histories');
        Schema::dropIfExists('next_of_kins');
        Schema::dropIfExists('contact_details');
        Schema::dropIfExists('applicants');
    }
};
