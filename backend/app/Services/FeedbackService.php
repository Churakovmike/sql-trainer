<?php

namespace App\Services;

use App\Models\Feedback;

class FeedbackService
{
    public function send(string $feedbackTitle, string $feedback, string|null $email, int $userId): void
    {
        $feedbackModel = new Feedback();
        $feedbackModel->feedback_title = $feedbackTitle;
        $feedbackModel->feedback = $feedback;
        $feedbackModel->email = $email;
        $feedbackModel->user_id = $userId;
        $feedbackModel->save();
    }
}
