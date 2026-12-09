<?php

namespace App\Policies;

use App\Models\Portfolio;
use App\Models\User;

class PortfolioPolicy
{
    public function viewAny(User $user): bool
    {
        return $this->canManagePortfolios($user);
    }

    public function view(User $user, Portfolio $portfolio): bool
    {
        return $this->ownsPortfolio($user, $portfolio);
    }

    public function create(User $user): bool
    {
        return $this->canManagePortfolios($user);
    }

    public function update(User $user, Portfolio $portfolio): bool
    {
        return $this->ownsPortfolio($user, $portfolio);
    }

    public function delete(User $user, Portfolio $portfolio): bool
    {
        return $this->ownsPortfolio($user, $portfolio);
    }

    private function canManagePortfolios(User $user): bool
    {
        return $user->role === 'tukang' && $user->worker()->exists();
    }

    private function ownsPortfolio(User $user, Portfolio $portfolio): bool
    {
        return $user->role === 'tukang'
            && $user->worker !== null
            && $user->worker->getKey() === (int) $portfolio->worker_id;
    }
}
