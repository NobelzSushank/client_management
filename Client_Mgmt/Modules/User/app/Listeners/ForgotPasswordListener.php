<?php

namespace Modules\User\Listeners;

use Illuminate\Support\Facades\Mail;
use Modules\User\Notifications\ForgotPasswordNotification;
use Modules\User\Repositories\Interfaces\ForgotPasswordRepositoryInterface;

class ForgotPasswordListener
{
    /**
     * Create the event listener.
     */
    public function __construct(
        public ForgotPasswordRepositoryInterface $forgotPasswordRepository
    ) {}

    /**
     * Handle the event.
     */
    public function handle(string $token): void
    {
        $forgotPasswordData = $this->forgotPasswordRepository->getFromToken($token);

        if ($forgotPasswordData) {
            Mail::to($forgotPasswordData->email)
                ->send(new ForgotPasswordNotification($forgotPasswordData));
        }
    }
}
