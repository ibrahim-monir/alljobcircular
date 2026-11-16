<?php
namespace Database\Seeders;
use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Job;
class DatabaseSeeder extends Seeder {
 public function run(): void {
  $admin=User::firstOrCreate(['email'=>'admin@alljobcircular.com'],['name'=>'Portal Admin','password'=>'Password123!','role'=>'admin']);
  $admin->forceFill(['email_verified_at'=>now()])->save();
  $employer=User::firstOrCreate(['email'=>'employer@alljobcircular.com'],['name'=>'Demo Employer','password'=>'Password123!','role'=>'employer','company_name'=>'ABC Technologies']);
  if (!$employer->company_name) $employer->update(['company_name'=>'ABC Technologies']);
  $employer->forceFill(['email_verified_at'=>now()])->save();
  $candidate=User::firstOrCreate(['email'=>'jobseeker@alljobcircular.com'],['name'=>'Demo Candidate','password'=>'Password123!','role'=>'job_seeker']);
  $candidate->forceFill(['email_verified_at'=>now()])->save();
  Job::firstOrCreate(['slug'=>'sample-marketing-executive'],[
   'employer_id'=>$employer->id,'company_name'=>'ABC Technologies','title'=>'Marketing Executive',
   'category'=>'Marketing','job_type'=>'Full-time','location'=>'Dhaka','salary'=>'৳২৫,০০০ - ৳৩৫,০০০',
   'vacancies'=>2,'education'=>'Bachelor degree','experience'=>'1-2 years',
   'description'=>'We are looking for a motivated marketing executive to support campaigns, research and customer engagement.',
   'requirements'=>'Good communication skills; basic digital marketing knowledge.','deadline'=>now()->addDays(20),
   'status'=>'published','featured'=>true
  ]);
 }
}
