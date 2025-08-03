<div class="schedule-area position-relative">
    <div class="schedule-left-banner"></div>
    <div class="schedule-content-wrapper position-relative z-1">
        <div class="container">
            <div class="row">
                <div class="col-lg-6">
                    <div class="schedule-left-wrapper position-relative">
                        <h2 class="heading-two mb-3 text-white">BOOK A consultation</h2>
                        <p class="mb-64px text-white">Lorem ipsum dolor sit amet consectetur. Nulla viverra hac
                            lectus offer consequat consectetur. Lorem ipsum dolor sit amet consectetur.</p>
                        <button type="submit" id="bookConsultationBtn" class="cs-btn-pri btn-white">Book a
                            consultation</button>
                    </div>
                </div>
                <div class="col-lg-6 schedule-calendar-wrapper">
                    <div id="datepicker"></div>
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        $(function() {
            // Initialize datepicker
            $('#datepicker').datepicker({
                format: 'yyyy-mm-dd',
                autoclose: true,
                todayHighlight: true
            });

            // Variable to store selected date
            let selectedDate;
            let consultation_date;

            // Listen for date selection event
            $('#datepicker').on('changeDate', function(e) {
                selectedDate = e.date; // Access the selected date directly
                consultation_date = selectedDate.getFullYear() + '-' + (selectedDate.getMonth() + 1) + '-' +
                    selectedDate.getDate();
                console.log('Selected date:', consultation_date);
            });


            $('#bookConsultationBtn').click(async function() {
                @if (auth()->check())
                    @if (auth()->user()->role == 'admin')
                        Swal.fire('You are not allowed to book consultation date',
                            'Only clients can book consultation date.', 'error');
                    @else
                        Swal.fire({
                            title: 'Are you sure you want to store this consultation date?',
                            text: 'Once stored, you will not be able to change it.',
                            icon: 'question',
                            showCancelButton: true,
                            confirmButtonText: 'Yes, store it',
                            cancelButtonText: 'No, cancel',
                            reverseButtons: true
                        }).then(async (result) => {
                            if (result.isConfirmed) {
                                let formData = {
                                    consultation_date: consultation_date
                                }

                                try {
                                    // Send AJAX request to store the date
                                    let response = await axios.post("/store-date",
                                        formData);
                                    // Check if the response contains an error message
                                    if (response.data.error) {
                                        // Display the error message
                                        Swal.fire('Error!', response.data.error, 'error');
                                    } else {
                                        // Handle success
                                        Swal.fire('Stored!',
                                            'The consultation date has been stored.',
                                            'success');
                                    }
                                } catch (error) {
                                    console.error('Error storing date:', error);
                                    // Handle error
                                    Swal.fire('Error!',
                                        'You have already booked this date.',
                                        'error');
                                }
                            } else if (result.dismiss === Swal.DismissReason.cancel) {
                                // Handle cancel action
                                Swal.fire('Cancelled', 'The operation was cancelled.',
                                    'info');
                            }
                        });
                    @endif
                @else
                    Swal.fire('You Need to Loged in first',
                        'You must be logged in to book consultation date.', 'error');
                @endif
            });
        });
    </script>
@endpush
