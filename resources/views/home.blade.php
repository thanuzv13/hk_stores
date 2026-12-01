@extends('layouts.app')

@section('content')
    <!-- Welcome Section -->
    <section style="text-align: center; padding: 60px 0; max-width: 800px; margin: 0 auto;">
        <h1 style="font-size: 3rem; color: var(--primary-color); margin-bottom: 20px; letter-spacing: 1px;">VCD Vaishnava Songs Book</h1>
        <p style="font-size: 1.25rem; color: var(--text-color); margin-bottom: 30px; line-height: 1.7;">
            Welcome to the VCD Vaishnava Songs Book, a digital compilation dedicated to preserving and sharing the transcendental bhajans, kirtans, and prayers of the Gaudiya Vaishnava acharyas.
        </p>
        <p style="font-size: 1.1rem; color: var(--text-muted); margin-bottom: 40px; line-height: 1.6;">
            Devotional songs are not mere musical compositions; they are direct expressions of spiritual realization and loving service. This platform is designed to provide devotees and seekers with clean, distraction-free access to lyrics and translations, suitable for kirtans, home worship, yatras, and personal meditation.
        </p>
        @auth
            @if(Auth::user()->is_approved || Auth::user()->isAdmin())
                <div style="display: flex; justify-content: center; gap: 15px;">
                    <a href="{{ route('songs.index') }}" class="btn btn-primary" data-i18n="library">Songs Library</a>
                    <a href="{{ route('authors.index') }}" class="btn btn-secondary" data-i18n="authors">Browse Authors</a>
                </div>
            @else
                <div style="background-color: var(--primary-light); border: 1px solid var(--primary-color); border-radius: 12px; padding: 20px; max-width: 600px; margin: 0 auto; color: var(--text-color); font-weight: 500; text-align: center;">
                    <span style="font-size: 1.5rem; display: block; margin-bottom: 8px;">⏳ Pending Approval</span>
                    Your account is registered but is currently pending approval by the administrator. 
                    Once approved, you will have full access to browse and play songs.
                </div>
            @endif
        @else
            <div style="display: flex; justify-content: center; gap: 15px; flex-wrap: wrap;">
                <a href="{{ route('login') }}" class="btn btn-primary" style="padding: 12px 30px;">Log In to View Library</a>
                <a href="{{ route('register') }}" class="btn btn-secondary" style="padding: 12px 30px;">Register Account</a>
            </div>
        @endauth
    </section>

    <!-- Srila Prabhupada Quote Section -->
    <section class="home-quote">
        <h3 style="color: var(--primary-dark); font-size: 1.3rem; margin-bottom: 15px;">Srila Prabhupada on Devotional Music</h3>
        <p style="font-size: 1.2rem; line-height: 1.6; margin-bottom: 10px;">
            "{{ $quote }}"
        </p>
        <p style="font-weight: bold; color: var(--text-muted); font-size: 0.95rem;">
            — His Divine Grace A.C. Bhaktivedanta Swami Prabhupada
        </p>
    </section>

    <!-- Contact Us Section -->
    <section id="contact-section" style="background-color: var(--bg-card); border-radius: 16px; border: 1px solid var(--border-color); padding: 40px; margin: 60px 0; box-shadow: 0 4px 15px var(--shadow-color);">
        <h2 style="text-align: center; margin-bottom: 15px;" data-i18n="contact_us">Contact Us</h2>
        <p style="text-align: center; color: var(--text-muted); margin-bottom: 30px; max-width: 600px; margin-left: auto; margin-right: auto;">
            For feedback, corrections to lyrics, or suggesting new songs, please fill out the contact form below or email us.
        </p>

        <form action="{{ route('contact.store') }}" method="POST" style="max-width: 600px; margin: 0 auto;">
            @csrf
            <div class="form-group">
                <label for="contact-name">Name</label>
                <input type="text" id="contact-name" name="name" class="form-control" placeholder="Your Name" required>
            </div>
            <div class="form-group">
                <label for="contact-email">Email Address</label>
                <input type="email" id="contact-email" name="email" class="form-control" placeholder="yourname@gmail.com" required>
            </div>
            <div class="form-group">
                <label for="contact-subject">Subject</label>
                <input type="text" id="contact-subject" name="subject" class="form-control" placeholder="Subject">
            </div>
            <div class="form-group">
                <label for="contact-message">Message</label>
                <textarea id="contact-message" name="message" class="form-control" placeholder="Write your message here..." required></textarea>
            </div>

            <div style="text-align: center;">
                <button type="submit" class="btn btn-primary" style="padding: 12px 35px;">Submit Message</button>
            </div>
        </form>

        <div style="margin-top: 40px; text-align: center; border-top: 1px solid var(--border-color); padding-top: 30px; color: var(--text-muted);">
            <p style="margin-bottom: 5px;">Email: <a href="mailto:contact@vcdvaishnavasongs.org">contact@vcdvaishnavasongs.org</a></p>
            <p>Connect with us on social media for updates and kirtan announcements.</p>
        </div>
    </section>
@endsection
