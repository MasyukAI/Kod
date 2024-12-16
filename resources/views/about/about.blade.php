@extends('components.layouts.about')

@section('content')
    <div id="about" class="p-6">
        <h1 class="mb-6 text-center text-3xl font-bold">About</h1>

        <section class="mb-8">
            <h2 class="mb-4 text-2xl font-semibold">Our Story</h2>
            <p class="mb-4">
                At
                <strong>Kod</strong>
                , we believe in transforming the digital landscape by empowering individuals and organizations to
                effortlessly manage and share their online presence. Founded by a group of passionate innovators, Kod
                was born out of a desire to simplify digital communication and action management for everyone—from
                business owners and influencers to educators and government entities.
            </p>
            <p class="mb-4">
                Our journey began with a simple yet powerful idea: to create a platform that bridges the gap between
                technical complexity and user-friendly solutions. Today, Kod stands as a testament to our commitment to
                innovation, security, and user empowerment.
            </p>
        </section>

        <section class="mb-8">
            <h2 class="mb-4 text-2xl font-semibold">Our Mission</h2>
            <p class="mb-4">
                Our mission is to democratize digital management by providing a versatile platform that is both powerful
                and accessible. We strive to eliminate the barriers that hinder digital progress, enabling users to
                create, manage, and execute their online actions with ease and confidence.
            </p>
            <p class="mb-4">
                By leveraging cutting-edge technology and a user-centric approach, we aim to empower our users to
                harness the full potential of their digital identities, fostering creativity, efficiency, and growth in
                the ever-evolving digital world.
            </p>
        </section>

        {{-- <section class="mb-8"> --}}
        {{-- <h2 class="mb-4 text-2xl font-semibold">Meet the Team</h2> --}}
        {{-- <div class="grid grid-cols-1 gap-6 md:grid-cols-2 lg:grid-cols-3"> --}}
        {{-- <!-- Team Member 1 --> --}}
        {{-- <div class="rounded-lg bg-white p-4 shadow-md"> --}}
        {{-- <img src="/images/team/jane-doe.jpg" alt="Jane Doe" class="h-48 w-full rounded-t-lg object-cover" /> --}}
        {{-- <div class="p-4"> --}}
        {{-- <h3 class="text-xl font-semibold">Jane Doe</h3> --}}
        {{-- <p class="text-gray-600">Founder & CEO</p> --}}
        {{-- <p class="mt-2 text-gray-700"> --}}
        {{-- Jane is the visionary behind Kod, driving the company’s mission to simplify digital --}}
        {{-- management. With over a decade of experience in tech startups, she combines strategic --}}
        {{-- insight with a passion for innovation. --}}
        {{-- </p> --}}
        {{-- </div> --}}
        {{-- </div> --}}

        {{-- <!-- Team Member 2 --> --}}
        {{-- <div class="rounded-lg bg-white p-4 shadow-md"> --}}
        {{-- <img --}}
        {{-- src="/images/team/john-smith.jpg" --}}
        {{-- alt="John Smith" --}}
        {{-- class="h-48 w-full rounded-t-lg object-cover" --}}
        {{-- /> --}}
        {{-- <div class="p-4"> --}}
        {{-- <h3 class="text-xl font-semibold">John Smith</h3> --}}
        {{-- <p class="text-gray-600">Chief Technology Officer</p> --}}
        {{-- <p class="mt-2 text-gray-700"> --}}
        {{-- John leads our development team, ensuring that Kod remains at the forefront of technological --}}
        {{-- advancements. His expertise in software engineering and cybersecurity guarantees a robust --}}
        {{-- and secure platform. --}}
        {{-- </p> --}}
        {{-- </div> --}}
        {{-- </div> --}}

        {{-- <!-- Team Member 3 --> --}}
        {{-- <div class="rounded-lg bg-white p-4 shadow-md"> --}}
        {{-- <img --}}
        {{-- src="/images/team/emily-jones.jpg" --}}
        {{-- alt="Emily Jones" --}}
        {{-- class="h-48 w-full rounded-t-lg object-cover" --}}
        {{-- /> --}}
        {{-- <div class="p-4"> --}}
        {{-- <h3 class="text-xl font-semibold">Emily Jones</h3> --}}
        {{-- <p class="text-gray-600">Head of Product Design</p> --}}
        {{-- <p class="mt-2 text-gray-700"> --}}
        {{-- Emily is the creative force behind Kod’s intuitive design. Her dedication to user experience --}}
        {{-- ensures that our platform is not only powerful but also beautifully easy to use. --}}
        {{-- </p> --}}
        {{-- </div> --}}
        {{-- </div> --}}

        {{-- <!-- Team Member 4 --> --}}
        {{-- <div class="rounded-lg bg-white p-4 shadow-md"> --}}
        {{-- <img --}}
        {{-- src="/images/team/michael-brown.jpg" --}}
        {{-- alt="Michael Brown" --}}
        {{-- class="h-48 w-full rounded-t-lg object-cover" --}}
        {{-- /> --}}
        {{-- <div class="p-4"> --}}
        {{-- <h3 class="text-xl font-semibold">Michael Brown</h3> --}}
        {{-- <p class="text-gray-600">Lead Developer</p> --}}
        {{-- <p class="mt-2 text-gray-700"> --}}
        {{-- Michael spearheads the development of Kod’s core features, ensuring seamless functionality --}}
        {{-- and continuous innovation. His expertise in full-stack development is pivotal to our --}}
        {{-- platform’s success. --}}
        {{-- </p> --}}
        {{-- </div> --}}
        {{-- </div> --}}

        {{-- <!-- Team Member 5 --> --}}
        {{-- <div class="rounded-lg bg-white p-4 shadow-md"> --}}
        {{-- <img --}}
        {{-- src="/images/team/sarah-wilson.jpg" --}}
        {{-- alt="Sarah Wilson" --}}
        {{-- class="h-48 w-full rounded-t-lg object-cover" --}}
        {{-- /> --}}
        {{-- <div class="p-4"> --}}
        {{-- <h3 class="text-xl font-semibold">Sarah Wilson</h3> --}}
        {{-- <p class="text-gray-600">Marketing Director</p> --}}
        {{-- <p class="mt-2 text-gray-700"> --}}
        {{-- Sarah drives our marketing strategies, connecting Kod with users worldwide. Her innovative --}}
        {{-- campaigns and deep understanding of digital trends help us reach and engage our diverse --}}
        {{-- audience effectively. --}}
        {{-- </p> --}}
        {{-- </div> --}}
        {{-- </div> --}}

        {{-- <!-- Team Member 6 --> --}}
        {{-- <div class="rounded-lg bg-white p-4 shadow-md"> --}}
        {{-- <img --}}
        {{-- src="/images/team/david-lee.jpg" --}}
        {{-- alt="David Lee" --}}
        {{-- class="h-48 w-full rounded-t-lg object-cover" --}}
        {{-- /> --}}
        {{-- <div class="p-4"> --}}
        {{-- <h3 class="text-xl font-semibold">David Lee</h3> --}}
        {{-- <p class="text-gray-600">Customer Support Manager</p> --}}
        {{-- <p class="mt-2 text-gray-700"> --}}
        {{-- David leads our customer support team, ensuring that every user receives the assistance they --}}
        {{-- need. His commitment to excellence guarantees a positive experience for all Kod users. --}}
        {{-- </p> --}}
        {{-- </div> --}}
        {{-- </div> --}}
        {{-- </div> --}}
        {{-- </section> --}}

        <section class="mb-8">
            <h2 class="mb-4 text-2xl font-semibold">Our Values</h2>
            <ul class="list-inside list-disc space-y-2">
                <li>
                    <strong>Innovation:</strong>
                    Continuously pushing the boundaries to bring cutting-edge solutions to our users.
                </li>
                <li>
                    <strong>User-Centric:</strong>
                    Designing our platform with the needs and experiences of our users at the forefront.
                </li>
                <li>
                    <strong>Integrity:</strong>
                    Upholding the highest standards of honesty and transparency in all our endeavors.
                </li>
                <li>
                    <strong>Security:</strong>
                    Prioritizing the protection of our users’ data and ensuring a safe digital environment.
                </li>
                <li>
                    <strong>Collaboration:</strong>
                    Fostering a culture of teamwork and open communication to achieve common goals.
                </li>
                <li>
                    <strong>Excellence:</strong>
                    Striving for perfection in every aspect of our platform and services.
                </li>
            </ul>
        </section>

        <section class="mb-8">
            <h2 class="mb-4 text-2xl font-semibold">Join Our Journey</h2>
            <p class="mb-4">
                At
                <strong>Kod</strong>
                , we are more than just a platform—we are a community of forward-thinkers dedicated to revolutionizing
                digital communication. Whether you’re a developer, designer, marketer, or simply passionate about
                technology, there are countless ways to contribute and grow with us.
            </p>
            <p class="mb-4">
                Explore career opportunities, collaborate with our talented team, or become a part of the Kod community
                today. Together, we can shape the future of digital interaction.
            </p>
            {{-- <p class="mb-4"> --}}
            {{-- Discover more about us and how you can get involved at --}}
            {{-- <a href="https://kod.to" class="text-blue-500 hover:underline"><strong>kod.to</strong></a> --}}
            {{-- . --}}
            {{-- </p> --}}
        </section>
    </div>
@endsection
