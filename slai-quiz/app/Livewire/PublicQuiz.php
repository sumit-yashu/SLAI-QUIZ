<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Questionnaire;
use App\Models\Attempt;
use App\Models\Result;
use App\Models\Answer;

class PublicQuiz extends Component
{
    public $step = 1;
    public $selectedQuestionnaireId;
    public $participantName;
    public $userAnswers = [];
    public $attempt;
    public $showNameModal = false;

    // Store the currently loaded questionnaire to avoid null lookups
    public $currentQuestionnaire;

    // show one question at a time (0-based index)
    public $currentQuestionIndex = 0;

    // Start the quiz (core logic)
    public function startQuiz()
    {
        $this->validate([
            'selectedQuestionnaireId' => 'required',
            'participantName'        => 'required',
        ]);

        $this->attempt = Attempt::create([
            'questionnaire_id' => $this->selectedQuestionnaireId,
            'name'             => $this->participantName,
        ]);

        $this->currentQuestionnaire = Questionnaire::with('questions.answers')
            ->find($this->selectedQuestionnaireId);

        if ($this->currentQuestionnaire) {
            $this->currentQuestionIndex = 0; // start at first question
            $this->step = 2;
        } else {
            $this->addError('selectedQuestionnaireId', 'Selected quiz could not be loaded.');
        }
    }

    // Open the name modal when starting from a card
    public function openNameModal($id)
    {
        $this->selectedQuestionnaireId = $id;
        $this->showNameModal = true;
    }

    // Cancel the name modal
    public function cancelNameModal()
    {
        $this->showNameModal = false;
        $this->participantName = null;
    }

    // Confirm name and actually start quiz (called from modal)
    public function confirmStartFromModal()
    {
        // only validate name; selectedQuestionnaireId was set in openNameModal
        $this->validate([
            'participantName' => 'required',
        ]);

        $this->showNameModal = false;

        // now run the common start logic
        $this->startQuiz();
    }

    // Start from a card button (backward compatibility)
    public function startQuizFromCard($id)
    {
        $this->openNameModal($id);
    }

    // Next/Previous question navigation
    public function goToNextQuestion()
    {
        if ($this->currentQuestionnaire &&
            $this->currentQuestionIndex < $this->currentQuestionnaire->questions->count() - 1) {
            $this->currentQuestionIndex++;
        }
    }

    public function goToPreviousQuestion()
    {
        if ($this->currentQuestionIndex > 0) {
            $this->currentQuestionIndex--;
        }
    }

    // Submit answers and calculate score
    public function submit()
    {
        $q = Questionnaire::with('questions')->find($this->selectedQuestionnaireId);
        $correctCount = 0;

        foreach ($q->questions as $question) {
            if (isset($this->userAnswers[$question->id])) {
                $optionId = $this->userAnswers[$question->id];
                $option   = Answer::find($optionId);

                if ($option && $option->is_correct) {
                    $correctCount++;
                }

                Result::create([
                    'attempt_id'         => $this->attempt->id,
                    'question_id'        => $question->id,
                    'selected_option_id' => $optionId,
                    'is_correct'         => $option ? $option->is_correct : false,
                ]);
            }
        }

        $total  = $q->questions->count();
        $score  = $total > 0 ? ($correctCount / $total) * 100 : 0;
        $passed = $score >= $q->passingScore;

        $this->attempt->update([
            'submitted_at' => now(),
            'score_cached' => $score,
            'passed'       => $passed,
        ]);

        $this->step = 3;
    }

    public function render()
    {
        return view('livewire.public-quiz', [
            'questionnaires' => Questionnaire::where('is_active', true)->get(),
            'currentQuestionnaire' => $this->currentQuestionnaire ?? (
                $this->selectedQuestionnaireId
                    ? Questionnaire::with('questions.answers')->find($this->selectedQuestionnaireId)
                    : null
            ),
        ]);
    }

    public function resetToStepOne()
    {
        $this->step = 1;
        $this->currentQuestionnaire = null;
        $this->attempt = null;
        $this->userAnswers = [];
        $this->participantName = null;
        $this->selectedQuestionnaireId = null;
        $this->showNameModal = false;
        $this->currentQuestionIndex = 0;
    }
}
