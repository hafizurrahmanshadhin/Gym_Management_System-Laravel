<div class="offwhite-bg multistep-form-area">
    <div class="multistep-form-content-wrapper">
        <form id="answerForm" class="multistep-form">
            @csrf
            <input type="hidden" name="user_id" value="{{ $user_id }}">
            @foreach ($questions as $index => $question)
                <div class="form-block position-relative question-block" data-question-index="{{ $index }}"
                    data-question-id="{{ $question->id }}" style="{{ $index == 0 ? '' : 'display:none;' }}">
                    <div class="position-absolute form-block-inner form-block-one">
                        <div class="form-step-progress">
                            <div class="form-header-line"></div>
                            <div class="form-step-wrapper d-flex justify-content-center overflow-hidden">
                                <div class="form-step-no d-flex justify-content-center align-items-center">
                                    <p class="text-center text-white fw-600">{{ $index + 1 }}/{{ count($questions) }}
                                    </p>
                                </div>
                            </div>
                        </div>
                        <div class="form-header">
                            <h3 class="heading-three">{{ $question->question }}</h3>
                        </div>
                        <div class="multistep-form-wrapper">
                            @foreach ($question->options as $option)
                                <input type="radio" class="step-one-checkbox" name="answers[{{ $question->id }}][]"
                                    id="option_{{ $option->id }}" value="{{ $option->id }}"
                                    onclick="handleOtherOption({{ $question->id }}, {{ $option->id }}, '{{ $option->option }}');">
                                <label
                                    class="form-input-pri border-gray cursor-pointer multistep-custom-checkbox mb-lg-4 mb-3"
                                    for="option_{{ $option->id }}">{{ $option->option }}</label>
                            @endforeach

                            <div id="additionalInput_{{ $question->id }}"></div>

                            <div class="multistep-form-btns">
                                <input type="button" id="submitForm" value="Continue"
                                    class="w-100 cs-btn cs-btn-pri step-one-next"
                                    onclick="showNextQuestion({{ $index }})" disabled>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </form>
    </div>
</div>


@push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        function showNextQuestion(currentIndex) {

            const currentQuestionBlock = document.querySelector(`[data-question-index="${currentIndex}"]`);
            const questionId = currentQuestionBlock.getAttribute('data-question-id');
            $(`#additionalInput_${questionId}`).empty();

            $.ajax({
                url: '/store-question-in-session',
                type: 'POST',
                data: {
                    _token: '{{ csrf_token() }}',
                    questionId: questionId,
                },
                success: function(response) {
                    console.log('Question ID stored in session', response);
                },
                error: function(xhr) {
                    console.error('Error storing question ID in session', xhr);
                }
            });


            currentIndex = parseInt(currentIndex);
            const totalQuestions = {{ count($questions) }};

            const currentQuestion = document.querySelector(`[data-question-index="${currentIndex}"]`);
            const radioButtons = currentQuestion.querySelectorAll('.step-one-checkbox');

            let answered = false;
            radioButtons.forEach(button => {
                if (button.checked) {
                    answered = true;
                }
            });

            if (!answered) {
                Swal.fire({
                    icon: 'error',
                    title: 'Oops...',
                    text: 'Please answer the current question before proceeding.',
                });
                return;
            }

            if (currentIndex === totalQuestions - 1) {
                submitForm();
                return window.location.href = '/measurment';
            }

            const currentQuestionNumber = currentIndex + 1;
            document.querySelector('.form-step-no p').textContent = `${currentQuestionNumber}/${totalQuestions}`;

            if (currentQuestion) {
                currentQuestion.style.display = 'none';
            } else {
                return;
            }

            const nextIndex = currentIndex + 1;
            const nextQuestion = document.querySelector(`[data-question-index="${nextIndex}"]`);
            if (nextQuestion) {
                nextQuestion.style.display = 'block';
            }
        }

        function submitForm() {
            const currentIndex = parseInt(document.querySelector('.form-step-no p').textContent.split('/')[0]);
            $.ajax({
                url: '{{ route('answer.store') }}',
                type: 'POST',
                data: $('#answerForm').serialize() + '&lastQuestionAnswered=' + currentIndex,
                success: function(response) {
                    window.location.href = '/dashboard';
                },
                error: function(xhr) {
                    var errors = xhr.responseJSON;
                    var errorMessage = '';
                    $.each(errors.errors, function(key, value) {
                        errorMessage += value + '<br>';
                    });
                    $('#formMessage').html(errorMessage);
                }
            });
        }

        document.addEventListener('DOMContentLoaded', function() {
            let currentQuestionId = @json($currentQuestionId);
            if (currentQuestionId) {
                let allQuestions = document.querySelectorAll('.question-block');
                allQuestions.forEach(block => {
                    block.style.display = 'none';
                    if (block.getAttribute('data-question-id') == currentQuestionId) {
                        block.style.display = 'block';
                    }
                });
            }
        });

        function handleOtherOption(questionId, optionId, option) {
            const additionalInputId = `#additionalInput_${questionId}`;
            if (option === "Others") {
                $(additionalInputId).empty().append(`
            <input type="text" class="form-input-pri border-gray cursor-pointer multistep-custom-checkbox mb-lg-4 mb-3" placeholder="Enter you data">
        `);
            } else {
                $(additionalInputId).empty();
            }
        }
    </script>
@endpush
