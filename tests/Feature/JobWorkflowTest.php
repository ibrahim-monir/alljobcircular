<?php

namespace Tests\Feature;

use App\Models\Job;
use App\Models\User;
use App\Models\Application;
use App\Models\Company;
use App\Models\HiringInvitation;
use App\Models\Article;
use App\Models\ContactMessage;
use App\Models\JobCategory;
use App\Models\Location;
use App\Models\NewsletterSubscriber;
use App\Models\Advertisement;
use App\Models\SiteSetting;
use App\Mail\NewsletterCampaignMail;
use App\Mail\NewsletterConfirmationMail;
use App\Mail\CandidateApplicationConfirmationMail;
use App\Mail\CandidateApplicationStatusMail;
use App\Mail\EmployerApplicationReceivedMail;
use App\Mail\HiringInvitationMail;
use App\Mail\HiringInvitationResponseMail;
use Illuminate\Auth\Notifications\VerifyEmail;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Auth\Notifications\ResetPassword;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Facades\Storage;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\URL;
use Tests\TestCase;

class JobWorkflowTest extends TestCase
{
    use RefreshDatabase;

    public function test_search_returns_only_matching_active_published_jobs(): void
    {
        $employer = $this->createEmployer();
        $matchingJob = $this->createJob($employer, [
            'title' => 'Matching Analyst Position',
            'category' => 'Private',
            'salary_min' => 20000,
            'salary_max' => 30000,
        ]);
        $this->createJob($employer, [
            'title' => 'Expired Analyst Position',
            'category' => 'Private',
            'deadline' => now()->subDay()->toDateString(),
        ]);
        $this->createJob($employer, [
            'title' => 'Pending Analyst Position',
            'category' => 'Private',
            'status' => 'pending',
        ]);

        $response = $this->get(route('jobs.index', [
            'q' => 'Analyst',
            'category' => 'Private',
            'min_salary' => 24000,
            'max_salary' => 28000,
            'sort' => 'latest',
        ]));

        $response->assertOk()
            ->assertSee($matchingJob->title)
            ->assertDontSee('Expired Analyst Position')
            ->assertDontSee('Pending Analyst Position');
    }

    public function test_featured_home_cards_let_job_seekers_save_and_unsave_jobs(): void
    {
        $employer = $this->createEmployer();
        $job = $this->createJob($employer, ['featured' => true]);
        $jobSeeker = User::create([
            'name' => 'Test Job Seeker',
            'email' => Str::uuid().'@example.test',
            'password' => 'Password123!',
            'role' => 'job_seeker',
        ]);

        $this->actingAs($jobSeeker)->get(route('home'))
            ->assertOk()
            ->assertSee(route('jobs.save', $job), false)
            ->assertSee(__('Save Job'));

        $jobSeeker->savedJobs()->attach($job);

        $this->actingAs($jobSeeker)->get(route('home'))
            ->assertOk()
            ->assertSee(route('jobs.unsave', $job), false)
            ->assertSee(__('Remove saved job'))
            ->assertSee('name="_method" value="DELETE"', false);
    }

    public function test_job_listings_across_the_site_use_featured_cards_and_preserve_saved_state(): void
    {
        $employer = $this->createEmployer();
        $job = $this->createJob($employer, [
            'title' => 'Unified Listing Card Position',
            'featured' => false,
        ]);
        $jobSeeker = User::create([
            'name' => 'Unified Card Candidate',
            'email' => 'unified-card-candidate@example.test',
            'password' => 'Password123!',
            'role' => 'job_seeker',
        ]);
        $jobSeeker->forceFill(['email_verified_at' => now()])->save();
        $jobSeeker->savedJobs()->attach($job);

        $this->actingAs($jobSeeker)
            ->get(route('home'))
            ->assertOk()
            ->assertSee('group flex min-h-36', false)
            ->assertSee(route('jobs.unsave', $job), false);

        $this->get(route('jobs.index'))
            ->assertOk()
            ->assertSee('group relative flex h-full flex-col items-center', false)
            ->assertSee(route('jobs.unsave', $job), false);

        $this->get(route('companies.show', $employer))
            ->assertOk()
            ->assertSee('group flex min-h-36', false)
            ->assertSee(route('jobs.unsave', $job), false);

        $this->get(route('dashboard'))
            ->assertOk()
            ->assertSee('group flex min-h-36', false)
            ->assertSee(route('jobs.unsave', $job), false);
    }

    public function test_job_seekers_must_opt_in_to_the_employer_directory(): void
    {
        $employer = $this->createEmployer();
        $visibleCandidate = User::create([
            'name' => 'Visible Candidate',
            'email' => 'visible-candidate@example.test',
            'password' => 'Password123!',
            'role' => 'job_seeker',
            'phone' => '01700000001',
            'cv_path' => 'private-candidate-cv.pdf',
            'skills' => 'Laravel, PHP',
            'education' => 'Computer Science',
            'work_experience' => 'Backend developer',
            'is_profile_visible_to_employers' => true,
        ]);
        $visibleCandidate->forceFill(['email_verified_at' => now()])->save();

        $privateCandidate = User::create([
            'name' => 'Private Candidate',
            'email' => 'private-candidate@example.test',
            'password' => 'Password123!',
            'role' => 'job_seeker',
            'skills' => 'Laravel',
            'is_profile_visible_to_employers' => false,
        ]);
        $privateCandidate->forceFill(['email_verified_at' => now()])->save();

        User::create([
            'name' => 'Unverified Candidate',
            'email' => 'unverified-candidate@example.test',
            'password' => 'Password123!',
            'role' => 'job_seeker',
            'skills' => 'Laravel',
            'is_profile_visible_to_employers' => true,
        ]);

        $this->actingAs($employer)
            ->get(route('job-seekers.index', ['skills' => 'Laravel']))
            ->assertOk()
            ->assertSee('Visible Candidate')
            ->assertSee('Laravel, PHP')
            ->assertSee(route('job-seekers.show', $visibleCandidate), false)
            ->assertSee('View Profile')
            ->assertSee(route('job-seekers.index'), false)
            ->assertDontSee('Private Candidate')
            ->assertDontSee('Unverified Candidate')
            ->assertDontSee('visible-candidate@example.test')
            ->assertDontSee('01700000001')
            ->assertDontSee('private-candidate-cv.pdf');
        $this->post(route('job-seekers.invite', $privateCandidate))
            ->assertNotFound();
        $this->assertDatabaseCount('hiring_invitations', 0);

        $jobSeeker = User::create([
            'name' => 'Unauthorized Candidate',
            'email' => 'unauthorized-candidate@example.test',
            'password' => 'Password123!',
            'role' => 'job_seeker',
        ]);
        $jobSeeker->forceFill(['email_verified_at' => now()])->save();

        $this->actingAs($jobSeeker)
            ->get(route('job-seekers.index'))
            ->assertOk()
            ->assertDontSee('Visible Candidate');
    }

