@extends('components.layouts.about')

@section('content')
    <div id="about" class="prose dark:prose-invert mx-auto">
    <h1 class="accent-green text-center text-3xl font-bold">About Kod</h1>

    <section class="mb-8">
        <h2 class="mb-4 text-2xl font-semibold">Our Story</h2>
        <p class="mb-4">
            Kod began with a simple idea: the digital world needed a smarter way to connect people with actions. As developers and creators,
            we faced the challenges of managing multiple links, maintaining a digital presence, and staying organized. We envisioned a
            platform that would simplify digital management for everyone.
        </p>
        <p class="mb-4">
            What started as a solution for our own needs has grown into a robust platform that empowers thousands of users to streamline
            their digital presence. Kod isn't just another link management tool – it's a complete digital action system that simplifies
            complexity.
        </p>
    </section>

    <section class="mb-8">
        <h2 class="mb-4 text-2xl font-semibold">What We Do</h2>
        <p class="mb-4">
            At Kod, we've redefined digital actions. Our platform converts complex URLs and digital actions into simple, memorable Kods.
            Whether it's a business sharing multiple links through a Hub, an influencer managing their social media, or an educator
            organizing resources, Kod makes it effortless.
        </p>
        <p class="mb-4">
            Our features—from intuitive QR code systems to comprehensive analytics—are designed with one purpose: to make digital
            management accessible and efficient for everyone.
        </p>
    </section>

    <section class="mb-8">
        <h2 class="mb-4 text-2xl font-semibold">Our Values</h2>
        <ul class="list-inside list-disc space-y-2">
            <li>
                <strong>Simplicity First:</strong> We believe powerful tools shouldn't be complicated. Everything we build prioritizes an intuitive user experience.
            </li>
            <li>
                <strong>Security Always:</strong> We adhere to the highest security standards to safeguard your Kods and data.
            </li>
            <li>
                <strong>User Empowerment:</strong> Our features, from customizable Hubs to detailed analytics, are built to put users in control of their digital presence.
            </li>
            <li>
                <strong>Continuous Innovation:</strong> The digital landscape is ever-evolving, and so are we. We continually enhance our platform with features that matter.
            </li>
        </ul>
    </section>

    <section class="mb-8">
        <h2 class="mb-4 text-2xl font-semibold">Looking Forward</h2>
        <p class="mb-4">
            We're just getting started. Our future plans include advanced AI capabilities, more robust team collaboration tools,
            and seamless integration options. We're committed to growing alongside our users' needs.
        </p>
        <p class="mb-4">
            Whether you're an individual creator, a growing business, or a large organization, we're here to make your digital presence
            more effective and manageable. Join us in shaping a more connected digital world.
        </p>
    </section>

    <section class="mb-8">
        <h2 class="mb-4 text-2xl font-semibold">Join Us</h2>
        <p class="mb-4">
            Ready to revolutionize your digital presence? Start creating your Kods today
            at <a href="{{ config('app.url') }}" class="link-green hover:text-green-600 dark:hover:text-green-400">
                {{ config('app.url') }}
            </a>.
            For business inquiries or partnership opportunities, contact us at
            <a href="mailto:hello@kod.to" class="link-green hover:text-green-600 dark:hover:text-green-400">hello@kod.to</a>.
        </p>
    </section>
</div>
@endsection
