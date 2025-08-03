@php
    $setting = App\Models\Setting::first();

    $settingsSubmenuRoutes = ['systemsetting', 'socialmedia', 'mailsetting', 'dynamic_page'];

    $isSettingsSubmenuActive = in_array(Route::currentRouteName(), $settingsSubmenuRoutes);
@endphp
<style>

</style>
<aside id="layout-menu" class="layout-menu menu-vertical menu bg-menu-theme">

    <div class="app-brand demo">
        <a href="{{ route('indexPage') }}" class="app-brand-link">
            <img class="mb-3" width="140px" height="25px" src="{{ asset($setting->logo ?? 'frontend/images/logo.png') }}" alt="" />
        </a>
    </div>


    <div class="menu-inner-shadow"></div>

    <ul class="menu-inner py-1">
        {{-- <!-- Dashboards --> --}}
        <li class="menu-item {{ Request::routeIs('home') ? 'active' : '' }}">
            <a href="{{ route('home') }}" class="menu-link">
                <i class="menu-icon tf-icons bx bx-home-circle"></i>
                <div data-i18n="Basic">Dashboards</div>
            </a>
        </li>
        {{-- This is for Trainer Module in Admin Panel --}}
        <li
            class="menu-item {{ Request::routeIs('trainer.index', 'trainer.create', 'trainer.edit') ? 'active' : '' }}">
            <a href="{{ route('trainer.index') }}" class="menu-link">
                <i class="menu-icon tf-icons bx bx-user"></i>
                <div data-i18n="Basic">Trainer</div>
            </a>
        </li>

        {{-- This is for Product Module in Admin Panel --}}
        <li class="menu-item {{ Request::routeIs('product.index', 'product.create', 'product.edit') ? 'active' : '' }}">
            <a href="{{ route('product.index') }}" class="menu-link">
                <i class="bi bi-bucket menu-icon"></i>
                <div data-i18n="Basic">Product</div>
            </a>
        </li>

        {{-- This is for Testimonials Module in Admin Panel --}}
        <li
            class="menu-item {{ Request::routeIs('testimonial.index', 'testimonial.create', 'testimonial.edit') ? 'active' : '' }}">
            <a href="{{ route('testimonial.index') }}" class="menu-link">
                <i class="bi bi-file-earmark-richtext menu-icon"></i>
                <div data-i18n="Basic">Testimonials</div>
            </a>
        </li>

        {{-- This is for Question Module in Admin Panel --}}
        <li
            class="menu-item {{ Request::routeIs('question.index', 'question.option', 'option.edit', 'option.create') ? 'active' : '' }}">
            <a href="{{ route('question.index') }}" class="menu-link">
                <i class="bi bi-patch-question menu-icon"></i>
                <div data-i18n="Basic">Questions</div>
            </a>
        </li>

        {{-- This is for Subscription Module in Admin Panel --}}
        <li
            class="menu-item {{ Request::routeIs('subscription.index', 'subscription.create', 'subscription.edit') ? 'active' : '' }}">
            <a href="{{ route('subscription.index') }}" class="menu-link">
                <i class="menu-icon tf-icons bx bx-key"></i>
                <div data-i18n="Basic">Subscription Services</div>
            </a>
        </li>


        {{-- This is for Users Workout Plans Module in Admin Panel --}}
        <li class="menu-item {{ Request::routeIs('workoutplan.index', 'user.plan', 'plan.create') ? 'active' : '' }}">
            <a href="{{ route('workoutplan.index') }}" class="menu-link">
                <i class="menu-icon tf-icons bx bx-dumbbell"></i>
                <div data-i18n="Basic">Workout Plans</div>
            </a>
        </li>


        {{-- This is for Book Consultation Module in Admin Panel --}}
        <li class="menu-item {{ Request::routeIs('consultation.index') ? 'active' : '' }}">
            <a href="{{ route('consultation.index') }}" class="menu-link">
                <i class="menu-icon tf-icons bx bx-calendar"></i>
                <div data-i18n="Basic">Consultation</div>
            </a>
        </li>


        {{-- This is for Subscribes Module in Admin Panel --}}
        <li class="menu-item {{ Request::routeIs('subscribes.index') ? 'active' : '' }}">
            <a href="{{ route('subscribes.index') }}" class="menu-link">
                <i class="menu-icon tf-icons bx bx-mail-send"></i>
                <div data-i18n="Basic">Subscribes</div>
            </a>
        </li>



        <li class="menu-header small text-uppercase">
            <span class="menu-header-text">Settings</span>
        </li>
        {{-- <!-- Apps --> --}}

        <li class="menu-item {{ $isSettingsSubmenuActive ? 'active open' : '' }}">
            <a href="javascript:void(0);" class="menu-link menu-toggle">
                <i class="menu-icon tf-icons bx bx-cog"></i>
                <div data-i18n="Layouts">Settings</div>
            </a>
            <ul class="menu-sub {{ $isSettingsSubmenuActive ? 'show' : '' }}">
                <li class="menu-item {{ Request::routeIs('systemsetting') ? 'active' : '' }}">
                    <a href="{{ route('systemsetting') }}" class="menu-link">
                        <div data-i18n="Without menu">System Setting</div>
                    </a>
                </li>
                <li class="menu-item {{ Request::routeIs('socialmedia') ? 'active' : '' }}">
                    <a href="{{ route('socialmedia') }}" class="menu-link">
                        <div data-i18n="Without navbar">Social Media</div>
                    </a>
                </li>
                <li class="menu-item {{ Request::routeIs('mailsetting') ? 'active' : '' }}">
                    <a href="{{ route('mailsetting') }}" class="menu-link">
                        <div data-i18n="Basic">Mail Settings</div>
                    </a>
                </li>
                <li class="menu-item {{ Request::routeIs('dynamic_page') ? 'active' : '' }}">
                    <a href="{{ route('dynamic_page') }}" class="menu-link">
                        <div data-i18n="Basic">Add Dynamic Page</div>
                    </a>
                </li>
            </ul>
        </li>

        <li class="menu-item {{ Request::routeIs('profilesetting') ? 'active' : '' }}">
            <a href="{{ route('profilesetting') }}" class="menu-link">
                <i class="menu-icon tf-icons bx bx-id-card"></i>
                <div data-i18n="Basic">Profile Settings</div>
            </a>
        </li>
    </ul>
</aside>
