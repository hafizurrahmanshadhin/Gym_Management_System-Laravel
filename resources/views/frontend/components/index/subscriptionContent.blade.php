<div class="subscription-service sec-padding mb-64px">
    <div class="container-small">
        <div class="sec-heading d-flex flex-column align-items-center mb-64px">
            <h2 class="heading-two text-center mb-3">Workout Plan</h2>
            <p class="text-center mw-730">Lorem ipsum dolor sit amet consectetur. Nulla viverra hac lectus offer
                consequat consectetur. Lorem ipsum dolor sit amet consectetur. </p>
        </div>
        <div class="subscription-service-items d-flex flex-column">
            @foreach ($SubscriptionService as $index => $item)
                <div class="row g-0 subscription-service-item">
                    {{-- Check if the index is even or odd to determine layout --}}
                    @if ($index % 2 == 0)
                        <div class="col-md-6 g-0 subscription-service-ftimg">
                            <img src="{{ asset($item->image ?? 'frontend/images/no-image.jpg') }}" alt="">
                        </div>
                        <div class="col-md-6 g-0">
                            <div class="subscription-service-details">
                                {{-- Display subscription service type --}}
                                <div
                                    class="subscription-header d-flex justify-content-between align-items-center gap-4 mb-3">
                                    <h3 class="heading-three">{{ $item->type }}</h3>
                                    {{-- Display package duration and price if available --}}
                                    @if ($item->package_duration && $item->price)
                                        <p>{{ $item->package_duration }}/<span
                                                class="heading-four fw-600">${{ $item->price }}</span></p>
                                        {{-- Display package duration only if available --}}
                                    @elseif ($item->package_duration)
                                        <p>{{ $item->package_duration }}</p>
                                        {{-- Display price only if available --}}
                                    @elseif ($item->price)
                                        <p>${{ $item->price }}</p>
                                    @endif
                                </div>
                                {{-- Display service title --}}
                                <p class="p-big mb-3 text-color-orange fw-600">{{ $item->title }}</p>
                                {{-- Display service description --}}
                                <ul class="subscription-service-list mb-4">
                                    {!! $item->description !!}
                                </ul>
                                {{-- Display button to get started --}}
                                <a href="{{ url('/login') }}"">
                                    <button class="cs-btn-pri">Get Started</button>
                                </a>
                            </div>
                        </div>
                    @else
                        <div class="col-md-6 g-0">
                            <div class="subscription-service-details">
                                <div
                                    class="subscription-header d-flex justify-content-between align-items-center gap-4 mb-3">
                                    {{-- Display subscription service type --}}
                                    <h3 class="heading-three">{{ $item->type }}</h3>
                                    {{-- Display package duration and price if available --}}
                                    @if ($item->package_duration && $item->price)
                                        <p>{{ $item->package_duration }}/<span
                                                class="heading-four fw-600">${{ $item->price }}</span></p>
                                        {{-- Display package duration only if available --}}
                                    @elseif ($item->package_duration)
                                        <p>{{ $item->package_duration }}</p>
                                        {{-- Display price only if available --}}
                                    @elseif ($item->price)
                                        <p>${{ $item->price }}</p>
                                    @endif
                                </div>
                                {{-- Display service title --}}
                                <p class="p-big mb-3 text-color-orange fw-600">{{ $item->title }}</p>
                                {{-- Display service description --}}
                                <ul class="subscription-service-list mb-4">
                                    {!! $item->description !!}
                                </ul>
                                {{-- Display button to get started --}}
                                <a href="{{ url('/login') }}"">
                                    <button class="cs-btn-pri">Get Started</button>
                                </a>
                            </div>
                        </div>
                        <div class="col-md-6 g-0 subscription-service-ftimg">
                            <img src="{{ asset($item->image ?? 'frontend/images/no-image.jpg') }}" alt="">
                        </div>
                    @endif
                </div>
            @endforeach

        </div>
    </div>
</div>
