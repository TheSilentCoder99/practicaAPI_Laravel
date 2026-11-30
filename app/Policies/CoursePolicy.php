<?php

namespace App\Policies;

use App\Models\Academy;
use App\Models\Course;
use App\Models\User;

class CoursePolicy
{
    /**
     * Determine whether the user can view any models.
     */
    public function viewAny(User $user): bool
    {
        return $user->id !== null;
    }

    /**
     * Determine whether the user can view the model.
     */
    public function view(User $user, Course $course): bool
    {
        return $user->id !== null;
    }

    /**
     * Determine whether the user can create models.
     */
    public function create(User $user, Academy $academy): bool
    {
        return ($user->id !== null) && ($academy->user_id === $user->id);
    }

    /**
     * Determine whether the user can update the model.
     */
    public function update(User $user, Course $course): bool
    {
        return ($user->id !== null) && ($course->academy->user_id === $user->id);
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, Course $course): bool
    {
        return ($user->id !== null) && ($course->academy->user_id === $user->id);
    }

    public function enroll(User $user, Course $course): bool
    {
        return ($user->id !== null) && ($course->academy->user_id === $user->id);
    }

    public function unenroll(User $user, Course $course): bool
    {
        return ($user->id !== null) && ($course->academy->user_id === $user->id);
    }
}
