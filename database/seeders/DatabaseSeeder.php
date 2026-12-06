<?php
namespace Database\Seeders;

use App\Models\Job;
use App\Models\JobCategory;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder {
 public function run(): void {
  $this->call(BangladeshLocationSeeder::class);

  $admin=User::firstOrCreate(['email'=>'admin@alljobcircular.com'],['name'=>'Portal Admin','password'=>'Password123!','role'=>'admin']);
  $admin->forceFill(['email_verified_at'=>now()])->save();
  $employer=User::firstOrCreate(['email'=>'employer@alljobcircular.com'],['name'=>'Demo Employer','password'=>'Password123!','role'=>'employer','company_name'=>'ABC Technologies']);
  if (!$employer->company_name) $employer->update(['company_name'=>'ABC Technologies']);
  $employer->forceFill(['email_verified_at'=>now()])->save();
  $candidate=User::firstOrCreate(['email'=>'jobseeker@alljobcircular.com'],['name'=>'Demo Candidate','password'=>'Password123!','role'=>'job_seeker']);
  $candidate->update([
   'phone'=>'01800000001',
   'education'=>'BSc in Computer Science, Demo University',
   'work_experience'=>'Junior web developer at a sample software company.',
   'skills'=>'PHP, Laravel, MySQL, Git',
   'is_profile_visible_to_employers'=>true,
   'is_profile_public'=>true,
  ]);
  $candidate->forceFill(['email_verified_at'=>now(),'is_active'=>true])->save();

  $demoEmployers = [
   ['name'=>'Demo Employer 02','email'=>'demo.employer02@example.test','company'=>'Demo Banking Group','category'=>'Bank','title'=>'Junior Account Support (Demo)','location'=>'Dhaka'],
   ['name'=>'Demo Employer 03','email'=>'demo.employer03@example.test','company'=>'Demo Learning Academy','category'=>'Education','title'=>'Assistant Teacher (Demo)','location'=>'Dhaka'],
   ['name'=>'Demo Employer 04','email'=>'demo.employer04@example.test','company'=>'Demo Engineering Works','category'=>'Engineering','title'=>'Junior Civil Engineer (Demo)','location'=>'Chattogram'],
   ['name'=>'Demo Employer 05','email'=>'demo.employer05@example.test','company'=>'Demo Care Hospital','category'=>'Healthcare','title'=>'Staff Nurse (Demo)','location'=>'Sylhet'],
   ['name'=>'Demo Employer 06','email'=>'demo.employer06@example.test','company'=>'Demo Global Foundation','category'=>'International','title'=>'Program Coordinator (Demo)','location'=>'Dhaka'],
   ['name'=>'Demo Employer 07','email'=>'demo.employer07@example.test','company'=>'Demo Community Foundation','category'=>'NGO','title'=>'Community Program Officer (Demo)','location'=>'Rajshahi'],
   ['name'=>'Demo Employer 08','email'=>'demo.employer08@example.test','company'=>'Demo Retail Group','category'=>'Private','title'=>'Customer Support Executive (Demo)','location'=>'Khulna'],
  ];

  foreach ($demoEmployers as $index => $demo) {
   $demoEmployer = User::updateOrCreate(['email'=>$demo['email']],[
    'name'=>$demo['name'],
    'password'=>'Password123!',
    'role'=>'employer',
    'phone'=>sprintf('017000000%02d',$index + 2),
    'company_name'=>$demo['company'],
    'company_website'=>'https://example.test',
    'company_description'=>'Sample employer profile for portal demonstration purposes.',
    'is_active'=>true,
   ]);
   $demoEmployer->forceFill(['email_verified_at'=>now()])->save();

   JobCategory::firstOrCreate(['name'=>$demo['category'], 'parent_id'=>null]);
   $slug = 'demo-employer-'.sprintf('%02d',$index + 2);
   Job::updateOrCreate(['slug'=>$slug],[
    'employer_id'=>$demoEmployer->id,
    'company_name'=>$demo['company'],
    'title'=>$demo['title'],
    'slug'=>$slug,
    'category'=>$demo['category'],
    'job_type'=>'Full-time',
    'location'=>$demo['location'],
    'salary'=>'৳৩০,০০০ - ৳৪৫,০০০',
    'vacancies'=>1,
    'education'=>'Bachelor degree or relevant professional qualification',
    'experience'=>'1-3 years',
    'description'=>'This is a sample job posting for demonstration purposes only.',
    'requirements'=>'Relevant skills, clear communication, and a willingness to learn.',
    'deadline'=>now()->addDays(30),
    'status'=>'published',
    'featured'=>false,
   ]);
  }

  $demoCandidates = [
   ['name'=>'Demo Ayesha Rahman','skills'=>'Laravel, PHP, MySQL, REST APIs','education'=>'BSc in Computer Science, Demo University','experience'=>'Backend developer with 3 years of sample experience.'],
   ['name'=>'Demo Mahmud Hasan','skills'=>'UI design, Figma, HTML, CSS','education'=>'BFA in Graphic Design, Demo College','experience'=>'Product designer with 4 years of sample experience.'],
   ['name'=>'Demo Nusrat Jahan','skills'=>'Teaching, Mathematics, Lesson Planning','education'=>'MSc in Mathematics, Demo University','experience'=>'Mathematics teacher with 2 years of sample experience.'],
   ['name'=>'Demo Tanvir Ahmed','skills'=>'Civil Engineering, AutoCAD, Site Safety','education'=>'BSc in Civil Engineering, Demo Institute','experience'=>'Site engineer with 3 years of sample experience.'],
   ['name'=>'Demo Farzana Akter','skills'=>'Patient Care, Nursing, Clinical Records','education'=>'Diploma in Nursing, Demo Medical College','experience'=>'Registered nurse with 5 years of sample experience.'],
   ['name'=>'Demo Imran Hossain','skills'=>'Sales, Customer Relations, CRM','education'=>'BBA in Marketing, Demo University','experience'=>'Sales representative with 2 years of sample experience.'],
   ['name'=>'Demo Sadia Islam','skills'=>'Project Coordination, Reporting, Excel','education'=>'BA in Development Studies, Demo University','experience'=>'Program assistant with 3 years of sample experience.'],
   ['name'=>'Demo Rafiq Uddin','skills'=>'Digital Marketing, SEO, Content Writing','education'=>'BBA in Marketing, Demo College','experience'=>'Digital marketer with 2 years of sample experience.'],
   ['name'=>'Demo Jannatul Ferdous','skills'=>'Accounting, Bookkeeping, Excel','education'=>'MCom in Accounting, Demo University','experience'=>'Accounts assistant with 4 years of sample experience.'],
  ];

  foreach ($demoCandidates as $index => $demo) {
   $candidateNumber = $index + 2;
   $demoCandidate = User::updateOrCreate(['email'=>sprintf('demo.candidate%02d@example.test',$candidateNumber)],[
    'name'=>$demo['name'],
    'password'=>'Password123!',
    'role'=>'job_seeker',
    'phone'=>sprintf('018000000%02d',$candidateNumber),
    'education'=>$demo['education'],
    'work_experience'=>$demo['experience'],
    'skills'=>$demo['skills'],
    'is_profile_visible_to_employers'=>true,
    'is_profile_public'=>true,
    'is_active'=>true,
   ]);
   $demoCandidate->forceFill(['email_verified_at'=>now()])->save();
  }
  Job::firstOrCreate(['slug'=>'sample-marketing-executive'],[
   'employer_id'=>$employer->id,'company_name'=>'ABC Technologies','title'=>'Marketing Executive',
   'category'=>'Marketing','job_type'=>'Full-time','location'=>'Dhaka','salary'=>'৳২৫,০০০ - ৳৩৫,০০০',
   'vacancies'=>2,'education'=>'Bachelor degree','experience'=>'1-2 years',
   'description'=>'We are looking for a motivated marketing executive to support campaigns, research and customer engagement.',
   'requirements'=>'Good communication skills; basic digital marketing knowledge.','deadline'=>now()->addDays(20),
   'status'=>'published','featured'=>true
  ]);

  $demoJobs = [
   'Bank' => ['title'=>'Junior Relationship Officer','company_name'=>'Demo Bank','job_type'=>'Full-time','location'=>'Dhaka','salary'=>'৳২৮,০০০ - ৳৪০,০০০','education'=>'Bachelor degree','experience'=>'0-2 years','description'=>'Support customer relationships and help the branch team deliver reliable banking services. This sample listing is for demonstration purposes.','requirements'=>'Clear communication, customer service skills, and a bachelor degree.'],
   'Education' => ['title'=>'Assistant Teacher - Mathematics','company_name'=>'Demo Learning Academy','job_type'=>'Full-time','location'=>'Dhaka','salary'=>'৳২২,০০০ - ৳৩০,০০০','education'=>'Bachelor degree','experience'=>'1-3 years','description'=>'Help students build strong mathematics skills through engaging lessons and supportive classroom activities. This sample listing is for demonstration purposes.','requirements'=>'Subject knowledge, classroom communication, and a bachelor degree.'],
   'Engineering' => ['title'=>'Junior Civil Engineer','company_name'=>'Demo Engineering Works','job_type'=>'Full-time','location'=>'Chattogram','salary'=>'৳৩৫,০০০ - ৳৫০,০০০','education'=>'BSc in Civil Engineering','experience'=>'1-2 years','description'=>'Assist with site coordination, project documentation, and routine quality checks. This sample listing is for demonstration purposes.','requirements'=>'Civil engineering degree, teamwork, and willingness to visit project sites.'],
   'Government' => ['title'=>'Office Assistant (Demo)','company_name'=>'Demo Public Service Office','job_type'=>'Full-time','location'=>'Dhaka','salary'=>'৳১৮,০০০ - ৳২৪,০০০','education'=>'HSC','experience'=>'0-1 years','description'=>'Support day-to-day office administration, document handling, and visitor coordination. This sample listing is for demonstration purposes and is not an official government vacancy.','requirements'=>'HSC or equivalent, basic computer skills, and organized record keeping.'],
   'Healthcare' => ['title'=>'Staff Nurse','company_name'=>'Demo Care Hospital','job_type'=>'Full-time','location'=>'Sylhet','salary'=>'৳২৮,০০০ - ৳৩৮,০০০','education'=>'Diploma in Nursing','experience'=>'1-3 years','description'=>'Provide attentive patient care and work with the clinical team to maintain a safe, supportive environment. This sample listing is for demonstration purposes.','requirements'=>'Recognized nursing qualification, patient-care skills, and professional registration.'],
   'IT' => ['title'=>'Junior Software Developer','company_name'=>'ABC Technologies','job_type'=>'Remote','location'=>'Remote','salary'=>'৳৪০,০০০ - ৳৬০,০০০','education'=>'BSc in Computer Science or equivalent','experience'=>'0-2 years','description'=>'Contribute to web application features, review code with the team, and help improve product quality. This sample listing is for demonstration purposes.','requirements'=>'Foundational programming skills, problem solving, and willingness to learn.'],
   'International' => ['title'=>'Program Coordinator','company_name'=>'Demo Global Foundation','job_type'=>'Full-time','location'=>'Dhaka','salary'=>'৳৩৫,০০০ - ৳৪৮,০০০','education'=>'Bachelor degree','experience'=>'2-4 years','description'=>'Coordinate project activities, maintain partner communication, and prepare clear progress updates. This sample listing is for demonstration purposes.','requirements'=>'Project coordination, written communication, and English proficiency.'],
   'Marketing' => ['title'=>'Digital Marketing Associate','company_name'=>'ABC Technologies','job_type'=>'Full-time','location'=>'Dhaka','salary'=>'৳২৮,০০০ - ৳৪০,০০০','education'=>'Bachelor degree','experience'=>'1-2 years','description'=>'Support digital campaigns, prepare performance reports, and help grow audience engagement. This sample listing is for demonstration purposes.','requirements'=>'Basic digital marketing knowledge, writing skills, and attention to detail.'],
   'NGO' => ['title'=>'Community Program Officer','company_name'=>'Demo Community Foundation','job_type'=>'Full-time','location'=>'Rajshahi','salary'=>'৳৩০,০০০ - ৳৪২,০০০','education'=>'Bachelor degree','experience'=>'1-3 years','description'=>'Coordinate community activities and help track program outcomes with local partners. This sample listing is for demonstration purposes.','requirements'=>'Community engagement, reporting skills, and willingness to travel locally.'],
   'Private' => ['title'=>'Customer Support Executive','company_name'=>'Demo Retail Group','job_type'=>'Full-time','location'=>'Khulna','salary'=>'৳২২,০০০ - ৳৩২,০০০','education'=>'HSC or Bachelor degree','experience'=>'0-2 years','description'=>'Respond to customer questions, resolve routine service issues, and keep accurate support records. This sample listing is for demonstration purposes.','requirements'=>'Friendly communication, patience, and basic computer skills.'],
   'Sales' => ['title'=>'Sales Representative','company_name'=>'Demo Consumer Goods','job_type'=>'Full-time','location'=>'Barishal','salary'=>'৳২৫,০০০ - ৳৩৮,০০০','education'=>'HSC or Bachelor degree','experience'=>'1-3 years','description'=>'Build customer relationships, explain product options, and support the regional sales team. This sample listing is for demonstration purposes.','requirements'=>'Communication skills, customer focus, and ability to work toward sales targets.'],
  ];

  foreach ($demoJobs as $category => $job) {
   JobCategory::firstOrCreate(['name'=>$category, 'parent_id'=>null]);

   $slug = 'demo-'.Str::slug($category.'-'.$job['title']);
   Job::updateOrCreate(['slug'=>$slug], array_merge($job, [
    'employer_id'=>$employer->id,
    'category'=>$category,
    'slug'=>$slug,
    'vacancies'=>1,
    'deadline'=>now()->addDays(30),
    'status'=>'published',
    'featured'=>true,
   ]));
  }
 }
}
