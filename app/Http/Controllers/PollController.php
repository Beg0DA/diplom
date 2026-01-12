<?php

namespace App\Http\Controllers;

use App\Models\Form;
use App\Models\Vote;
use App\Models\User;
use App\Models\OpenAnswer;
use Illuminate\Http\Request;
use App\Http\Controllers\UsersController;
use Illuminate\Support\Facades\Auth;

class PollController extends Controller
{
    public function index()
    {
        $user = User::where('id', Auth::id())->first();
        $activePolls = Form::where('status', 'active')
            ->with(['openQuestion', 'openQuestion.answers.user', 'choices', 'choices.votes']) // Добавлены openQuestion и openQuestion.answers.user
            ->get();

        $finishedPolls = Form::where('status', 'finished')
            ->with(['openQuestion', 'openQuestion.answers.user', 'choices', 'choices.votes']) // Добавлены openQuestion и openQuestion.answers.user
            ->get();


        return view('client.forms', compact('activePolls', 'finishedPolls', 'user'));
    }

    public function vote(Request $request, Form $form)
    {
        $user = Auth::user();

        if ($user && $user->hasVoted($form)) {
            return redirect()->back()->with('error', 'Вы уже голосовали в этом опросе.');
        }

        if ($form->question_type === 'radio') {
            $validated = $request->validate([
                'choice' => 'required|exists:choices,id,id_form,' . $form->id,
            ]);

            Vote::create([
                'id_user' => $user->id,
                'id_form' => $form->id,
                'id_choice' => $validated['choice'],
            ]);
        } elseif ($form->question_type === 'checkbox') {
            $validated = $request->validate([
                'answers' => 'required|array|min:1',
                'answers.*' => 'exists:choices,id,id_form,' . $form->id,
            ]);

            foreach ($validated['answers'] as $choiceId) {
                Vote::create([
                    'id_user' => $user->id,
                    'id_form' => $form->id,
                    'id_choice' => $choiceId,
                ]);
            }
        } else {
            return redirect()->back()->with('error', 'Неизвестный тип вопроса.');
        }

        return redirect()->back()->with('success', 'Ваш голос учтен!');
    }

    public function submitOpenAnswer(Request $request, Form $form)
    {
        // 1. Basic checks: Is it an open question?
        if ($form->question_type !== 'open_text') {
            return back()->with('error', 'Этот опрос не является открытым вопросом.');
        }
        
        if (!$form->openQuestion) {
            // Log an error or return an error message, as this indicates a data inconsistency
            \Log::error("Form ID: {$form->id} is of type 'open_text' but has no associated OpenQuestion.");
            return back()->with('error', 'Ошибка: Вопрос для этого опроса не найден. Пожалуйста, свяжитесь с администратором.');
        }

        // 3. Check if the user has already answered (using your hasAnsweredOpenQuestion method)
        if (Auth::user()->hasAnsweredOpenQuestion($form)) {
            return back()->with('error', 'Вы уже ответили на этот вопрос.');
        }

        // 4. Validate the answer text
        $request->validate([
            'answer_text' => 'required|string|max:1000',
        ]);

        // 5. Create and save the OpenAnswer
        $openAnswer = new OpenAnswer();
        $openAnswer->quest_id = $form->openQuestion->id; // Now it's safe to access ->id
        $openAnswer->user_id = Auth::id();
        $openAnswer->answer = $request->input('answer_text');
        $openAnswer->save();

        return redirect()->back()->with('success', 'Ваш ответ успешно сохранен!');
    }
}
