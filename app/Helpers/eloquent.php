<?php

if (!function_exists('with_user')) {
    /**
     * Eager-load a relation that points to a Doctor / Patient / Admin together with
     * the owner user's name, e.g. `->with([...with_user('doctor')])` is the same as
     * `->with(['doctor:id,user_id', 'doctor.user:id,first_name,last_name'])`.
     *
     * Nested relations work too: with_user('appointment.patient').
     *
     * @return string[]
     */
    function with_user(string $relation): array
    {
        return [
            "{$relation}:id,user_id",
            "{$relation}.user:id,first_name,last_name",
        ];
    }
}
