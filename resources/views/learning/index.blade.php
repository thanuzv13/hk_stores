@extends('layouts.app')

@section('title', 'Learning Hub - Vaishnava Songs')

@section('content')
    <h1 class="section-title">Devotional Learning Hub</h1>
    <p style="text-align: center; color: var(--text-muted); max-width: 600px; margin: -20px auto 40px auto;">
        Learn how to play the harmonium, beat the mridanga, lead congregational kirtan, and follow a structured path of devotional music.
    </p>

    <!-- Navigation Tabs -->
    <div class="learning-tabs">
        <button class="learning-tab-btn active" data-tab="beginner">🟢 Beginner Path</button>
        <button class="learning-tab-btn" data-tab="harmonium">🎹 Harmonium</button>
        <button class="learning-tab-btn" data-tab="mridanga">🥁 Mridanga</button>
        <button class="learning-tab-btn" data-tab="kirtan">🪕 Kirtan Guide</button>
    </div>

    <!-- Beginner Path Panel -->
    <div id="learning-beginner" class="learning-content-panel active">
        <div class="guide-step">
            <h3 style="color: var(--primary-saffron-dark);">Step 1: The Core Mantras</h3>
            <p style="margin-top: 10px; color: var(--text-dark);">
                Before learning complex bhajans, every devotee starts by mastering the basic chants that form the foundation of Gaudiya Vaishnava daily worship.
            </p>
            <ul style="margin-top: 15px; padding-left: 20px; color: var(--text-muted); display: flex; flex-direction: column; gap: 8px;">
                <li><strong>Srila Prabhupada Pranati:</strong> Offers respect to the Founder-Acharya who brought kirtan to the world.</li>
                <li><strong>Pancha Tattva Maha Mantra:</strong> <em>Jaya Sri-Krishna-Chaitanya Prabhu-Nityananda Sri-Advaita Gadadhara Srivasadi-Gaura-Bhakta-Vrinda</em>. (Chanted before the Mahamantra to request mercy).</li>
                <li><strong>Hare Krishna Mahamantra:</strong> The ultimate mantra for consciousness purification.</li>
            </ul>
        </div>

        <div class="guide-step">
            <h3 style="color: var(--primary-saffron-dark);">Step 2: Basic Daily Prayers</h3>
            <p style="margin-top: 10px; color: var(--text-dark);">
                Once you can comfortably chant the basic mantras, begin learning the primary songs sung daily in temples:
            </p>
            <ul style="margin-top: 15px; padding-left: 20px; color: var(--text-muted); display: flex; flex-direction: column; gap: 8px;">
                <li><a href="{{ route('songs.show', 'sri-guru-vandana') }}" style="font-weight: 600;">Sri Guru Vandana</a> (Beginner, Bengali) - Sung daily during Guru Puja.</li>
                <li><a href="{{ route('songs.show', 'gaura-arati') }}" style="font-weight: 600;">Gaura Arati</a> (Beginner, Bengali) - Sung in the evening.</li>
                <li><a href="{{ route('songs.show', 'sri-gurvastakam') }}" style="font-weight: 600;">Sri Gurvastakam</a> (Intermediate, Sanskrit) - Sung during Mangala Arati in the early morning.</li>
            </ul>
        </div>
    </div>

    <!-- Harmonium Panel -->
    <div id="learning-harmonium" class="learning-content-panel">
        <div class="guide-step">
            <h3 style="color: var(--primary-saffron-dark);">The Sargam (Indian Notes Scale)</h3>
            <p style="margin-top: 10px; color: var(--text-dark);">
                The harmonium is a keyboard instrument powered by bellows. In Indian classical music, we use the Sargam notes instead of Western C-D-E notes:
            </p>
            <div style="background-color: var(--primary-saffron-light); border-left: 4px solid var(--primary-saffron); padding: 15px; border-radius: var(--border-radius-sm); margin-top: 15px; font-family: monospace; font-size: 1.1rem; display: inline-block;">
                Sa (C) &bull; Re (D) &bull; Ga (E) &bull; Ma (F) &bull; Pa (G) &bull; Dha (A) &bull; Ni (B) &bull; Sa (C-octave)
            </div>
        </div>

        <div class="guide-step">
            <h3 style="color: var(--primary-saffron-dark);">Basic Finger Placement</h3>
            <p style="margin-top: 10px; color: var(--text-dark);">
                For a smooth melody flow, keep your fingers curved and play with the tips.
            </p>
            <ul style="margin-top: 15px; padding-left: 20px; color: var(--text-muted); display: flex; flex-direction: column; gap: 8px;">
                <li>Use your <strong>thumb (1)</strong>, <strong>index finger (2)</strong>, and <strong>middle finger (3)</strong> for most transitions.</li>
                <li>Do not press keys with rigid fingers. Pump the bellows slowly and smoothly with your left hand (or right if you are left-handed) to maintain steady air supply.</li>
                <li><strong>Practice Scale exercise:</strong> Up and down: <em>Sa Re Ga Ma Pa Dha Ni Sa &rarr; Sa Ni Dha Pa Ma Ga Re Sa</em>. Repeat daily for 10 minutes.</li>
            </ul>
        </div>
    </div>

    <!-- Mridanga Panel -->
    <div id="learning-mridanga" class="learning-content-panel">
        <div class="guide-step">
            <h3 style="color: var(--primary-saffron-dark);">Mridanga Anatomy & Basic Sounds</h3>
            <p style="margin-top: 10px; color: var(--text-dark);">
                The mridanga has two heads: the larger bass head (Baya) and the smaller treble head (Daya).
            </p>
            <ul style="margin-top: 15px; padding-left: 20px; color: var(--text-muted); display: flex; flex-direction: column; gap: 8px;">
                <li><strong>Ta:</strong> Open high-pitched strike with the index finger on the edge of the small head.</li>
                <li><strong>Ki / Ke:</strong> Closed strike with the palm/fingers flat on the small head (muting the sound).</li>
                <li><strong>Dha:</strong> Combined open strike of 'Ta' on the small head and an open bass strike on the large head.</li>
                <li><strong>Ghe:</strong> Open bass stroke on the large head.</li>
            </ul>
        </div>

        <div class="guide-step">
            <h3 style="color: var(--primary-saffron-dark);">The Kaherva Tala (8 Beats - Standard Kirtan Beat)</h3>
            <p style="margin-top: 10px; color: var(--text-dark);">
                This is the most common beat played during fast congregational kirtans. Practice chanting the mantra before playing:
            </p>
            <div style="background-color: var(--primary-saffron-light); border-left: 4px solid var(--primary-saffron); padding: 15px; border-radius: var(--border-radius-sm); margin-top: 15px; font-family: monospace; font-size: 1.1rem; text-align: center;">
                1 &bull; 2 &bull; 3 &bull; 4 &bull; 5 &bull; 6 &bull; 7 &bull; 8<br>
                <strong>Dha &bull; Ge &bull; Na &bull; Ti &bull; Na &bull; Ka &bull; Dhi &bull; Na</strong>
            </div>
        </div>
    </div>

    <!-- Kirtan Guide Panel -->
    <div id="learning-kirtan" class="learning-content-panel">
        <div class="guide-step">
            <h3 style="color: var(--primary-saffron-dark);">The Mood of Kirtan</h3>
            <p style="margin-top: 10px; color: var(--text-dark);">
                In Chaitanya Mahaprabhu's teachings, kirtan is not a musical performance, but a deep prayer.
            </p>
            <blockquote style="border-left: 4px solid var(--accent-gold); padding-left: 15px; font-style: italic; margin-top: 15px; color: var(--text-muted); font-size: 1.1rem;">
                "One should chant the holy name of the Lord in a humble state of mind, thinking oneself lower than the straw in the street; one should be more tolerant than a tree, devoid of all sense of false prestige and should be ready to offer all respect to others. In such a state of mind one can chant the holy name of the Lord constantly." — Siksastakam, Verse 3
            </blockquote>
        </div>

        <div class="guide-step">
            <h3 style="color: var(--primary-saffron-dark);">Call-and-Response Dynamics</h3>
            <p style="margin-top: 10px; color: var(--text-dark);">
                As a kirtan leader, your goal is to help the audience connect with the Holy Name.
            </p>
            <ul style="margin-top: 15px; padding-left: 20px; color: var(--text-muted); display: flex; flex-direction: column; gap: 8px;">
                <li><strong>Keep it simple:</strong> Play melodies that are easy for the audience to repeat. Avoid overly complex classical variations that make it hard to respond.</li>
                <li><strong>Control the speed:</strong> Start the kirtan slow and meditative. Gradually build up the tempo, signaling the instruments (mridanga, karatalas) when to switch to double beat.</li>
                <li><strong>Eye contact:</strong> Engage with the crowd. Kirtan is a collective meditation.</li>
            </ul>
        </div>
    </div>
@endsection
