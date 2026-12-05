@php
 // Structured data for Google for Jobs. Only emitted while the job is live, so Google never indexes an expired posting.
 $deadlineAt = $job->deadline_at;
 $isLive = $job->status === 'published' && $deadlineAt && $deadlineAt->isFuture();
 $typeMap = ['full-time' => 'FULL_TIME', 'part-time' => 'PART_TIME', 'contract' => 'CONTRACTOR', 'internship' => 'INTERN', 'remote' => 'FULL_TIME', 'temporary' => 'TEMPORARY'];
 $esc = fn ($v) => nl2br(e(trim((string) $v)));

 $parts = [];
 if (filled($job->description)) { $parts[] = '<p>'.$esc($job->description).'</p>'; }
 if (! empty($job->posts)) {
  $rows = collect($job->posts)->filter(fn ($p) => filled($p['title'] ?? null))->map(function ($p) {
   $line = e($p['title']);
   if (filled($p['vacancies'] ?? null)) { $line .= ' ('.e($p['vacancies']).' '.__('seats').')'; }
   if (filled($p['salary'] ?? null)) { $line .= ' — '.e($p['salary']); }
   if (filled($p['qualification'] ?? null)) { $line .= ' — '.e(__('Qualification')).': '.e($p['qualification']); }
   return '<li>'.$line.'</li>';
  });
  if ($rows->isNotEmpty()) { $parts[] = '<p><strong>'.e(__('Posts')).'</strong></p><ul>'.$rows->implode('').'</ul>'; }
 }
 foreach (['requirements' => 'Requirements', 'responsibilities' => 'Responsibilities', 'benefits' => 'Benefits'] as $field => $label) {
  if (filled($job->{$field})) { $parts[] = '<p><strong>'.e(__($label)).'</strong></p><p>'.$esc($job->{$field}).'</p>'; }
 }
 if (filled($job->age_limit)) { $parts[] = '<p><strong>'.e(__('Age limit')).':</strong> '.e($job->age_limit).'</p>'; }
 if (filled($job->application_fee)) { $parts[] = '<p><strong>'.e(__('Application fee')).':</strong> '.e($job->application_fee).'</p>'; }
 if (filled($job->apply_url)) { $parts[] = '<p><strong>'.e(__('Apply online')).':</strong> '.e($job->apply_url).'</p>'; }
 $description = implode("\n", $parts) ?: e($job->title.' — '.$job->company_name);

 $org = ['@type' => 'Organization', 'name' => $job->company_name];
 $website = $job->company?->website ?: $job->employer?->company_website;
 if ($website) { $org['sameAs'] = $website; }
 if (! $job->company?->isGovernment() && $job->employer?->company_logo_path) { $org['logo'] = route('companies.logo', $job->employer); }

 $schema = [
  '@context' => 'https://schema.org/',
  '@type' => 'JobPosting',
  'title' => $job->title,
  'description' => $description,
  'datePosted' => $job->created_at->toIso8601String(),
  'validThrough' => $deadlineAt?->toIso8601String(),
  'employmentType' => $typeMap[strtolower((string) $job->job_type)] ?? 'FULL_TIME',
  'hiringOrganization' => $org,
  'jobLocation' => ['@type' => 'Place', 'address' => array_filter([
   '@type' => 'PostalAddress',
   'addressLocality' => $job->location ?: null,
   'addressRegion' => $job->location ?: null,
   'addressCountry' => 'BD',
  ])],
  'identifier' => ['@type' => 'PropertyValue', 'name' => $job->company_name, 'value' => $job->circular_no ?: 'JK-'.$job->id],
  'directApply' => false,
  'url' => route('jobs.show', $job->slug),
 ];
 if ($job->vacancies) { $schema['totalJobOpenings'] = (int) $job->vacancies; }
 if (filled($job->education)) { $schema['educationRequirements'] = strip_tags($job->education); }
 if (filled($job->experience)) { $schema['experienceRequirements'] = strip_tags($job->experience); }
 if ($job->salary_min || $job->salary_max) {
  $schema['baseSalary'] = ['@type' => 'MonetaryAmount', 'currency' => 'BDT', 'value' => array_filter([
   '@type' => 'QuantitativeValue',
   'minValue' => $job->salary_min ? (float) $job->salary_min : null,
   'maxValue' => $job->salary_max ? (float) $job->salary_max : null,
   'unitText' => 'MONTH',
  ])];
 }

 $breadcrumb = ['@context' => 'https://schema.org', '@type' => 'BreadcrumbList', 'itemListElement' => array_values(array_filter([
  ['@type' => 'ListItem', 'position' => 1, 'name' => __('Home'), 'item' => route('home')],
  ['@type' => 'ListItem', 'position' => 2, 'name' => __('Jobs'), 'item' => route('jobs.index')],
  $job->category ? ['@type' => 'ListItem', 'position' => 3, 'name' => __($job->category), 'item' => route('jobs.index', ['category' => $job->category])] : null,
  ['@type' => 'ListItem', 'position' => $job->category ? 4 : 3, 'name' => $job->title],
 ]))];
 $flags = JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT;
@endphp
@if($isLive)
<script type="application/ld+json">{!! json_encode($schema, $flags) !!}</script>
@endif
<script type="application/ld+json">{!! json_encode($breadcrumb, $flags) !!}</script>
