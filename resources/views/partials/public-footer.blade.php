<!-- Footer -->
<footer>
    <div class="container">
        <div class="row g-4">
            <div class="col-lg-4">
                <h5>{{ $settings['site_name'] ?? 'মাদ্রাসা ম্যানেজমেন্ট' }}</h5>
                <p class="small" style="line-height:1.8;">ইসলামিক শিক্ষা ও আধুনিক প্রযুক্তির সমন্বয়ে গড়ে তোলা
                    সর্বাধুনিক মাদ্রাসা শিক্ষা প্রতিষ্ঠান।</p>
                <div class="d-flex gap-2 mt-3">
                    <a href="{{ $settings['social_facebook'] ?? '#' }}" target="_blank"
                        class="btn btn-sm btn-outline-light rounded-circle"
                        style="width:36px;height:36px;display:flex;align-items:center;justify-content:center;"><i
                            class="bi bi-facebook"></i></a>
                    <a href="{{ $settings['social_youtube'] ?? '#' }}" target="_blank"
                        class="btn btn-sm btn-outline-light rounded-circle"
                        style="width:36px;height:36px;display:flex;align-items:center;justify-content:center;"><i
                            class="bi bi-youtube"></i></a>
                    <a href="{{ $settings['social_whatsapp'] ?? '#' }}" target="_blank"
                        class="btn btn-sm btn-outline-light rounded-circle"
                        style="width:36px;height:36px;display:flex;align-items:center;justify-content:center;"><i
                            class="bi bi-whatsapp"></i></a>
                </div>
            </div>
            <div class="col-lg-2 col-6">
                <h5>দ্রুত লিংক</h5>
                <ul class="list-unstyled">
                    <li class="mb-2"><a href="/"><i class="bi bi-chevron-right small me-1"></i>হোম</a></li>
                    <li class="mb-2"><a href="{{ route('public.about') }}"><i
                                class="bi bi-chevron-right small me-1"></i>আমাদের সম্পর্কে</a></li>
                    <li class="mb-2"><a href="{{ route('public.gallery') }}"><i
                                class="bi bi-chevron-right small me-1"></i>গ্যালারি</a></li>
                    <li class="mb-2"><a href="{{ route('public.contact') }}"><i
                                class="bi bi-chevron-right small me-1"></i>যোগাযোগ</a></li>
                </ul>
            </div>
            <div class="col-lg-2 col-6">
                <h5>সেবাসমূহ</h5>
                <ul class="list-unstyled">
                    <li class="mb-2"><a href="{{ route('public.admission') }}"><i
                                class="bi bi-chevron-right small me-1"></i>অনলাইন ভর্তি</a></li>
                    <li class="mb-2"><a href="{{ route('results.search') }}"><i
                                class="bi bi-chevron-right small me-1"></i>ফলাফল</a></li>
                    <li class="mb-2"><a href="{{ url('/login') }}"><i
                                class="bi bi-chevron-right small me-1"></i>লগইন</a></li>
                    <li class="mb-2"><a href="{{ route('portal.login') }}"><i
                                class="bi bi-chevron-right small me-1"></i>শিক্ষার্থী পোর্টাল</a></li>
                    <li class="mb-2"><a href="{{ route('public.staff_recruitment.form') }}"><i
                                class="bi bi-chevron-right small me-1"></i>নিয়োগ / ক্যারিয়ার</a></li>
                    <li class="mb-2"><a href="{{ route('public.staff_recruitment.track') }}"><i
                                class="bi bi-search small me-1"></i>চাকরি আবেদন ট্র্যাকিং</a></li>
                </ul>
            </div>
            <div class="col-lg-4">
                <h5>যোগাযোগ</h5>
                <ul class="list-unstyled">
                    <li class="mb-2"><i
                            class="bi bi-geo-alt text-warning me-2"></i>{{ $settings['address'] ?? 'ঠিকানা' }}</li>
                    <li class="mb-2"><i
                            class="bi bi-telephone text-warning me-2"></i>{{ $settings['phone'] ?? 'ফোন নম্বর' }}</li>
                    <li class="mb-2"><i class="bi bi-envelope text-warning me-2"></i>{{ $settings['email'] ?? 'ইমেইল' }}
                    </li>
                </ul>
            </div>
        </div>
        <div class="footer-bottom text-center">
            <small>&copy; {{ date('Y') }} {{ $settings['site_name'] ?? '' }} | সর্বস্বত্ব সংরক্ষিত | ডিজাইন ও
                ডেভেলপমেন্ট ❤️</small>
        </div>
    </div>
</footer>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
    window.addEventListener('scroll', () => { const n = document.getElementById('mainNav'); if (n) n.classList.toggle('scrolled', window.scrollY > 50); });
</script>