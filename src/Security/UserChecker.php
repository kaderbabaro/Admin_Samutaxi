<?php

namespace App\Security;

use App\Entity\Authentificator;
use Symfony\Component\Security\Core\Exception\CustomUserMessageAccountStatusException;
use Symfony\Component\Security\Core\User\UserCheckerInterface;
use Symfony\Component\Security\Core\User\UserInterface;

class UserChecker implements UserCheckerInterface
{
    public function checkPreAuth(UserInterface $user): void
    {
        if (!$user instanceof Authentificator) {
            return;
        }

        // Check if the user is blocked
        if ($user->getStatut() === 3) {
            throw new CustomUserMessageAccountStatusException('Votre compte est bloqué.');
        }

        // Check if the user is inactive
        if ($user->getStatut() === 2) {
            throw new CustomUserMessageAccountStatusException('Votre compte est inactif.');
        }
    }

    public function checkPostAuth(UserInterface $user): void
    {
        // You can add additional checks here if needed
    }
}
