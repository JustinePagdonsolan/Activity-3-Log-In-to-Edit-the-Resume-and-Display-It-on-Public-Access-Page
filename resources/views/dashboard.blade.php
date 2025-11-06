<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
                {{ __('My Resume') }}
            </h2>
            
            <a href="{{ route('profile.edit') }}" class="inline-flex items-center px-4 py-2 bg-white dark:bg-gray-800 border border-gray-300 dark:border-gray-500 rounded-md font-semibold text-xs text-gray-700 dark:text-gray-300 uppercase tracking-widest shadow-sm hover:bg-gray-50 dark:hover:bg-gray-700 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 dark:focus:ring-offset-gray-800 disabled:opacity-25 transition ease-in-out duration-150">
                Edit Resume
            </a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            
            <div class="shell" style="margin-top: 0;">
                <div class="resume-wrapper">
                    <aside class="widget left" aria-label="Profile">
                        <img class="profile-img" src="/formal.jpg.jpeg" alt="Profile photo">
                        
                        <div class="name">{{ $user->full_name ?? $user->name }}</div>
                        <div class="title">{{ $user->title }}</div>

                        <div class="bio">
                            <strong style="display:block; margin-bottom:6px;">Quick Bio</strong>
                            <span style="font-size:14px; color:var(--left-sub);">BS Computer Science graduate focused on database administration, performance tuning, and data integrity. Calm under pressure and detail-oriented.</span>
                        </div>
                        <div class="badges" aria-hidden="true">
                            <div class="badge">SQL</div>
                            <div class="badge">MySQL</div>
                            <div class="badge">Postgres</div>
                            <div class="badge">AWS</div>
                        </div>
                        <div class="mini" style="margin-top:14px;">
                            <div style="display:flex; gap:10px; align-items:center;">
                                <i class="ri-timer-line" style="font-size:18px; color:rgba(255,255,255,0.95)"></i>
                                <div style="font-size:13px; color:var(--left-sub);">Available: Immediately</div>
                            </div>
                            <div style="font-weight:700; color:#fff; font-size:13px;">Entry</div>
                        </div>
                        <div class="mini" style="margin-top:10px;">
                            <div style="display:flex; gap:10px; align-items:center;">
                                <i class="ri-award-line" style="font-size:18px; color:rgba(255,255,255,0.95)"></i>
                                <div style="font-size:13px; color:var(--left-sub);">GPA: 1st Class</div>
                            </div>
                            <div style="font-weight:700; color:#fff; font-size:13px;">Honors</div>
                        </div>
                        <div style="margin-top:16px;">
                            <div class="sub-badge" style="background: rgba(255,255,255,0.06); color: #fff; display:inline-block; padding:6px 10px; border-radius:999px; font-weight:600; font-size:13px;">Contact</div>
                            <div class="contact-list" aria-label="Contact information">
                                <a href="mailto:{{ $user->email }}"><i class="ri-mail-line"></i> {{ $user->email }}</a>
                                <a href="tel:{{ $user->phone }}"><i class="ri-phone-line"></i> {{ $user->phone }}</a>
                                <a href="#" title="Location"><i class="ri-map-pin-line"></i> Sto. Domingo, Bauan</a>
                            </div>
                        </div>
                    </aside>

                    <main class="widget right" aria-label="Resume content">
                        <div class="section-card" role="region" aria-labelledby="obj">
                            <div class="h-emoji"><i class="ri-target-line"></i> 🎯 <strong style="font-weight:700; margin-left:6px;">Career Objective</strong></div>
                            <p id="obj">{{ $user->career_objective }}</p>
                        </div>
                        <div class="section-card" role="region" aria-labelledby="edu">
                            <div class="h-emoji"><i class="ri-graduation-cap-line"></i> 🎓 <strong style="font-weight:700; margin-left:6px;">Education</strong></div>
                            <p id="edu">{!! $user->education !!}</p>
                        </div>
                        <div class="section-card" role="region" aria-labelledby="intern">
                            <div class="h-emoji"><i class="ri-briefcase-line"></i> 💼 <strong style="font-weight:700; margin-left:6px;">Internship Experience</strong></div>
                            <p id="intern">{!! $user->internship !!}</p>
                        </div>
                        <div class="section-card" role="region" aria-labelledby="sandr">
                            <div class="h-emoji"><i class="ri-tools-line"></i> 🧰 <strong style="font-weight:700; margin-left:6px;">Skills & References</strong></div>
                            <div class="two-grid" id="sandr">
                                <div>
                                    <div class="sub-badge" style="background: rgba(15,76,129,0.08); color: var(--accent);">Special Skills</div>
                                    <p>{!! nl2br(e($user->skills)) !!}</p>
                                </div>
                                <div>
                                    <div class="sub-badge" style="background: rgba(11,95,154,0.06); color: var(--accent-2);">References</div>
                                    <p>{!! nl2br(e($user->references_text)) !!}</p>
                                </div>
                            </div>
                        </div>
                        <div style="text-align:center; margin-top:10px;" class="small">Last updated: {{ $user->updated_at->format('F j, Y') }}</div>
                    </main>
                </div>
            </div>
            </div>
    </div>

    @push('styles')
    <style>
        :root{
            --navy: #061633;
            --accent: #0f4c81;
            --accent-2: #0b5f9a;
            --card: #ffffff;
            --bg-soft: #eaf2fb;
            --text: #072033;
            --muted: #5f798c;
            --left-text: rgba(255,255,255,0.98);
            --left-sub: rgba(210,235,255,0.9);
            --badge-bg: rgba(255,255,255,0.06);
        }
        .shell { max-width: 1100px; margin: 64px auto; padding: 20px; position: relative; z-index: 1; }
        .resume-wrapper { display: grid; grid-template-columns: 360px 1fr; gap: 28px; align-items:start; }
        .widget { border-radius: 18px; padding: 0; position: relative; overflow: visible; }
        .left {
            background: linear-gradient(180deg, var(--accent), var(--accent-2));
            color: var(--left-text);
            padding: 28px 22px;
            border-radius: 18px;
            box-shadow: 0 18px 44px rgba(2,18,36,0.22);
            border: 1px solid rgba(255,255,255,0.03);
        }
        .profile-img { width: 150px; height: 150px; border-radius: 50%; object-fit: cover; border: 6px solid rgba(255,255,255,0.14); box-shadow: 0 12px 34px rgba(2,18,36,0.28); display:block; margin: 6px auto 12px; }
        .left .name { font-family: "Georgia", serif; font-size:22px; font-weight:700; color:var(--left-text); text-align:center; margin-top:6px; text-shadow: 0 2px 8px rgba(0,0,0,0.25); }
        .left .title { font-size:13px; text-transform:uppercase; color:var(--left-sub); letter-spacing:1px; text-align:center; margin-top:6px; }
        .bio { margin-top:14px; background: rgba(255,255,255,0.03); padding: 12px 14px; border-radius: 12px; color: var(--left-sub); font-size: 14px; line-height: 1.6; text-align:center; box-shadow: inset 0 -6px 14px rgba(0,0,0,0.06); }
        .badges { display:flex; gap:10px; justify-content:center; margin-top:14px; flex-wrap:wrap; }
        .badge { background: var(--badge-bg); color: #fff; padding:8px 12px; border-radius: 999px; font-weight:600; font-size:13px; border: 1px solid rgba(255,255,255,0.04); box-shadow: 0 6px 18px rgba(0,0,0,0.14); }
        .contact-list { margin-top:16px; color: var(--left-sub); font-size:14px; line-height:1.8; text-align:left; padding: 0 10px; }
        .contact-list a { color: rgba(225,240,255,0.98); text-decoration:none; display:flex; gap:10px; align-items:center; }
        .contact-list a:hover { text-decoration:underline; color: #fff; }
        .contact-list i { color: rgba(255,255,255,0.92); font-size:16px; width:20px; text-align:center; }
        .mini { margin-top:16px; background: rgba(255,255,255,0.04); padding:10px 12px; border-radius:12px; color: var(--left-sub); font-size:14px; display:flex; align-items:center; gap:10px; justify-content:space-between; border: 1px solid rgba(255,255,255,0.03); }
        .right { background: #fff; padding: 28px 32px; border-radius: 18px; }
        .dark .right { background: #111827; } /* Dark mode for right panel */
        .section-card { background: #f9fafb; border-radius: 14px; padding: 18px 20px; margin-bottom: 18px; }
        .dark .section-card { background: #1f2937; } /* Dark mode for cards */
        .h-emoji { display:flex; align-items:center; gap:12px; font-size:20px; margin:0 0 8px; color: var(--navy); font-weight:600; }
        .dark .h-emoji { color: #f3f4f6; } /* Dark mode text */
        .h-emoji i { font-size:22px; color:var(--accent); }
        .section-card p, .section-card li { font-size:16px; line-height:1.75; color: var(--text); text-align: justify; }
        .dark .section-card p, .dark .section-card li { color: #d1d5db; } /* Dark mode text */
        .two-grid { display:grid; grid-template-columns:1fr 1fr; gap:18px; }
        .sub-badge { display:inline-block; padding: 4px 10px; border-radius: 6px; font-weight: 600; margin-bottom: 10px; }
        .small { font-size:13px; color:var(--muted); text-align:center; margin-top:6px; }
        @media (max-width: 920px) { .resume-wrapper { grid-template-columns: 1fr; gap:16px; } .left { order: 2; } .right { order: 1; } }
    </style>
    @endpush

    @push('styles')
    <link href="https://cdn.jsdelivr.net/npm/remixicon@4.1.0/fonts/remixicon.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
    @endpush

</x-app-layout>