    public function test_employer_candidate_profile_shares_contact_only_after_their_own_invitation_is_accepted(): void
    {
        $employer = $this->createEmployer();
        $candidate = User::create([
            'name' => 'Profile Detail Candidate',
            'email' => 'profile-detail-candidate@example.test',
            'password' => 'Password123!',
            'role' => 'job_seeker',
            'phone' => '01700000004',
            'skills' => 'Laravel and API development',
            'education' => 'BSc in Computer Science',
            'work_experience' => 'Backend engineer with four years of experience.',
            'is_profile_visible_to_employers' => true,
        ]);
        $candidate->forceFill(['email_verified_at' => now()])->save();

        $this->actingAs($employer)
            ->get(route('job-seekers.show', $candidate))
            ->assertOk()
            ->assertSee($candidate->name)
            ->assertSee($candidate->skills)
            ->assertSee($candidate->education)
            ->assertSee($candidate->work_experience)
            ->assertSee('Send Hiring Invitation')
            ->assertDontSee($candidate->email)
            ->assertDontSee($candidate->phone);

        $invitation = HiringInvitation::create([
            'employer_id' => $employer->id,
            'candidate_id' => $candidate->id,
            'status' => 'pending',
        ]);

        $this->get(route('job-seekers.show', $candidate))
            ->assertOk()
            ->assertSee('waiting for the candidate to respond')
            ->assertDontSee($candidate->email)
            ->assertDontSee($candidate->phone);

        $invitation->update(['status' => 'accepted', 'responded_at' => now()]);
        $this->get(route('job-seekers.show', $candidate))
            ->assertOk()
            ->assertSee($candidate->email)
            ->assertSee($candidate->phone);

        $anotherEmployer = $this->createEmployer();
        $this->actingAs($anotherEmployer)
            ->get(route('job-seekers.show', $candidate))
            ->assertOk()
            ->assertDontSee($candidate->email)
            ->assertDontSee($candidate->phone);

        $candidate->update(['is_profile_visible_to_employers' => false]);
        $this->get(route('job-seekers.show', $candidate))->assertNotFound();
    }

    public function test_public_candidate_directory_and_profiles_require_separate_public_consent(): void
    {
        $publicCandidate = User::create([
            'name' => 'Public Demo Candidate',
            'email' => 'public-demo-candidate@example.test',
            'password' => 'Password123!',
            'role' => 'job_seeker',
            'phone' => '01700000005',
            'skills' => 'Public profile skill set',
            'education' => 'Public profile education',
            'work_experience' => 'Public profile experience',
            'is_profile_public' => true,
        ]);
        $publicCandidate->forceFill(['email_verified_at' => now()])->save();

        $employerOnlyCandidate = User::create([
            'name' => 'Employer Only Candidate',
            'email' => 'employer-only-candidate@example.test',
            'password' => 'Password123!',
            'role' => 'job_seeker',
            'skills' => 'Private employer skill set',
            'is_profile_visible_to_employers' => true,
            'is_profile_public' => false,
        ]);
        $employerOnlyCandidate->forceFill(['email_verified_at' => now()])->save();

        $this->get(route('job-seekers.index'))
            ->assertOk()
            ->assertSee($publicCandidate->name)
            ->assertSee(route('job-seekers.show', $publicCandidate), false)
            ->assertDontSee($employerOnlyCandidate->name)
            ->assertDontSee($publicCandidate->email)
            ->assertDontSee($publicCandidate->phone);

        $this->get(route('job-seekers.show', $publicCandidate))
            ->assertOk()
            ->assertSee($publicCandidate->skills)
            ->assertSee($publicCandidate->education)
            ->assertSee($publicCandidate->work_experience)
            ->assertDontSee($publicCandidate->email)
            ->assertDontSee($publicCandidate->phone);

        $this->get(route('job-seekers.show', $employerOnlyCandidate))->assertNotFound();

        $employer = $this->createEmployer();
        $this->actingAs($employer)
            ->get(route('job-seekers.index'))
            ->assertSee($publicCandidate->name)
            ->assertSee($employerOnlyCandidate->name);
    }

    public function test_job_seeker_profile_can_enable_and_disable_directory_visibility(): void
    {
        $jobSeeker = User::create([
            'name' => 'Profile Candidate',
            'email' => 'profile-candidate@example.test',
            'password' => 'Password123!',
            'role' => 'job_seeker',
            'is_profile_visible_to_employers' => true,
        ]);
        $jobSeeker->forceFill(['email_verified_at' => now()])->save();
        $profile = [
            'name' => $jobSeeker->name,
            'email' => $jobSeeker->email,
            'phone' => '',
            'education' => '',
            'work_experience' => '',
            'skills' => '',
        ];

        $this->actingAs($jobSeeker)
            ->put(route('profile.update'), $profile)
            ->assertRedirect();
        $this->assertFalse($jobSeeker->fresh()->is_profile_visible_to_employers);
        $this->assertFalse($jobSeeker->fresh()->is_profile_public);

        $this->put(route('profile.update'), $profile + ['is_profile_visible_to_employers' => '1'])
            ->assertRedirect();
        $this->assertTrue($jobSeeker->fresh()->is_profile_visible_to_employers);
        $this->assertFalse($jobSeeker->fresh()->is_profile_public);

        $this->put(route('profile.update'), $profile + [
            'is_profile_visible_to_employers' => '1',
            'is_profile_public' => '1',
        ])->assertRedirect();
        $this->assertTrue($jobSeeker->fresh()->is_profile_public);
    }

