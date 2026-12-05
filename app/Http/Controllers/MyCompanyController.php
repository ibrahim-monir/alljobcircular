<?php

namespace App\Http\Controllers;

use App\Models\Company;
use App\Services\SmsSender;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class MyCompanyController extends Controller
{
    public function index(Request $request)
    {
        $companies = Company::manageableBy($request->user())
            ->withCount('jobs')
            ->with('owner:id,name')
            ->latest()
            ->paginate(20);

        return view('my-companies.index', compact('companies'));
    }

    public function create()
    {
        return view('my-companies.form', ['company' => new Company()]);
    }

    public function store(Request $request)
    {
        $data = $this->validated($request);
        $user = $request->user();
        $data['user_id'] = $user->role === 'admin' ? null : $user->id;
        $data['created_by'] = $user->id;

        $company = Company::create($data);

        return redirect()->route('my-companies.verify', $company)
            ->with('success', __('Company created. Verify its phone number to start posting jobs.'));
    }

    public function edit(Request $request, Company $company)
    {
        $this->authorizeCompany($request, $company);

        return view('my-companies.form', compact('company'));
    }

    public function update(Request $request, Company $company)
    {
        $this->authorizeCompany($request, $company);
        $data = $this->validated($request);

        $phoneChanged = $data['phone'] !== $company->phone;
        $company->fill($data);
        if ($phoneChanged) {
            $company->phone_verified_at = null;
            $company->otp_hash = null;
            $company->otp_expires_at = null;
            $company->otp_attempts = 0;
        }
        $company->save();

        if ($phoneChanged) {
            return redirect()->route('my-companies.verify', $company)
                ->with('success', __('Phone number changed. Please verify the new number.'));
        }

        return redirect()->route('my-companies.index')->with('success', __('Company updated.'));
    }

    public function verify(Request $request, Company $company)
    {
        $this->authorizeCompany($request, $company);

        return view('my-companies.verify', [
            'company' => $company,
            'smsReady' => SmsSender::isConfigured(),
        ]);
    }

    public function sendOtp(Request $request, Company $company, SmsSender $sms)
    {
        $this->authorizeCompany($request, $company);

        if ($company->isVerified()) {
            return back()->with('success', __('This phone number is already verified.'));
        }

        if ($company->otp_sent_at && $company->otp_sent_at->gt(now()->subSeconds(60))) {
            return back()->withErrors(['code' => __('Please wait a minute before requesting a new code.')]);
        }

        $code = (string) random_int(100000, 999999);
        $sent = $sms->send($company->phone, __('Job Khobor verification code: :code. Valid for 10 minutes.', ['code' => $code]));

        if (! $sent) {
            return back()->withErrors(['code' => __('Could not send the SMS right now. Please try again later.')]);
        }

        $company->forceFill([
            'otp_hash' => Hash::make($code),
            'otp_expires_at' => now()->addMinutes(10),
            'otp_sent_at' => now(),
            'otp_attempts' => 0,
        ])->save();

        return back()->with('success', __('A verification code has been sent to :phone.', ['phone' => $company->maskedPhone()]));
    }

    public function checkOtp(Request $request, Company $company)
    {
        $this->authorizeCompany($request, $company);
        $request->validate(['code' => 'required|digits:6']);

        if ($company->isVerified()) {
            return redirect()->route('my-companies.index')->with('success', __('This phone number is already verified.'));
        }

        if (! $company->otp_hash || ! $company->otp_expires_at || $company->otp_expires_at->isPast()) {
            return back()->withErrors(['code' => __('The code has expired. Please request a new one.')]);
        }

        if ($company->otp_attempts >= 5) {
            return back()->withErrors(['code' => __('Too many wrong attempts. Please request a new code.')]);
        }

        if (! Hash::check($request->input('code'), $company->otp_hash)) {
            $company->increment('otp_attempts');

            return back()->withErrors(['code' => __('The code is incorrect.')]);
        }

        $company->forceFill([
            'phone_verified_at' => now(),
            'otp_hash' => null,
            'otp_expires_at' => null,
            'otp_attempts' => 0,
        ])->save();

        return redirect()->route('my-companies.index')
            ->with('success', __('Phone verified! :company can now be selected when posting a job.', ['company' => $company->name]));
    }

    /** Admin-only fallback, e.g. for government offices whose phone cannot receive an OTP. */
    public function markVerified(Request $request, Company $company)
    {
        abort_unless($request->user()->role === 'admin', 403);

        $company->forceFill([
            'phone_verified_at' => now(),
            'otp_hash' => null,
            'otp_expires_at' => null,
            'otp_attempts' => 0,
        ])->save();

        return redirect()->route('my-companies.index')->with('success', __('Company marked as verified by admin.'));
    }

    private function authorizeCompany(Request $request, Company $company): void
    {
        abort_unless($company->canBeManagedBy($request->user()), 403);
    }

    private function validated(Request $request): array
    {
        $data = $request->validate([
            'name' => 'required|string|max:160',
            'phone' => 'required|string|max:20',
            'email' => 'nullable|email|max:255',
            'website' => 'nullable|url|max:255',
            'address' => 'nullable|string|max:255',
            'description' => 'nullable|string|max:2000',
        ]);

        $phone = Company::normalizePhone($data['phone']);
        if (! $phone) {
            throw \Illuminate\Validation\ValidationException::withMessages([
                'phone' => __('Enter a valid Bangladeshi mobile number, e.g. 01712345678.'),
            ]);
        }
        $data['phone'] = $phone;

        return $data;
    }
}
