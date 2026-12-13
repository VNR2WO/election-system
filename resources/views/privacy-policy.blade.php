<x-guest-layout title="Privacy Policy">
    <article class="max-w-4xl w-full mx-auto bg-white rounded-xl border border-slate-200 shadow-sm p-6 sm:p-8 lg:p-10">
        <header class="border-b border-slate-200 pb-6">
            <p class="text-xs font-semibold uppercase tracking-wider text-civic-700">Data Privacy Notice</p>
            <h1 class="mt-2 text-3xl font-bold text-civic-950">Privacy Policy</h1>
            <p class="mt-3 text-sm text-slate-600">
                This Privacy Policy explains how {{ $siteName }} collects, uses, stores, shares, and protects personal information
                in accordance with Republic Act No. 10173, the Data Privacy Act of 2012.
            </p>
            <p class="mt-2 text-xs text-slate-500">Last updated: December 13, 2026</p>
        </header>

        <div class="mt-8 space-y-8 text-sm leading-relaxed text-slate-700">
            <section>
                <h2 class="text-lg font-semibold text-civic-950">1. Personal Information Controller</h2>
                <p class="mt-2">
                    {{ $siteName }} is the system used by the organization operating this election candidate registry.
                    The organization is responsible for deciding how personal information is processed through this website.
                </p>
            </section>

            <section>
                <h2 class="text-lg font-semibold text-civic-950">2. Information We Collect</h2>
                <p class="mt-2">We may collect and process the following personal information:</p>
                <ul class="mt-3 list-disc pl-5 space-y-2">
                    <li>Account details such as full name, email address, password hash, role, approval status, and profile photo.</li>
                    <li>Registration and account-review details, including approval, rejection, inactivity, reviewer, and review dates.</li>
                    <li>Candidate records such as names, dates of birth, contact details, addresses, education, employment, political party, election, position, geography, biography, and candidate photos.</li>
                    <li>Security and audit information such as login activity, profile changes, account actions, and activity logs.</li>
                    <li>Essential session and security information required to operate the website and prevent unauthorized access.</li>
                </ul>
            </section>

            <section>
                <h2 class="text-lg font-semibold text-civic-950">3. How We Use Information</h2>
                <p class="mt-2">Personal information is processed to:</p>
                <ul class="mt-3 list-disc pl-5 space-y-2">
                    <li>Create, verify, approve, and manage encoder and administrator accounts.</li>
                    <li>Encode, review, update, and manage election candidate records.</li>
                    <li>Apply role-based authorization and protect the system from unauthorized access.</li>
                    <li>Maintain audit trails, activity logs, deletion requests, and account records.</li>
                    <li>Comply with legal obligations and legitimate election-management requirements.</li>
                </ul>
            </section>

            <section>
                <h2 class="text-lg font-semibold text-civic-950">4. Storage and Security</h2>
                <p class="mt-2">
                    Account and candidate information is stored in the system database. Profile and candidate photos are stored
                    in private storage rather than in a publicly accessible directory. Passwords are stored as secure hashes.
                </p>
                <p class="mt-2">
                    We use authentication, role-based access, upload validation, security headers, and activity logging to reduce
                    unauthorized access or misuse. No system can guarantee absolute security, but reasonable organizational and
                    technical safeguards are applied.
                </p>
            </section>

            <section>
                <h2 class="text-lg font-semibold text-civic-950">5. Access and Sharing</h2>
                <p class="mt-2">
                    Personal information is accessible only to authorized personnel whose duties require it. Administrators may
                    review account and candidate records, while regular encoders are limited to records and functions permitted
                    by their account role.
                </p>
                <p class="mt-2">
                    We do not sell personal information. Information may be disclosed when required by law, lawful government
                    request, court order, or an authorized election-management purpose.
                </p>
            </section>

            <section>
                <h2 class="text-lg font-semibold text-civic-950">6. Retention</h2>
                <p class="mt-2">
                    Personal information is retained only for as long as necessary for account administration, election candidate
                    management, audit, dispute resolution, and applicable legal or organizational retention requirements.
                    Records that are no longer needed will be deleted or anonymized when reasonably practicable.
                </p>
            </section>

            <section>
                <h2 class="text-lg font-semibold text-civic-950">7. Your Data Privacy Rights</h2>
                <p class="mt-2">
                    Subject to applicable law and lawful exceptions, you may request to access, correct, or inquire about your
                    personal information; object to certain processing; withdraw consent where processing is based on consent;
                    or request deletion or restriction when legally applicable.
                </p>
                <p class="mt-2">
                    Requests may be subject to identity verification and applicable retention or legal obligations. If you believe
                    your personal information has been mishandled, you may also contact the National Privacy Commission of the
                    Philippines.
                </p>
            </section>

            <section>
                <h2 class="text-lg font-semibold text-civic-950">8. Contact Information</h2>
                <p class="mt-2">
                    For questions, corrections, access requests, or complaints about personal information, contact the designated
                    Data Protection Officer or system administrator through the official contact channel maintained by the
                    organization operating this website.
                </p>
                <p class="mt-2">
                    Please include your name, account email, and a clear description of your request so it can be verified and
                    handled appropriately.
                </p>
            </section>

            <section>
                <h2 class="text-lg font-semibold text-civic-950">9. Changes to This Policy</h2>
                <p class="mt-2">
                    This Privacy Policy may be updated when the system, processing activities, legal requirements, or organizational
                    arrangements change. Material changes will be reflected by updating the “Last updated” date on this page.
                </p>
            </section>

            <section class="rounded-xl border border-civic-200 bg-civic-50 p-5">
                <h2 class="text-base font-semibold text-civic-950">Republic Act No. 10173</h2>
                <p class="mt-2">
                    This notice is intended to support compliance with Republic Act No. 10173, also known as the
                    <strong>Data Privacy Act of 2012</strong>, and its implementing rules and regulations.
                </p>
            </section>
        </div>
    </article>
</x-guest-layout>
