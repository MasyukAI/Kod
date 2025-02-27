@extends('components.layouts.about')

@section('content')
    <div class="prose dark:prose-invert mx-auto">
    <h1 class="accent-green text-center">Terms & Conditions</h1>

    <h2>1. Introduction</h2>
    <p>
        Welcome to Kod.to! These Terms and Conditions ("Terms") govern your access to and use of the Kod.to platform,
        a digital identifier management system located at<a href="/" class="link-green">kod.to</a>.
        By accessing or using our platform, you agree to be bound by these Terms. If you disagree with any part of these Terms,
        you should not use our platform.
    </p>
    <p>
        In these Terms, "Kod.to," "we," "us," and "our" refer to the company operating the Kod.to platform,
        and "you" and "your" refer to you, the user of our platform. By using our services, you also acknowledge that you have read
        our <a href="{{ route('privacy') }}" class="link-green">Privacy Policy</a>.
    </p>

    <h2>2. Service Description</h2>
    <p>
        Kod.to is a platform that allows users to create and manage unique identifiers ("Kods") ranging from 5 to 33 characters.
        Each Kod can perform one action, such as URL redirects, message displays, or connections to communication platforms.
        The platform also supports additional features, including:
    </p>
    <ul class="mb-4 list-inside list-disc space-y-2">
        <li><strong>Subs:</strong> Extensions of a Kod (e.g., 'kodname/extension') that you own and manage.</li>
        <li><strong>Hubs:</strong> Special Kods prefixed with "@" that display your Subs in a centralized page.</li>
        <li><strong>Country-specific variants:</strong> Variants of Kods that include country initials (e.g., 'us/kodname').</li>
    </ul>
    <p>
        By using any of these features, you agree to our usage terms and acknowledge that all Kods, Subs, and Hubs remain
        subject to our content policies and may be suspended or terminated for violations.
    </p>

    <h2>3. QR Code Features</h2>
    <p>
        Kod.to provides QR code generation services that include:
    </p>
    <ul class="mb-4 list-inside list-disc space-y-2">
        <li>Automatic QR code generation for Kods and Hubs</li>
        <li>Customizable QR code designs and themes</li>
        <li>Option to include logos and custom styling</li>
    </ul>
    <p class="mb-4">
        By using our QR code features, you acknowledge that:
    </p>
    <ul class="mb-4 list-inside list-disc space-y-2">
        <li>Generated QR codes are for personal or business use within legal bounds</li>
        <li>Any logos or images you upload must not infringe on third-party rights</li>
        <li>We may cache QR codes for performance but don't guarantee permanent storage</li>
        <li>QR code themes created by users may be shared within the platform community</li>
    </ul>

    <h2>4. Account Registration and Eligibility</h2>
    <p>
        To use certain features of our platform, you must register for an account and provide accurate information.
        You are responsible for maintaining the confidentiality of your credentials and all activities under your account.
    </p>
    <p>
        You must be at least 13 years old to create an account. If under 18, you must have parental consent, and they must agree to these Terms.
    </p>

    <h2>5. Kod Types and Usage</h2>
    <h3>5.1 Free Kods</h3>
    <p>
        Users receive limited free Kods upon registration, subject to usage limitations and potential deactivation after 90 days of inactivity.
        Inactivity is defined as no traffic or access to the Kod within the specified period.
    </p>
    <h3>5.2 Premium Kods</h3>
    <p>
        Premium Kods are available for purchase with additional features. They require periodic renewal to maintain ownership.
        Similar to domain purchases, all Kod purchases are final and non-refundable unless otherwise required by law.
    </p>

    <h3>5.3 Kod Ownership</h3>
    <p>Kod identifiers cannot be changed after creation. Kod.to reserves the right to reclaim Kods violating these Terms or inactive for extended periods.</p>

    <h2>6. User Conduct</h2>
    <p>Prohibited activities include, but are not limited to:</p>
    <ul>
        <li>Infringing intellectual property rights</li>
        <li>Phishing, fraud, or deceptive practices</li>
        <li>Distributing malware or harmful content</li>
        <li>Impersonation or misrepresentation</li>
        <li>Unauthorized access attempts</li>
        <li>Promotion or distribution of illegal activities</li>
        <li>Engaging in or promoting scams or fraudulent activities</li>
        <li>Sharing, hosting, or promoting pornographic or explicit adult content</li>
        <li>Hate speech, harassment, or content promoting violence or discrimination</li>
        <li>Activities that violate local, national, or international laws and regulations</li>
    </ul>
    <p>
        Kod.to has a zero-tolerance policy towards any illegal, harmful, or abusive content or behavior. Violations may result in immediate suspension or termination of accounts and associated Kods without prior notice.
    </p>

    <h2>7. Content Responsibility</h2>
    <p>
        Users are solely responsible for content linked to their Kods. Kod.to may remove content that violates these Terms without prior notice.
    </p>

    <h2>8. Analytics and Data Collection</h2>
    <p>
        Kod.to tracks access data for Kods. Premium users may access enhanced analytics and AI-driven insights.
    </p>

    <h2>9. Intellectual Property</h2>
    <p>
        The Kod.to platform is protected by copyright and trademark laws. Users retain ownership of their content but grant Kod.to a
        non-exclusive license to use it for service provision and improvement.
    </p>

    <h2>10. Payments and Renewals</h2>
    <p>
        Payment for Premium Kods is due at purchase. Renewals are required for continued ownership. All purchases are final unless otherwise required by law.
    </p>

    <h2>11. Termination</h2>
    <p>
        Kod.to reserves the right to suspend or terminate accounts for violations. Upon termination, your right to use the platform ends immediately.
    </p>

    <h2>12. Limitation of Liability</h2>
    <p>
        Kod.to is not liable for indirect damages, including loss of profits or data, resulting from use or inability to use the platform.
    </p>

    <h2>13. Indemnification</h2>
    <p>
        Users agree to indemnify Kod.to from any claims arising from their platform use or Terms violations.
    </p>

    <h2>14. Modifications to Terms</h2>
    <p>
        Kod.to may modify these Terms at any time. Continued platform use after modifications constitutes acceptance of new Terms.
    </p>

    <h2>15. Governing Law</h2>
    <p>
        These Terms are governed by the laws of the jurisdiction where Kod.to operates.
    </p>

    <h2>16. Dispute Resolution</h2>
    <p>
        Disputes shall be resolved through negotiation or binding arbitration per relevant local rules.
    </p>

    <h2>17. Severability</h2>
    <p>
        If any provision is found unenforceable, it shall be limited to the minimum extent, and the remaining Terms will stay in full effect.
    </p>

    <h2>18. Entire Agreement</h2>
    <p>
        These Terms represent the entire agreement between you and Kod.to regarding platform use, superseding all prior agreements.
    </p>

    <h2>19. Contact Information</h2>
    <p>
        For questions, contact us at:
    </p>
    <ul>
        <li>Email : <a href="mailto:support@kod.to" class="link-green">support@kod.to</a></li>
    </ul>

    <h2>20. Last Updated</h2>
    <p>27 February 2025</p>
</div>
@endsection
