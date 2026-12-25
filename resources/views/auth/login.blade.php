<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Portal — Smart Attendance</title>
    <link href="https://fonts.googleapis.com/css2?family=Red+Hat+Text:wght@600;700&family=Instrument+Sans:wght@400;600&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined&display=block" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-light-surface text-light-on-surface font-body antialiased">
    <main class="min-h-screen flex flex-col items-center justify-center px-page-margin py-section gap-gutter-lg">

        <section class="w-full max-w-md bg-light-surface-container-lowest border border-light-outline-variant rounded-xl shadow-lg p-gutter-xl flex flex-col gap-gutter-lg">

            <header class="flex flex-col items-center text-center gap-gutter-md">
                <div class="w-12 h-12 rounded-lg bg-light-primary-container flex items-center justify-center shadow-sm">
                    <svg width="26" height="26" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                        <path d="M12 2L4 5.5V11.5C4 16.8 7.4 21.6 12 23C16.6 21.6 20 16.8 20 11.5V5.5L12 2Z" stroke="#FFFFFF" stroke-width="2" stroke-linejoin="round"/>
                        <path d="M9 12.2L11.2 14.4L15.5 9.8" stroke="#FFFFFF" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                </div>
                <div class="flex flex-col gap-gutter-xs">
                    <h1 class="font-headline text-headline-md">Admin Portal — Smart Attendance</h1>
                    <p class="text-body-md text-light-on-surface-variant">Sign in with your administrator credentials</p>
                </div>
            </header>

            <form method="POST" action="{{ route('login') }}" class="flex flex-col gap-gutter-md">
                @csrf

                <label class="flex flex-col gap-gutter-xs">
                    <span class="font-label text-label-md">Email</span>
                    <input type="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="username" placeholder="admin@company.com"
                        class="w-full rounded-md border border-light-outline-variant bg-light-surface-container-lowest px-gutter-md py-gutter-sm text-body-md placeholder:text-light-outline focus:border-light-primary focus:outline-none">
                </label>

                <div class="flex flex-col gap-gutter-xs">
                    <label for="login-password" class="font-label text-label-md">Password</label>
                    <div class="relative flex items-center">
                        <input id="login-password" type="password" name="password" required autocomplete="current-password" placeholder="Enter your password"
                            class="w-full rounded-md border border-light-outline-variant bg-light-surface-container-lowest pl-gutter-md pr-11 py-gutter-sm text-body-md placeholder:text-light-outline focus:border-light-primary focus:outline-none">
                        <button id="toggle-password-btn" type="button" aria-label="Show password"
                            class="absolute right-2 w-8 h-8 rounded-md inline-flex items-center justify-center cursor-pointer text-light-on-surface-variant hover:bg-light-surface-container-low">
                            <span id="toggle-password-icon" class="material-symbols-outlined" style="font-size: 18px" aria-hidden="true">visibility</span>
                        </button>
                    </div>
                </div>

                @error('email')
                    <p class="text-body-md text-light-error">{{ $message }}</p>
                @enderror

                <button type="submit" class="w-full mt-gutter-xs cursor-pointer bg-light-primary-container hover:bg-light-primary text-light-on-primary-container font-label text-label-lg px-gutter-lg py-gutter-md rounded-md shadow-sm transition-colors">
                    Sign In
                </button>
            </form>
        </section>

        <footer>
            <p class="text-body-md text-light-on-surface-variant">Khusus administrator.</p>
        </footer>
    </main>

    <script>
        const input = document.getElementById('login-password');
        const button = document.getElementById('toggle-password-btn');
        const icon = document.getElementById('toggle-password-icon');

        button.addEventListener('click', () => {
            const show = input.type === 'password';
            input.type = show ? 'text' : 'password';
            icon.textContent = show ? 'visibility_off' : 'visibility';
            button.setAttribute('aria-label', show ? 'Hide password' : 'Show password');
        });
    </script>
</body>
</html>