    public function test_hiring_invitations_require_candidate_response_and_revoke_contact_access_when_opt_out(): void
    {
        Mail::fake();
        $employer = $this->createEmployer();
        $employer->update(['company_name' => 'Hiring Company', 'phone' => '01700000002']);
        $candidate = User::create([
            'name' => 'Invitation Candidate',
            'email' => 'invitation-candidate@example.test',
            'password' => 'Password123!',
            'role' => 'job_seeker',
            'phone' => '01700000003',
            'is_profile_visible_to_employers' => true,
        ]);
        $candidate->forceFill(['email_verified_at' => now()])->save();

        $this->actingAs($employer)
            ->post(route('job-seekers.invite', $candidate), ['message' => 'Let us discuss the role.'])
            ->assertRedirect()
            ->assertSessionHas('success', __('Hiring invitation sent.'));

        $invitation = HiringInvitation::firstOrFail();
        $this->assertSame('pending', $invitation->status);
        $this->assertSame('Let us discuss the role.', $invitation->message);
        Mail::assertSent(HiringInvitationMail::class, fn ($mail) => $mail->hasTo($candidate->email));

        $this->actingAs($employer)
            ->post(route('job-seekers.invite', $candidate))
            ->assertSessionHasErrors('invitation');

        $this->actingAs($employer)
            ->get(route('dashboard'))
            ->assertOk()
            ->assertDontSee($candidate->email)
            ->assertDontSee($candidate->phone);

        $this->actingAs($candidate)
            ->get(route('dashboard'))
            ->assertOk()
            ->assertSee('Let us discuss the role.')
            ->assertSee(route('hiring-invitations.respond', $invitation), false)
            ->assertSee(route('companies.index'), false)
            ->assertSee(route('job-seekers.index'), false)
            ->assertSee('Accept');

        $otherCandidate = User::create([
            'name' => 'Other Candidate',
            'email' => 'other-candidate@example.test',
            'password' => 'Password123!',
            'role' => 'job_seeker',
        ]);
        $otherCandidate->forceFill(['email_verified_at' => now()])->save();
        $this->actingAs($otherCandidate)
            ->patch(route('hiring-invitations.respond', $invitation), ['status' => 'accepted'])
            ->assertForbidden();

        $this->actingAs($candidate)
            ->patch(route('hiring-invitations.respond', $invitation), ['status' => 'accepted'])
            ->assertRedirect()
            ->assertSessionHas('success', __('Hiring invitation accepted.'));

        $this->assertDatabaseHas('hiring_invitations', [
            'id' => $invitation->id,
            'status' => 'accepted',
        ]);
        Mail::assertSent(HiringInvitationResponseMail::class, fn ($mail) => $mail->hasTo($employer->email));

        $this->actingAs($employer)
            ->get(route('dashboard'))
            ->assertOk()
            ->assertSee($candidate->email)
            ->assertSee($candidate->phone);

        $candidate->update(['is_profile_visible_to_employers' => false]);
        $this->actingAs($employer)
            ->get(route('dashboard'))
            ->assertOk()
            ->assertDontSee($candidate->email)
            ->assertDontSee($candidate->phone);
    }

    public function test_job_detail_page_displays_overview_application_and_company_sections(): void
    {
        $employer = $this->createEmployer();
        $job = $this->createJob($employer, [
            'title' => 'Product Designer',
            'requirements' => 'Portfolio required.',
            'responsibilities' => 'Work with the product team.',
            'benefits' => 'Health coverage.',
            'education' => 'Bachelor degree',
            'experience' => '2 years',
            'vacancies' => 2,
        ]);

        $this->get(route('jobs.show', $job))
            ->assertOk()
            ->assertSee('<html lang="en">', false)
            ->assertSee($job->title)
            ->assertSee('Job Overview')
            ->assertSee('Portfolio required.')
            ->assertSee('Work with the product team.')
            ->assertSee('Health coverage.')
            ->assertSee('Apply for this job')
            ->assertSee(route('companies.show', $employer), false);
    }

    public function test_english_is_the_default_language_for_new_visitors(): void
    {
        $this->get(route('home'))
            ->assertOk()
            ->assertSee('<html lang="en">', false)
            ->assertSee('Find jobs');
    }

    public function test_employer_can_edit_own_job_but_not_another_employers_job(): void
    {
        $employer = $this->createEmployer();
        $otherEmployer = $this->createEmployer();
        $job = $this->createJob($employer, ['status' => 'published']);

        $this->actingAs($employer)->get(route('jobs.edit', $job))->assertOk();
        $this->actingAs($otherEmployer)->get(route('jobs.edit', $job))->assertForbidden();

        $this->actingAs($employer)->put(route('jobs.update', $job), [
            'company_id' => $job->company_id,
            'title' => 'Updated Analyst Position',
            'category' => 'Private',
            'job_type' => 'Full-time',
            'location' => 'Dhaka',
            'salary' => 'BDT 30000',
            'vacancies' => 1,
            'education' => 'Bachelor degree',
            'experience' => '1 year',
            'description' => str_repeat('Updated role description. ', 2),
            'requirements' => 'Strong communication skills',
            'deadline' => now()->addWeek()->toDateString(),
        ])->assertRedirect(route('dashboard'));

        $this->assertDatabaseHas('jobs', [
            'id' => $job->id,
            'title' => 'Updated Analyst Position',
            'status' => 'pending',
        ]);
    }

