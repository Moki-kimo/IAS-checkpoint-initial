<x-guest-layout>
    <form method="POST" action="{{ route('register') }}" id="registerForm">
        @csrf

        <!-- Name -->
        <div>
            <x-input-label for="name" :value="__('Name')" />
            <x-text-input id="name" class="block mt-1 w-full" type="text" name="name" :value="old('name')" required autofocus autocomplete="name" />
            <x-input-error :messages="$errors->get('name')" class="mt-2" />
        </div>

        <!-- Email Address -->
        <div class="mt-4">
            <x-input-label for="email" :value="__('Email')" />
            <x-text-input id="email" class="block mt-1 w-full" type="email" name="email" :value="old('email')" required autocomplete="username" />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <!-- Password -->
        <div class="mt-4">
            <x-input-label for="password" :value="__('Password')" />
            <x-text-input id="password" class="block mt-1 w-full"
                            type="password"
                            name="password"
                            required autocomplete="new-password" />
            
            <!-- Password Strength Meter -->
            <div class="mt-2">
                <div class="flex items-center gap-2">
                    <div class="flex-1 h-2 bg-gray-200 rounded-full overflow-hidden">
                        <div id="strengthBar" class="h-full transition-all duration-300" style="width: 0%"></div>
                    </div>
                    <span id="strengthText" class="text-sm font-medium"></span>
                </div>
                <div id="strengthFeedback" class="mt-2 text-sm text-gray-600"></div>
            </div>
            
            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <!-- Confirm Password -->
        <div class="mt-4">
            <x-input-label for="password_confirmation" :value="__('Confirm Password')" />
            <x-text-input id="password_confirmation" class="block mt-1 w-full"
                            type="password"
                            name="password_confirmation" required autocomplete="new-password" />
            <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" />
        </div>

        <div class="flex items-center justify-end mt-4">
            <a class="underline text-sm text-gray-600 hover:text-gray-900 rounded-md focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500" href="{{ route('login') }}">
                {{ __('Already registered?') }}
            </a>

            <x-primary-button class="ms-4">
                {{ __('Register') }}
            </x-primary-button>
        </div>
    </form>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const passwordInput = document.getElementById('password');
            const strengthBar = document.getElementById('strengthBar');
            const strengthText = document.getElementById('strengthText');
            const strengthFeedback = document.getElementById('strengthFeedback');
            
            passwordInput.addEventListener('input', function() {
                const password = this.value;
                const result = checkPasswordStrength(password);
                
                // Update strength bar
                strengthBar.style.width = result.percentage + '%';
                strengthBar.style.backgroundColor = result.color;
                
                // Update strength text
                strengthText.textContent = result.strength;
                strengthText.style.color = result.color;
                
                // Update feedback
                strengthFeedback.innerHTML = result.feedback.join('<br>');
            });
            
            function checkPasswordStrength(password) {
                let strength = 0;
                let feedback = [];
                
                if (password.length === 0) {
                    return {
                        strength: '',
                        percentage: 0,
                        color: '#e5e7eb',
                        feedback: []
                    };
                }
                
                // Length check
                if (password.length >= 8) {
                    strength += 20;
                } else {
                    feedback.push('• Use at least 8 characters');
                }
                
                // Lowercase check
                if (/[a-z]/.test(password)) {
                    strength += 20;
                } else {
                    feedback.push('• Include lowercase letters');
                }
                
                // Uppercase check
                if (/[A-Z]/.test(password)) {
                    strength += 20;
                } else {
                    feedback.push('• Include uppercase letters');
                }
                
                // Number check
                if (/[0-9]/.test(password)) {
                    strength += 20;
                } else {
                    feedback.push('• Include numbers');
                }
                
                // Special character check
                if (/[^A-Za-z0-9]/.test(password)) {
                    strength += 20;
                } else {
                    feedback.push('• Include special characters (!@#$%^&*)');
                }
                
                // Determine strength level
                let strengthLabel, color;
                if (strength <= 20) {
                    strengthLabel = 'Very Weak';
                    color = '#ef4444';
                } else if (strength <= 40) {
                    strengthLabel = 'Weak';
                    color = '#f97316';
                } else if (strength <= 60) {
                    strengthLabel = 'Fair';
                    color = '#eab308';
                } else if (strength <= 80) {
                    strengthLabel = 'Good';
                    color = '#22c55e';
                } else {
                    strengthLabel = 'Strong';
                    color = '#10b981';
                    feedback = ['• Excellent password!'];
                }
                
                return {
                    strength: strengthLabel,
                    percentage: strength,
                    color: color,
                    feedback: feedback
                };
            }
        });
    </script>
</x-guest-layout>