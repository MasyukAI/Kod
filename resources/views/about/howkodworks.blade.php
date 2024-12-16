@extends('components.layouts.howkodworks')

@section('content')
    <div id="how-kod-works" class="p-6">
        <h1 class="mb-10 text-center text-3xl font-bold">How Kod Works</h1>

        <section class="mb-8">
            <h2 class="mb-4 text-2xl font-semibold">A Revolutionary Approach to Digital Management</h2>
            <p class="mb-4">
                Welcome to
                <strong>Kod</strong>
                – where simplicity meets power in digital communication and action management. Whether you're a business
                owner, influencer, educator, or simply someone looking to streamline your online presence, Kod offers an
                intuitive and versatile platform to manage your digital interactions effortlessly.
            </p>
            <p class="mb-4">
                At its core, Kod transforms the way you create, manage, and execute your digital presence through unique
                identifiers called
                <strong>Kods</strong>
                . Let's explore how Kod works and how it can revolutionize your digital interactions.
            </p>
        </section>

        <section class="mb-8">
            <h2 class="mb-4 text-2xl font-semibold">1. Creating Your Kod</h2>
            <p class="mb-4">
                A
                <strong>Kod</strong>
                is a unique, customizable identifier that serves as a gateway to various digital actions. Spelled with a
                "K" to signify its unique identity, a Kod can range from 5 to 33 characters, comprising letters,
                numbers, and specific symbols. For example:
            </p>
            <ul class="list-inside list-disc space-y-2">
                <li><code>cheesypeesy</code></li>
                <li><code>wondersky</code></li>
                <li><code>artschool</code></li>
                <li><code>crzymind</code></li>
            </ul>
            <p class="mt-4">
                To denote a Kod, simply wrap it in angle brackets like so:
                <code>&lt;thisisakod&gt;</code>
                . This straightforward approach ensures that your Kod is easily recognizable and memorable.
            </p>
        </section>

        <section class="mb-8">
            <h2 class="mb-4 text-2xl font-semibold">2. Structure of Kods: Parents and Subs</h2>
            <p class="mb-4">
                Kods can be organized hierarchically to create a structured and scalable digital ecosystem:
            </p>
            <ul class="list-inside list-disc space-y-2">
                <li>
                    <strong>Parent Kod:</strong>
                    The main identifier, such as
                    <code>crzymind</code>
                    or
                    <code>us/freedom</code>
                    , can include a country prefix to signify nationality or any other preferred attribute.
                </li>
                <li>
                    <strong>Sub Kod:</strong>
                    Extensions of the parent Kod, separated by a forward slash, like
                    <code>crzymind/location</code>
                    or
                    <code>us/freedom/tiktok</code>
                    . Subs allow for detailed categorization without complicating the main Kod.
                </li>
            </ul>
            <p class="mt-4">
                This hierarchical structure ensures that your digital presence remains organized and easily navigable,
                no matter how expansive it grows.
            </p>
        </section>

        <section class="mb-8">
            <h2 class="mb-4 text-2xl font-semibold">3. Dynamic Actions: Bringing Your Kod to Life</h2>
            <p class="mb-4">
                Each Kod and Sub can be assigned a specific
                <strong>action</strong>
                – a task or function that gets executed when the Kod is accessed. Actions can range from opening URLs to
                connecting with messaging apps, making calls, or displaying custom messages. Here are some examples of
                actions you can assign:
            </p>
            <ul class="list-inside list-disc space-y-2">
                <li>Open URL</li>
                <li>Connect with WhatsApp</li>
                <li>Make a Call</li>
                <li>Display a Message</li>
                <li>Compose an Email</li>
            </ul>
            <p class="mt-4">
                The system ensures that each action is secure and functional by verifying URLs, preventing malicious
                activities, and validating inputs. This guarantees that every Kod action performs reliably and safely.
            </p>
        </section>

        <section class="mb-8">
            <h2 class="mb-4 text-2xl font-semibold">4. Seamless Management and Instant Updates</h2>
            <p class="mb-4">
                One of Kod's standout features is the ability to manage and update your Kods and their actions in
                real-time. Whether you need to switch actions, update URLs, or deactivate a Kod, changes are reflected
                instantly across the globe without any delay. This is a significant advantage over traditional methods
                like DNS changes, which can take time to propagate.
            </p>
            <p class="mb-4">
                Additionally, Kod caches actions to ensure lightning-fast execution. When you make a change, the cache
                is immediately invalidated, ensuring users always access the most current and accurate information.
            </p>
        </section>

        <section class="mb-8">
            <h2 class="mb-4 text-2xl font-semibold">5. Presets: Simplifying Common Actions</h2>
            <p class="mb-4">
                To make the process even easier, Kod offers
                <strong>presets</strong>
                – predefined configurations that automatically create subs and assign actions for popular platforms. For
                instance, selecting a Facebook preset will generate a sub like
                <code>crzymind/facebook</code>
                , which automatically links to your Facebook profile.
            </p>
            <p class="mb-4">
                Presets ensure consistency and save you time by handling the technical details. If a platform updates
                its URL structure, Kod automatically adjusts the preset to maintain seamless functionality, ensuring
                your Kods always direct users to the correct destination.
            </p>
        </section>

        <section class="mb-8">
            <h2 class="mb-4 text-2xl font-semibold">6. Enhanced Security Features</h2>
            <p class="mb-4">
                Security is paramount at Kod. Each Kod can be protected with a
                <strong>passcode</strong>
                or
                <strong>password</strong>
                , ensuring that only authorized users can manage or access its actions. Additionally, our rate limiter
                prevents abuse by restricting excessive attempts to access or modify Kods.
            </p>
            <p class="mb-4">
                All sensitive information, including passcodes and passwords, is securely hashed and stored following
                industry-standard security practices, safeguarding your digital assets from unauthorized access.
            </p>
        </section>

        <section class="mb-8">
            <h2 class="mb-4 text-2xl font-semibold">7. Multiple Access Points: Flexibility at Your Fingertips</h2>
            <p class="mb-4">
                Kod offers various ways to access and execute your Kods, ensuring maximum flexibility and convenience:
            </p>
            <ul class="list-inside list-disc space-y-2">
                <li>
                    <strong>Website Portal:</strong>
                    Visit
                    <a href="/" class="link-green hover:text-green-600 dark:hover:text-green-400">
                        {{ ucfirst(config('filament.domain')) }}
                    </a>
                    , enter your Kod in the input field, and execute it instantly.
                </li>
                <li>
                    <strong>Direct Links:</strong>
                    Access your Kod directly via URLs like
                    <code>https://kod.to/powermarketing</code>
                    or
                    <code>https://kod.to/crzymind/location</code>
                    .
                </li>
                <li>
                    <strong>QR Codes:</strong>
                    Scan a unique QR code associated with your Kod to execute actions quickly and effortlessly.
                </li>
                <li>
                    <strong>Mobile App:</strong>
                    In the future, our mobile app will allow you to scan Kods using your device's camera, making
                    execution even more seamless.
                </li>
                <li>
                    <strong>Widgets and API:</strong>
                    Integrate Kod into various platforms and services through widgets or public API calls, expanding
                    your Kod's accessibility.
                </li>
            </ul>
        </section>

        <section class="mb-8">
            <h2 class="mb-4 text-2xl font-semibold">8. Hubs: Centralized Management</h2>
            <p class="mb-4">
                A
                <strong>Hub</strong>
                is a special type of Kod prefixed with the "@" symbol, such as
                <code>@crzymind</code>
                . Think of it as a centralized page where all your Subs are listed and managed, similar to services like
                Linktree. Hubs allow you to:
            </p>
            <ul class="list-inside list-disc space-y-2">
                <li>Organize your Subs in one convenient location.</li>
                <li>Customize the design and content of your Hub to reflect your brand.</li>
                <li>Display your logo and other branding elements for a professional appearance.</li>
                <li>
                    Control which Subs are visible or hidden, offering flexibility in how you present your digital
                    presence.
                </li>
            </ul>
            <p class="mt-4">
                Accessing a Hub is as simple as entering
                <code>@yourkod</code>
                on
                <a href="/" class="link-green hover:text-green-600 dark:hover:text-green-400">
                    {{ ucfirst(config('filament.domain')) }}
                </a>
                , making it easy for your audience to find and interact with all your digital channels from one place.
            </p>
        </section>

        <section class="mb-8">
            <h2 class="mb-4 text-2xl font-semibold">9. Analytics and Insights: Data-Driven Decisions</h2>
            <p class="mb-4">
                Understanding how your Kods are used is crucial for optimizing your digital strategy. Kod offers
                comprehensive
                <strong>Analytics</strong>
                and
                <strong>AI-Driven Insights</strong>
                to provide you with valuable data:
            </p>
            <ul class="list-inside list-disc space-y-2">
                <li>
                    <strong>Basic Analytics:</strong>
                    Track the time, location, IP, and device information of each Kod access, helping you understand your
                    audience's behavior.
                </li>
                <li>
                    <strong>Premium Analytics:</strong>
                    Enjoy advanced analytics features for free with premium Kods, offering deeper insights into your
                    digital interactions.
                </li>
                <li>
                    <strong>AI-Driven Insights:</strong>
                    Leverage artificial intelligence to analyze your data, uncover hidden patterns, and receive
                    strategic recommendations to enhance your digital presence.
                </li>
            </ul>
            <p class="mt-4">
                With Kod Analytics and Insights, you can make informed decisions, optimize your strategies, and achieve
                better results with ease.
            </p>
        </section>

        <section class="mb-8">
            <h2 class="mb-4 text-2xl font-semibold">10. Join the Kod Community</h2>
            <p class="mb-4">
                Kod is more than just a platform – it's a thriving community of innovators, creators, and
                forward-thinkers. By joining Kod, you gain access to:
            </p>
            <ul class="list-inside list-disc space-y-2">
                <li>Comprehensive onboarding features and tutorials to get you started quickly.</li>
                <li>Extensive documentation and support to help you navigate and maximize Kod's capabilities.</li>
                <li>
                    Collaborative tools for teams and organizations, enabling efficient management and shared access.
                </li>
                <li>
                    An affiliate program that seamlessly integrates with your Kods for effortless marketing and
                    referrals.
                </li>
            </ul>
            <p class="mt-4">
                Whether you're managing a single Kod or overseeing a complex digital ecosystem, Kod provides the tools
                and support you need to succeed in the digital world.
            </p>
        </section>

        <section class="mb-8">
            <h2 class="mb-4 text-2xl font-semibold">Experience the Power of Kod Today</h2>
            <p class="mb-4">
                Discover how Kod can revolutionize your digital interactions. Visit
                <a href="/" class="link-green hover:text-green-600 dark:hover:text-green-400">
                    {{ ucfirst(config('filament.domain')) }}
                </a>
                to create your first Kod, explore our features, and join a community dedicated to simplifying and
                enhancing digital communication.
            </p>
            <p class="mb-4">
                Embrace the future of digital management with Kod – where your digital presence is just a Kod away.
            </p>
        </section>
    </div>
@endsection