    public function test_job_seekers_can_save_and_remove_active_jobs(): void
    {
        $employer = $this->createEmployer();
        $job = $this->createJob($employer);
        $jobSeeker = User::create([
            'name' => 'Test Candidate',
            'email' => 'candidate@example.test',
            'password' => 'Password123!',
            'role' => 'job_seeker',
        ]);
        $jobSeeker->forceFill(['email_verified_at' => now()])->save();

        $this->actingAs($jobSeeker)
            ->post(route('jobs.save', $job))
            ->assertRedirect();
        $this->assertDatabaseHas('saved_jobs', ['user_id' => $jobSeeker->id, 'job_id' => $job->id]);

        $this->delete(route('jobs.unsave', $job))->assertRedirect();
        $this->assertDatabaseMissing('saved_jobs', ['user_id' => $jobSeeker->id, 'job_id' => $job->id]);
    }

    public function test_application_and_status_change_emails_are_sent_to_the_right_people(): void
    {
        $employer = $this->createEmployer();
        $candidate = User::create([
            'name' => 'Email Candidate',
            'email' => 'email-candidate@example.test',
            'password' => 'Password123!',
            'role' => 'job_seeker',
        ]);
        $candidate->forceFill(['email_verified_at' => now()])->save();
        $job = $this->createJob($employer);
        Mail::fake();

        $this->actingAs($candidate)
            ->post(route('jobs.apply', $job), ['cover_letter' => 'I am interested in this role.'])
            ->assertRedirect();
        $application = Application::firstOrFail();
        Mail::assertSent(EmployerApplicationReceivedMail::class, fn ($mail) => $mail->hasTo($employer->email));
        Mail::assertSent(CandidateApplicationConfirmationMail::class, fn ($mail) => $mail->hasTo($candidate->email));

        $this->post(route('jobs.apply', $job), ['cover_letter' => 'Duplicate application attempt.'])
            ->assertRedirect();
        Mail::assertSent(EmployerApplicationReceivedMail::class, 1);
        Mail::assertSent(CandidateApplicationConfirmationMail::class, 1);

        $this->actingAs($employer)
            ->patch(route('applications.status', $application), ['status' => 'shortlisted'])
            ->assertRedirect();
        Mail::assertSent(CandidateApplicationStatusMail::class, fn ($mail) => $mail->hasTo($candidate->email)
            && $mail->previousStatus === 'submitted'
            && $mail->application->status === 'shortlisted');

        $this->patch(route('applications.status', $application), ['status' => 'shortlisted'])
            ->assertRedirect();
        Mail::assertSent(CandidateApplicationStatusMail::class, 1);
    }

    public function test_newly_registered_account_can_open_its_dashboard(): void
    {
        Notification::fake();

        $this->post(route('register.submit'), [
            'name' => 'New Candidate',
            'email' => 'new-candidate@example.test',
            'role' => 'job_seeker',
            'password' => 'Password123!',
            'password_confirmation' => 'Password123!',
        ])->assertRedirect(route('verification.notice'));

        $user = User::where('email', 'new-candidate@example.test')->firstOrFail();
        Notification::assertSentTo($user, VerifyEmail::class);
        $this->get(route('dashboard'))->assertRedirect(route('verification.notice'));

        $verificationUrl = URL::temporarySignedRoute('verification.verify', now()->addMinutes(30), [
            'id' => $user->id,
            'hash' => sha1($user->getEmailForVerification()),
        ]);
        $this->get($verificationUrl)->assertRedirect(route('dashboard'));

        $this->get(route('dashboard'))
            ->assertOk()
            ->assertSee('Candidate Dashboard');
    }

    public function test_inactive_accounts_cannot_log_in(): void
    {
        User::create([
            'name' => 'Inactive Candidate',
            'email' => 'inactive@example.test',
            'password' => 'Password123!',
            'role' => 'job_seeker',
            'is_active' => false,
        ]);

        $this->post(route('login.submit'), [
            'email' => 'inactive@example.test',
            'password' => 'Password123!',
        ])->assertSessionHasErrors('email');

        $this->assertGuest();
    }

    public function test_admin_can_deactivate_another_account_and_sessions_are_blocked(): void
    {
        $admin = User::create([
            'name' => 'Portal Admin',
            'email' => 'status-admin@example.test',
            'password' => 'Password123!',
            'role' => 'admin',
        ]);
        $admin->forceFill(['email_verified_at' => now()])->save();
        $employer = $this->createEmployer();

        $this->actingAs($admin)
            ->patch(route('admin.users.status', $employer), ['is_active' => 0])
            ->assertRedirect();
        $this->assertDatabaseHas('users', ['id' => $employer->id, 'is_active' => false]);

        $this->actingAs($employer->fresh())
            ->get(route('dashboard'))
            ->assertRedirect(route('login'));
    }

    public function test_password_reset_link_is_sent_for_registered_account(): void
    {
        $user = User::create([
            'name' => 'Reset Candidate',
            'email' => 'reset-candidate@example.test',
            'password' => 'Password123!',
            'role' => 'job_seeker',
        ]);
        Notification::fake();

        $this->post(route('password.email'), ['email' => $user->email])
            ->assertSessionHas('success');

        Notification::assertSentTo($user, ResetPassword::class);
    }

    public function test_password_reset_changes_the_password_with_a_valid_token(): void
    {
        $user = User::create([
            'name' => 'Reset Candidate',
            'email' => 'reset-candidate@example.test',
            'password' => 'Password123!',
            'role' => 'job_seeker',
        ]);
        $token = Password::createToken($user);

        $this->post(route('password.update'), [
            'token' => $token,
            'email' => $user->email,
            'password' => 'ChangedPassword123!',
            'password_confirmation' => 'ChangedPassword123!',
        ])->assertRedirect(route('login'));

        $this->assertTrue(Hash::check('ChangedPassword123!', $user->fresh()->password));
    }

