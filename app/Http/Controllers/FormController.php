<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Form; 
use App\Models\Choice; 
use App\Models\OpenQuestion; 
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use App\Models\Level; 

class FormController extends Controller 
{
    public function form_create(Request $request)
    {
        $user = Auth::user();
        $userLevel = is_numeric($user->level) ? $user->level : ($user->currentSubscriptionLevel->id ?? 0);

        $validationRules = [
            'form_name' => 'required|string|max:255', 
            'question_type' => 'required|in:radio,checkbox',
            'image' => 'nullable|image|max:2048',
        ];

    
        if ($userLevel >= 3) {
            $validationRules['question_type'] .= ',open_text';
        }

       
        $validatedData = $request->validate($validationRules);

       
        if ($validatedData['question_type'] === 'open_text') {
         
            $request->validate([
                'open_question_text' => 'required|string|max:1000', 
            ]);
        } else {
            
            $request->validate([
                'choices' => 'required|array|min:2', 
                'choices.*' => 'required|string|max:255', 
            ]);
        }

        $form = new Form();
        $form->name = $validatedData['form_name']; 
        $form->question_type = $validatedData['question_type']; 

        if ($request->hasFile('image')) {
            if ($userLevel >= 2) {
                $imagePath = $request->file('image')->store('images/polls', 'public');
                $form->image = $imagePath; 
            } else {
                return redirect()->back()->with('error', 'У вас нет доступа к загрузке изображений для опросов.');
            }
        }

        $form->status = 'active';
        $form->save(); 

        if ($validatedData['question_type'] === 'open_text') {
            $openQuestion = new OpenQuestion();
            $openQuestion->question = $request->input('open_question_text'); 
            $openQuestion->user_id = $user->id; 
            $openQuestion->form_id = $form->id;
            $openQuestion->save();

        } else {
            foreach ($request->input('choices') as $choiceText) { 
                if (!empty($choiceText)) {
                    $choice = new Choice();
                    $choice->choice = $choiceText; 
                    $choice->id_form = $form->id; 
                    $choice->save();
                }
            }
        }

        return redirect()->back()->with('success', 'Опрос успешно создан!');
    }
}