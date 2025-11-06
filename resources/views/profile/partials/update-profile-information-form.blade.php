<section>
    <header>
        <h2 class="text-lg font-medium text-gray-900 dark:text-gray-100">
            {{ __('Profile Information') }}
        </h2>

        <p class="mt-1 text-sm text-gray-600 dark:text-gray-400">
            {{ __("Update your account's profile information and resume details.") }}
        </p>
    </header>

    <form method="post" action="{{ route('profile.update') }}" class="mt-6 space-y-6">
        @csrf
        @method('patch')

        <div>
            <x-input-label for="name" :value="__('Name')" />
            <x-text-input id="name" name="name" type="text" class="mt-1 block w-full" :value="old('name', $user->name)" required autofocus autocomplete="name" />
            <x-input-error class="mt-2" :messages="$errors->get('name')" />
        </div>

        <div>
            <x-input-label for="email" :value="__('Email')" />
            <x-text-input id="email" name="email" type="email" class="mt-1 block w-full" :value="old('email', $user->email)" required autocomplete="username" />
            <x-input-error class="mt-2" :messages="$errors->get('email')" />

            @if ($user instanceof \Illuminate\Contracts\Auth\MustVerifyEmail && ! $user->hasVerifiedEmail())
                <div>
                    <p class="text-sm mt-2 text-gray-800 dark:text-gray-200">
                        {{ __('Your email address is unverified.') }}

                        <button form="send-verification" class="underline text-sm text-gray-600 dark:text-gray-400 hover:text-gray-900 dark:hover:text-gray-100 rounded-md focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 dark:focus:ring-offset-gray-800">
                            {{ __('Click here to re-send the verification email.') }}
                        </button>
                    </p>

                    @if (session('status') === 'verification-link-sent')
                        <p class="mt-2 font-medium text-sm text-green-600 dark:text-green-400">
                            {{ __('A new verification link has been sent to your email address.') }}
                        </p>
                    @endif
                </div>
            @endif
        </div>

        <hr class="my-6 border-gray-200 dark:border-gray-700">

        <div class="mt-4">
            <x-input-label for="full_name" :value="__('Full Name (Display)')" />
            <x-text-input id="full_name" name="full_name" type="text" class="mt-1 block w-full" :value="old('full_name', $user->full_name)" />
        </div>

        <div class="mt-4">
            <x-input-label for="title" :value="__('Title (e.g., Database Administrator)')" />
            <x-text-input id="title" name="title" type="text" class="mt-1 block w-full" :value="old('title', $user->title)" />
        </div>

        <div class="mt-4">
            <x-input-label for="phone" :value="__('Phone Number')" />
            <x-text-input id="phone" name="phone" type="text" class="mt-1 block w-full" :value="old('phone', $user->phone)" />
        </div>

        <div class="mt-4">
            <x-input-label for="career_objective" :value="__('Career Objective')" />
            <x-textarea-input id="career_objective" name="career_objective" class="mt-1 block w-full" rows="5">{{ old('career_objective', $user->career_objective) }}</x-textarea-input>
        </div>

        <div class="mt-4">
            <x-input-label for="education" :value="__('Education')" />
            <x-textarea-input id="education" name="education" class="mt-1 block w-full" rows="5">{{ old('education', $user->education) }}</x-textarea-input>
        </div>

        <div class="mt-4">
            <x-input-label for="internship" :value="__('Internship')" />
            <x-textarea-input id="internship" name="internship" class="mt-1 block w-full" rows="5">{{ old('internship', $user->internship) }}</x-textarea-input>
        </div>

        <div class="mt-4">
            <x-input-label for="skills" :value="__('Skills')" />
            <x-textarea-input id="skills" name="skills" class="mt-1 block w-full" rows="5">{{ old('skills', $user->skills) }}</x-textarea-input>
        </div>

        <div class="mt-4">
            <x-input-label for="references_text" :value="__('References')" />
            <x-textarea-input id="references_text" name="references_text" class="mt-1 block w-full" rows="5">{{ old('references_text', $user->references_text) }}</x-textarea-input>
        </div>
        
        <div class="flex items-center gap-4">
            <x-primary-button>{{ __('Save') }}</x-primary-button>

            @if (session('status') === 'profile-updated')
                <p
                    x-data="{ show: true }"
                    x-show="show"
                    x-transition
                    x-init="setTimeout(() => show = false, 2000)"
                    class="text-sm text-gray-600 dark:text-gray-400"
                >{{ __('Saved.') }}</p>
            @endif
        </div>
    </form>
</section>