    public function test_employers_can_download_only_cv_of_their_applicants(): void
    {
        Storage::fake('local');
        $employer = $this->createEmployer();
        $otherEmployer = $this->createEmployer();
        $candidate = User::create([
            'name' => 'CV Candidate',
            'email' => 'cv-candidate@example.test',
            'password' => 'Password123!',
            'role' => 'job_seeker',
        ]);
        $candidate->forceFill(['email_verified_at' => now()])->save();
        $job = $this->createJob($employer);
        $candidate->update(['cv_path' => 'cvs/candidate.pdf']);
        Storage::disk('local')->put($candidate->cv_path, 'test pdf content');
        Application::create([
            'job_id' => $job->id,
            'job_seeker_id' => $candidate->id,
            'status' => 'submitted',
        ]);

        $this->actingAs($otherEmployer)
            ->get(route('cv.download', $candidate))
            ->assertForbidden();

        $this->actingAs($employer)
            ->get(route('cv.download', $candidate))
            ->assertOk()
            ->assertDownload('candidate-'.$candidate->id.'-cv.pdf');
    }

    public function test_company_directory_only_lists_active_employers_with_live_jobs(): void
    {
        $employer = $this->createEmployer();
        $employer->update(['company_name' => 'Visible Company']);
        $this->createJob($employer);

        $this->get(route('companies.index'))->assertOk()->assertSee('Visible Company');
        $this->get(route('companies.show', $employer))->assertOk()->assertSee('Software Engineer');

        $employer->update(['is_active' => false]);
        $this->get(route('companies.index'))->assertOk()->assertDontSee('Visible Company');
    }

    public function test_contact_messages_are_stored_and_manageable_by_admin(): void
    {
        $this->post(route('contact.submit'), [
            'name' => 'Portal Visitor',
            'email' => 'visitor@example.test',
            'subject' => 'Listing question',
            'message' => 'Please review this job listing.',
        ])->assertRedirect(route('contact'));

        $message = ContactMessage::firstOrFail();
        $admin = User::create([
            'name' => 'Portal Admin',
            'email' => 'portal-admin@example.test',
            'password' => 'Password123!',
            'role' => 'admin',
        ]);
        $admin->forceFill(['email_verified_at' => now()])->save();

        $this->actingAs($admin)
            ->get(route('admin.messages.index'))
            ->assertOk()
            ->assertSee('Listing question');

        $this->patch(route('admin.messages.read', $message))
            ->assertRedirect();
        $this->assertDatabaseHas('contact_messages', ['id' => $message->id, 'is_read' => true]);
    }

    public function test_changing_account_email_requires_reverification(): void
    {
        $employer = $this->createEmployer();
        Notification::fake();

        $this->actingAs($employer)->put(route('profile.update'), [
            'name' => $employer->name,
            'email' => 'updated-employer@example.test',
            'phone' => '',
            'company_name' => 'Updated Test Company',
            'company_website' => 'https://example.test',
            'company_description' => 'A sample company profile.',
        ])->assertRedirect();

        $employer->refresh();
        $this->assertNull($employer->email_verified_at);
        Notification::assertSentTo($employer, VerifyEmail::class);
        $this->get(route('dashboard'))->assertRedirect(route('verification.notice'));
    }

    public function test_only_admins_can_manage_job_categories_and_locations(): void
    {
        $admin = User::create([
            'name' => 'Catalog Admin',
            'email' => 'catalog-admin@example.test',
            'password' => 'Password123!',
            'role' => 'admin',
        ]);
        $admin->forceFill(['email_verified_at' => now()])->save();
        $jobSeeker = User::create([
            'name' => 'Catalog Candidate',
            'email' => 'catalog-candidate@example.test',
            'password' => 'Password123!',
            'role' => 'job_seeker',
        ]);
        $jobSeeker->forceFill(['email_verified_at' => now()])->save();

        $this->actingAs($jobSeeker)->get(route('admin.catalog.index'))->assertForbidden();

        $this->actingAs($admin)
            ->get(route('admin.catalog.index'))
            ->assertOk()
            ->assertSee('Job Categories &amp; Locations', false);

        $this->post(route('admin.catalog.categories.store'), ['name' => 'Public Service'])
            ->assertRedirect();
        $this->post(route('admin.catalog.locations.store'), ['name' => 'Cumilla'])
            ->assertRedirect();

        $this->assertDatabaseHas('job_categories', ['name' => 'Public Service']);
        $this->assertDatabaseHas('locations', ['name' => 'Cumilla']);

        $category = JobCategory::where('name', 'Public Service')->firstOrFail();
        $division = Location::where('name', 'Cumilla')->firstOrFail();
        $this->post(route('admin.catalog.categories.store'), [
            'name' => 'Public Administration',
            'parent_id' => $category->id,
        ])->assertRedirect();
        $this->post(route('admin.catalog.locations.store'), [
            'name' => 'Cumilla District',
            'parent_id' => $division->id,
        ])->assertRedirect();
        $district = Location::where('name', 'Cumilla District')->firstOrFail();
        $this->post(route('admin.catalog.locations.store'), [
            'name' => 'Laksam',
            'parent_id' => $district->id,
        ])->assertRedirect();

        $this->assertDatabaseHas('job_categories', [
            'name' => 'Public Administration',
            'parent_id' => $category->id,
        ]);
        $this->assertDatabaseHas('locations', [
            'name' => 'Laksam',
            'parent_id' => $district->id,
            'level' => 'upazila',
        ]);
        $this->delete(route('admin.catalog.categories.destroy', $category))->assertSessionHasErrors('category');
        $this->delete(route('admin.catalog.locations.destroy', $division))->assertSessionHasErrors('location');
    }

