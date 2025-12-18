<div class="quiz-wrapper quiz-animate-shell">

    {{-- STEP 1: SELECT QUIZ --}}
    @if ($step === 1)
        <h1 class="quiz-title">Welcome to the Quiz Hub</h1>

        <p class="quiz-subtitle">
            Pick a questionnaire to get started. Click <strong>Start Quiz</strong> on any card to enter your name and begin.
        </p>

        <h2 class="quiz-section-title">Available Questionnaires</h2>

        <div class="quiz-list quiz-animate-stagger">
            @foreach ($questionnaires as $q)
                <label class="quiz-card quiz-card-large">
                    {{-- keep radio for validation/selection --}}
                    <input
                        type="radio"
                        wire:model="selectedQuestionnaireId"
                        value="{{ $q->id }}"
                    >

                    <div class="quiz-card-content">
                        <div class="quiz-card-header">
                            <div class="quiz-card-title">{{ $q->title }}</div>
                            <p class="quiz-card-sub">
                                Pass needs: {{ $q->passingScore }}%
                            </p>
                            @if (! empty($q->description))
                                <p class="quiz-card-desc">
                                    {{ $q->description }}
                                </p>
                            @endif
                        </div>

                        <div class="quiz-card-footer">
                            <span class="quiz-pill">
                                {{ $q->questions()->count() }} questions
                            </span>

                            <button
                                type="button"
                                class="btn btn-primary quiz-card-start"
                                wire:click="openNameModal({{ $q->id }})"
                            >
                                Start Quiz
                            </button>
                        </div>
                    </div>
                </label>
            @endforeach
        </div>

        {{-- Name modal shown when clicking Start on a card --}}
        @if ($showNameModal)
            <div class="quiz-modal-backdrop">
                <div class="quiz-modal quiz-animate-in">
                    <h3 style="margin-bottom:10px;">Enter your name to begin</h3>

                    <input
                        type="text"
                        wire:model.defer="participantName"
                        placeholder="Your name"
                        class="quiz-input"
                    />

                    @error('participantName')
                        <div class="quiz-error" style="margin-top:4px;">{{ $message }}</div>
                    @enderror

                    <div style="margin-top:12px; display:flex; gap:8px; justify-content:flex-end;">
                        <button wire:click="cancelNameModal" class="btn btn-secondary">Cancel</button>
                        <button wire:click="confirmStartFromModal" class="btn btn-primary">Start</button>
                    </div>
                </div>
            </div>
        @endif

        @error('selectedQuestionnaireId')
            <div class="quiz-error" style="margin-top:12px;">{{ $message }}</div>
        @enderror
    @endif

    {{-- STEP 2: QUESTIONS --}}
    @if ($step === 2)
        @if ($currentQuestionnaire)
            @php
                $questions = $currentQuestionnaire->questions;
                $totalQuestions = $questions->count();
                $currentQuestion = $questions[$currentQuestionIndex] ?? null;
            @endphp

            <div class="quiz-header-row">
                <div>
                    <h1 class="quiz-title">{{ $currentQuestionnaire->title }}</h1>
                    <p class="quiz-subtitle">
                        You must score at least
                        <strong>{{ $currentQuestionnaire->passingScore }}%</strong>
                        to pass this quiz.
                    </p>
                </div>
                <div class="quiz-badge">
                    {{ $totalQuestions }} questions
                </div>
            </div>

            @if ($currentQuestion)
                <div class="quiz-grid">
                    <div class="quiz-main">
                        <div class="quiz-questions">
                            <div class="question-card" id="question-{{ $currentQuestionIndex + 1 }}">
                                <p class="question-text">
                                    <span class="question-number">{{ $currentQuestionIndex + 1 }}.</span>
                                    {{ $currentQuestion->text }}
                                </p>

                                <div class="options-grid">
                                    @foreach ($currentQuestion->answers as $option)
                                        <label class="option-row option-hover">
                                            <input
                                                type="radio"
                                                wire:model="userAnswers.{{ $currentQuestion->id }}"
                                                value="{{ $option->id }}">
                                            <span>{{ $option->text }}</span>
                                        </label>
                                    @endforeach
                                </div>
                            </div>
                        </div>

                        <div style="display:flex; justify-content:space-between; gap:8px; margin-top:10px;">
                            {{-- Previous button: only show if not first --}}
                            @if ($currentQuestionIndex > 0)
                                <button wire:click="goToPreviousQuestion" class="btn btn-secondary">
                                    Previous Question
                                </button>
                            @else
                                <span></span>
                            @endif

                            {{-- Next or Submit --}}
                            @if ($currentQuestionIndex < $totalQuestions - 1)
                                <button wire:click="goToNextQuestion" class="btn btn-primary">
                                    Next Question
                                </button>
                            @else
                                <button wire:click="submit" class="btn btn-success">
                                    Submit Answers
                                </button>
                            @endif
                        </div>
                    </div>

                    <div class="quiz-side">
                        <div class="quiz-summary">
                            <h3>Progress</h3>
                            <p><strong>Total:</strong> {{ $totalQuestions }}</p>
                            <p><strong>Attempted:</strong> {{ count(array_filter($userAnswers)) }}</p>
                            <p><strong>Remaining:</strong> {{ $totalQuestions - count(array_filter($userAnswers)) }}</p>

                            <hr />

                            <div class="question-index-list">
                                @foreach ($questions as $index => $q)
                                    @php
                                        $answered = isset($userAnswers[$q->id]) && $userAnswers[$q->id];
                                        $isCurrent = $index === $currentQuestionIndex;
                                        $bubbleClass = $answered ? 'answered' : 'pending';
                                        if ($isCurrent) {
                                            $bubbleClass = 'current';
                                        }
                                    @endphp
                                    <div
                                        class="q-bubble {{ $bubbleClass }}"
                                        wire:click="$set('currentQuestionIndex', {{ $index }})"
                                        style="cursor:pointer;"
                                    >
                                        {{ $index + 1 }}
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    </div>
                </div>
            @endif
        @else
            <div class="quiz-alert">
                <p><strong>We couldn't load the selected quiz.</strong></p>
                <button wire:click="resetToStepOne" class="btn btn-secondary">
                    Back
                </button>
            </div>
        @endif
    @endif

    {{-- STEP 3: RESULT --}}
    @if ($step === 3)
        <div class="result-panel quiz-animate-in">
            <h1 class="{{ $attempt->passed ? 'result-pass' : 'result-fail' }}">
                {{ $attempt->passed ? 'PASSED 🎉' : 'FAILED ❌' }}
            </h1>
            <p class="result-score">
                You scored <strong>{{ round($attempt->score_cached) }}%</strong>
            </p>
            <a href="/" class="btn btn-primary">
                Try Again
            </a>
        </div>
    @endif
</div>
