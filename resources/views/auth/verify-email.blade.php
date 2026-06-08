<!-- meta tags and other links -->
<!DOCTYPE html>
<html lang="en" data-theme="light">

<x-head/>

<body>

    <section class="auth bg-base d-flex flex-wrap">
        <div class="auth-left d-lg-block d-none">
            <div class="d-flex align-items-center flex-column h-100 justify-content-center">
                <img src="{{ asset('assets/images/auth/auth-img.png') }}" alt="" class="w-100 h-100" style="object-fit: cover;">
            </div>
        </div>
        <div class="auth-right py-32 px-24 d-flex flex-column justify-content-center">
            <div class="max-w-464-px mx-auto w-100">
                <div>
                    <a href="{{ route('dashboard') }}" class="mb-40 d-block text-decoration-none text-start">
                        <h3 class="text-dark mb-0 fw-bold">HORVAT SMASH</h3>
                        <h3 class="text-danger mb-0 fw-bold">REPAIRS</h3>
                    </a>
                    <h4 class="mb-12">Verify your Email</h4>
                    <p class="mb-32 text-secondary-light text-lg">Thanks for signing up! Before getting started, could you verify your email address by clicking on the link we just emailed to you? If you didn't receive the email, we will gladly send you another.</p>
                </div>
                
                @if (session('status') == 'verification-link-sent')
                    <div class="mb-24 fw-bold text-success-main">
                        A new verification link has been sent to the email address you provided during registration.
                    </div>
                @endif
                
                <form method="POST" action="{{ route('verification.send') }}">
                    @csrf
                    
                    <button type="submit" class="btn btn-primary text-sm btn-sm px-12 py-16 w-100 radius-12 mt-32"> Resend Verification Email</button>
                </form>

                <form method="POST" action="{{ route('logout') }}" class="mt-32 text-center text-sm">
                    @csrf
                    <button type="submit" class="bg-transparent border-0 text-primary-600 fw-semibold">Log Out</button>
                </form>

            </div>
        </div>
    </section>

<x-script />

</body>

</html>