    public function test_bangladesh_location_seeder_is_complete_and_idempotent(): void
    {
        $this->seed(\Database\Seeders\BangladeshLocationSeeder::class);
        $this->seed(\Database\Seeders\BangladeshLocationSeeder::class);

        $this->assertDatabaseCount('locations', 568);
        $this->assertSame(8, Location::where('level', 'division')->count());
        $this->assertSame(64, Location::where('level', 'district')->count());
        $this->assertSame(495, Location::where('level', 'upazila')->count());
        $this->assertDatabaseHas('locations', [
            'name' => 'Savar',
            'level' => 'upazila',
            'parent_id' => Location::where('name', 'Dhaka')->where('level', 'district')->value('id'),
        ]);
    }

    public function test_job_form_stores_only_subcategories_and_areas_under_the_selected_parents(): void
    {
        $employer = $this->createEmployer();
        $category = JobCategory::where('name', 'Bank')->whereNull('parent_id')->firstOrFail();
        $subcategory = JobCategory::create(['name' => 'Retail Banking', 'parent_id' => $category->id]);
        $division = Location::where('name', 'Dhaka')->whereNull('parent_id')->firstOrFail();
        $division->update(['level' => 'division']);
        $district = Location::create(['name' => 'Dhaka', 'parent_id' => $division->id, 'level' => 'district']);
        Location::create(['name' => 'Savar', 'parent_id' => $district->id, 'level' => 'upazila']);
        $otherDivision = Location::create(['name' => 'Test Division', 'level' => 'division']);
        $company = Company::create([
            'name' => 'Test Banking Company',
            'type' => 'private',
            'phone' => '01712345678',
            'user_id' => $employer->id,
            'created_by' => $employer->id,
        ]);
        $company->forceFill(['phone_verified_at' => now()])->save();
        $validJob = [
            'company_id' => $company->id,
            'title' => 'Retail Banking Officer',
            'category' => $category->name,
            'subcategory' => $subcategory->name,
            'job_type' => 'Full-time',
            'location' => $division->name,
            'district' => $district->name,
            'upazila' => 'Savar',
            'description' => str_repeat('Support customers and branch banking operations. ', 2),
            'deadline' => now()->addWeek()->toDateString(),
        ];

        $this->actingAs($employer)
            ->post(route('jobs.store'), $validJob)
            ->assertRedirect(route('dashboard'));

        $job = Job::where('title', 'Retail Banking Officer')->firstOrFail();
        $this->assertSame('Dhaka, Dhaka, Savar', $job->location_label);
        $this->assertSame('Bank / Retail Banking', $job->category_label);

        $this->post(route('jobs.store'), array_merge($validJob, [
            'title' => 'Mismatched Location Job',
            'location' => $otherDivision->name,
        ]))->assertSessionHasErrors('district');
        $this->assertDatabaseMissing('jobs', ['title' => 'Mismatched Location Job']);
    }

    public function test_categories_and_locations_assigned_to_jobs_cannot_be_deleted(): void
    {
        $admin = User::create([
            'name' => 'Catalog Admin',
            'email' => 'catalog-delete-admin@example.test',
            'password' => 'Password123!',
            'role' => 'admin',
        ]);
        $admin->forceFill(['email_verified_at' => now()])->save();
        $job = $this->createJob($this->createEmployer(), [
            'category' => 'Private',
            'location' => 'Dhaka',
        ]);

        $this->actingAs($admin)
            ->delete(route('admin.catalog.categories.destroy', JobCategory::where('name', 'Private')->firstOrFail()))
            ->assertSessionHasErrors('category');
        $this->delete(route('admin.catalog.locations.destroy', Location::where('name', 'Dhaka')->firstOrFail()))
            ->assertSessionHasErrors('location');

        $this->assertDatabaseHas('jobs', ['id' => $job->id]);
        $this->assertDatabaseHas('job_categories', ['name' => 'Private']);
        $this->assertDatabaseHas('locations', ['name' => 'Dhaka']);
    }

    public function test_admin_can_publish_articles_while_drafts_and_scheduled_articles_stay_private(): void
    {
        $admin = User::create([
            'name' => 'Article Admin',
            'email' => 'article-admin@example.test',
            'password' => 'Password123!',
            'role' => 'admin',
        ]);
        $admin->forceFill(['email_verified_at' => now()])->save();
        $jobSeeker = User::create([
            'name' => 'Article Candidate',
            'email' => 'article-candidate@example.test',
            'password' => 'Password123!',
            'role' => 'job_seeker',
        ]);
        $jobSeeker->forceFill(['email_verified_at' => now()])->save();

        $this->actingAs($jobSeeker)->get(route('admin.articles.index'))->assertForbidden();

        $this->actingAs($admin)->post(route('admin.articles.store'), [
            'title' => 'Finding Your First Job',
            'excerpt' => 'Practical career guidance for new job seekers.',
            'body' => 'Prepare a focused CV, research each employer, and practise clear interview answers.',
            'status' => 'published',
        ])->assertRedirect(route('admin.articles.index'));

        $article = Article::where('title', 'Finding Your First Job')->firstOrFail();
        $this->assertSame('finding-your-first-job', $article->slug);
        $this->get(route('articles.index'))->assertOk()->assertSee($article->title);
        $this->get(route('articles.show', $article))->assertOk()->assertSee($article->body);

        $this->actingAs($admin)->put(route('admin.articles.update', $article), [
            'title' => $article->title,
            'slug' => $article->slug,
            'excerpt' => $article->excerpt,
            'body' => '<script>alert("unsafe")</script> This content must remain escaped on the public page.',
            'status' => 'published',
        ])->assertRedirect(route('admin.articles.index'));
        $this->get(route('articles.show', $article->fresh()))
            ->assertOk()
            ->assertDontSee('<script>', false)
            ->assertSee('&lt;script&gt;', false);

        $this->post(route('admin.articles.store'), [
            'title' => 'Finding Your First Job',
            'body' => 'A second article with the same title uses a distinct safe public URL.',
            'status' => 'draft',
        ])->assertRedirect(route('admin.articles.index'));
        $this->assertDatabaseHas('articles', ['slug' => 'finding-your-first-job-2']);

        $this->actingAs($admin)->post(route('admin.articles.store'), [
            'title' => 'Draft Career Notes',
            'body' => 'This draft remains private until it is approved for publication.',
            'status' => 'draft',
        ])->assertRedirect(route('admin.articles.index'));

        $draft = Article::where('title', 'Draft Career Notes')->firstOrFail();
        $this->get(route('articles.show', $draft))->assertNotFound();
        $this->get(route('articles.index'))->assertDontSee($draft->title);

        $scheduled = Article::create([
            'title' => 'Scheduled Career Advice',
            'slug' => 'scheduled-career-advice',
            'body' => 'This article will appear only after its scheduled publication time.',
            'status' => 'published',
            'published_at' => now()->addDay(),
        ]);
        $this->get(route('articles.show', $scheduled))->assertNotFound();
    }

