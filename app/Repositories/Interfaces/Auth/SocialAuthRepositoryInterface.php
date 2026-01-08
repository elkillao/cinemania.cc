<?php
namespace App\Repositories\Interfaces\Auth;

interface SocialAuthRepositoryInterface
{
    public function findOrCreateUserFromSocialite($data);
}
