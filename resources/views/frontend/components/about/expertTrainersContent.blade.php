<div class="expert-trainers">
    <div class="container">
        <div class="sec-heading mb-64px d-flex flex-column align-items-center">
            <h2 class="heading-two text-center mb-3">MEET OUR EXPERT FITNESS TRAINERS</h2>
            <p class="text-center mw-730">Lorem ipsum dolor sit amet consectetur. Nulla viverra hac lectus offer
                consequat consectetur. Lorem ipsum dolor sit amet consectetur. </p>
        </div>
        <div class="row">
            <!-- Remove the trainer-gallery-wrapper and directly start with the grid -->
            @foreach ($trainer as $index => $item)
                <!-- Each trainer item as a column. Adjust the col-md-4 class for different grid layouts -->
                <div class="col-md-4 d-grid" style="margin-bottom: 20px;">
                    <a href="{{ route('trainerProfile', ['slug' => $item->slug]) }}"
                        class="single-trainer-details position-relative">
                        <img src="{{ asset($item->image ?? 'frontend/images/no-image.jpg') }}" alt="trainer">
                        <div class="trainer-info">
                            <p class="text-color-orange fw-500">{{ $item->name }}</p>
                            <h3 class="heading-three text-white">{{ $item->position }}</h3>
                        </div>
                    </a>
                </div>
            @endforeach
        </div>
    </div>
</div>