    public function test_newsletter_subscription_requires_consent_and_email_confirmation(): void
    {
        Mail::fake();

        $this->post(route('newsletter.subscribe'), [
            'email' => ' Reader@Example.test ',
        ])->assertSessionHasErrors('consent');

        $this->post(route('newsletter.subscribe'), [
            'email' => ' Reader@Example.test ',
            'consent' => '1',
        ])->assertRedirect(route('newsletter.pending'));

        $subscriber = NewsletterSubscriber::firstOrFail();
        $this->assertSame('reader@example.test', $subscriber->email);
        $this->assertFalse($subscriber->is_active);
        $this->assertNull($subscriber->confirmed_at);
        Mail::assertSent(NewsletterConfirmationMail::class);

        $confirmationMail = Mail::sent(NewsletterConfirmationMail::class)->first();
        $this->get($confirmationMail->confirmationUrl)->assertRedirect(route('newsletter.confirmed'));
        $this->assertDatabaseHas('newsletter_subscribers', [
            'id' => $subscriber->id,
            'is_active' => true,
        ]);
        $this->get($confirmationMail->confirmationUrl)->assertNotFound();
    }

    public function test_newsletter_campaign_goes_only_to_confirmed_subscribers_and_unsubscribe_is_confirmed(): void
    {
        $admin = User::create([
            'name' => 'Newsletter Admin',
            'email' => 'newsletter-admin@example.test',
            'password' => 'Password123!',
            'role' => 'admin',
        ]);
        $admin->forceFill(['email_verified_at' => now()])->save();
        $activeSubscriber = NewsletterSubscriber::create([
            'email' => 'active-reader@example.test',
            'is_active' => true,
            'subscribed_at' => now(),
            'confirmed_at' => now(),
        ]);
        NewsletterSubscriber::create([
            'email' => 'pending-reader@example.test',
            'is_active' => false,
            'subscribed_at' => now(),
        ]);
        Mail::fake();

        $this->actingAs($admin)
            ->get(route('admin.newsletter.index'))
            ->assertOk()
            ->assertSee('active-reader@example.test')
            ->assertSee('pending-reader@example.test');
        $this->post(route('admin.newsletter.send'), [
            'subject' => 'Career opportunities',
            'body' => 'New career resources are available for this month.',
        ])->assertRedirect();

        Mail::assertSent(NewsletterCampaignMail::class, 1);
        $campaign = Mail::sent(NewsletterCampaignMail::class)->first();
        $this->assertTrue($campaign->hasTo('active-reader@example.test'));
        $this->assertFalse($campaign->hasTo('pending-reader@example.test'));

        $unsubscribeUrl = URL::signedRoute('newsletter.unsubscribe.prompt', [
            'subscriber' => $activeSubscriber->id,
        ]);
        $this->get($unsubscribeUrl)->assertOk()->assertSee('Confirm unsubscribe');
        $this->assertDatabaseHas('newsletter_subscribers', ['id' => $activeSubscriber->id, 'is_active' => true]);
        $this->post($unsubscribeUrl)->assertRedirect(route('newsletter.unsubscribed'));
        $this->assertDatabaseHas('newsletter_subscribers', [
            'id' => $activeSubscriber->id,
            'is_active' => false,
        ]);
    }

    public function test_admin_can_manage_safe_scheduled_ad_banners_in_public_placements(): void
    {
        Storage::fake('local');
        $admin = User::create([
            'name' => 'Ad Admin',
            'email' => 'ad-admin@example.test',
            'password' => 'Password123!',
            'role' => 'admin',
        ]);
        $admin->forceFill(['email_verified_at' => now()])->save();
        $jobSeeker = User::create([
            'name' => 'Ad Candidate',
            'email' => 'ad-candidate@example.test',
            'password' => 'Password123!',
            'role' => 'job_seeker',
        ]);
        $jobSeeker->forceFill(['email_verified_at' => now()])->save();

        $this->actingAs($jobSeeker)->get(route('admin.advertisements.index'))->assertForbidden();

        $this->actingAs($admin)->post(route('admin.advertisements.store'), [
            'title' => 'Homepage Sponsor',
            'target_url' => 'https://sponsor.example.test/careers',
            'alt_text' => 'Explore sponsor career opportunities',
            'placement' => 'home_top',
            'is_active' => 1,
            'image' => UploadedFile::fake()->image('sponsor.png'),
        ])->assertRedirect(route('admin.advertisements.index'));

        $homeAd = Advertisement::where('title', 'Homepage Sponsor')->firstOrFail();
        $this->get(route('home'))
            ->assertOk()
            ->assertSee($homeAd->target_url)
            ->assertSee($homeAd->alt_text)
            ->assertSee('rel="sponsored noopener noreferrer"', false);
        $this->get(route('advertisements.image', $homeAd))->assertOk();
        Storage::disk('local')->assertExists($homeAd->image_path);

        $this->post(route('admin.advertisements.store'), [
            'title' => 'Unsafe Sponsor',
            'target_url' => 'javascript:alert(1)',
            'alt_text' => 'Unsafe link',
            'placement' => 'home_top',
            'is_active' => 1,
            'image' => UploadedFile::fake()->image('unsafe.png'),
        ])->assertSessionHasErrors('target_url');
        $this->assertDatabaseMissing('advertisements', ['title' => 'Unsafe Sponsor']);

        $this->delete(route('admin.advertisements.destroy', $homeAd))->assertRedirect();
        Storage::disk('local')->assertMissing($homeAd->image_path);
    }

    public function test_only_admins_can_edit_homepage_copy_and_changes_are_public(): void
    {
        $admin = User::create([
            'name' => 'Settings Admin',
            'email' => 'settings-admin@example.test',
            'password' => 'Password123!',
            'role' => 'admin',
        ]);
        $admin->forceFill(['email_verified_at' => now()])->save();
        $jobSeeker = User::create([
            'name' => 'Settings Candidate',
            'email' => 'settings-candidate@example.test',
            'password' => 'Password123!',
            'role' => 'job_seeker',
        ]);
        $jobSeeker->forceFill(['email_verified_at' => now()])->save();

        $this->actingAs($jobSeeker)->get(route('admin.site-settings.edit'))->assertForbidden();

        $this->actingAs($admin)
            ->put(route('admin.site-settings.update'), [
                'hero_eyebrow_en' => 'Build your future',
                'hero_eyebrow_bn' => 'আপনার ভবিষ্যৎ গড়ুন',
                'hero_title_en' => 'Find meaningful work',
                'hero_title_bn' => 'অর্থবহ কাজ খুঁজুন',
                'hero_subtitle_en' => 'Explore verified opportunities across Bangladesh.',
                'hero_subtitle_bn' => 'বাংলাদেশের যাচাইকৃত চাকরির সুযোগ খুঁজুন।',
                'featured_jobs_heading_en' => 'Editor picks',
                'featured_jobs_heading_bn' => 'সম্পাদকের বাছাই',
                'latest_jobs_heading_en' => 'Recently posted roles',
                'latest_jobs_heading_bn' => 'সাম্প্রতিক চাকরি',
            ])
            ->assertRedirect();

        $this->withHeader('referer', route('home'))
            ->get(route('language', 'bn'))
            ->assertRedirect(route('home'));

        $this->get(route('home'))
            ->assertOk()
            ->assertSee('অর্থবহ কাজ খুঁজুন')
            ->assertSee('বাংলাদেশের যাচাইকৃত চাকরির সুযোগ খুঁজুন।')
            ->assertSee('সম্পাদকের বাছাই')
            ->assertSee('সাম্প্রতিক চাকরি')
            ->assertSee('<html lang="bn">', false);

        $this->withHeader('referer', route('home'))
            ->get(route('language', 'en'))
            ->assertRedirect(route('home'));
        $this->get(route('home'))
            ->assertOk()
            ->assertSee('Find meaningful work')
            ->assertSee('Explore verified opportunities across Bangladesh.')
            ->assertSee('Editor picks')
            ->assertSee('Recently posted roles')
            ->assertSee('<html lang="en">', false);

        $this->assertSame('Find meaningful work', SiteSetting::current()->hero_title);
        $this->assertDatabaseHas('admin_audit_logs', [
            'actor_id' => $admin->id,
            'action' => 'admin.site-settings.update',
            'method' => 'PUT',
            'status_code' => 302,
        ]);
        $this->get(route('admin.analytics.index'))->assertOk()->assertSee('Activity by day');
        $this->get(route('admin.audit-logs.index'))->assertOk()->assertSee('admin.site-settings.update');
    }

    public function test_locale_switch_translates_navigation_and_validation_feedback(): void
    {
        $this->withHeader('referer', route('home'))
            ->get(route('language', 'en'))
            ->assertRedirect(route('home'));
        $this->get(route('home'))
            ->assertOk()
            ->assertSee('<html lang="en">', false)
            ->assertSee('Find jobs');

        $this->withHeader('referer', route('home'))
            ->get(route('language', 'bn'))
            ->assertRedirect(route('home'));
        $this->get(route('home'))
            ->assertOk()
            ->assertSee('<html lang="bn">', false)
            ->assertSee('চাকরি খুঁজুন');

        $employer = $this->createEmployer();
        $this->actingAs($employer)
            ->withSession(['locale' => 'bn'])
            ->post(route('jobs.store'), [])
            ->assertSessionHasErrors(['company_id']);

        $this->withSession(['locale' => 'en'])
            ->post(route('jobs.store'), [])
            ->assertSessionHasErrors(['company_id']);
        $this->assertStringContainsString('required', session('errors')->getBag('default')->first('company_id'));
    }

    private function createEmployer(): User
    {
        $user = User::create([
            'name' => 'Test Employer',
            'email' => Str::uuid().'@example.test',
            'password' => 'Password123!',
            'role' => 'employer',
        ]);
        $user->forceFill(['email_verified_at' => now()])->save();

        return $user;
    }

    private function createJob(User $employer, array $attributes = []): Job
    {
        $title = $attributes['title'] ?? 'Software Engineer';
        $company = Company::create([
            'name' => 'Test Company',
            'type' => 'private',
            'phone' => '01712345678',
            'user_id' => $employer->id,
            'created_by' => $employer->id,
        ]);
        $company->forceFill(['phone_verified_at' => now()])->save();

        return Job::create(array_merge([
            'employer_id' => $employer->id,
            'company_id' => $company->id,
            'company_name' => 'Test Company',
            'title' => $title,
            'slug' => Str::slug($title).'-'.Str::lower(Str::random(6)),
            'category' => 'Technology',
            'job_type' => 'Full-time',
            'location' => 'Dhaka',
            'description' => str_repeat('A detailed job description. ', 2),
            'deadline' => now()->addDays(10)->toDateString(),
            'status' => 'published',
        ], $attributes));
    }
}
