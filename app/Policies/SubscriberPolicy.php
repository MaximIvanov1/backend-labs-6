<?php

namespace App\Policies;

use App\Models\Subscriber;
use Illuminate\Auth\Access\HandlesAuthorization;

/**
 * SubscriberPolicy - контролює доступ до операцій над Subscriber моделлю
 * 
 * Ролі Keycloak:
 * - SubscriberApiViewer: дозвіл на перегляд підписників
 * - SubscriberApiWriter: дозвіл на створення, редагування та видалення
 */
class SubscriberPolicy
{
    use HandlesAuthorization;

    /**
     * Дозвіл на перегляд списку підписників
     * 
     * Вимагає роль: SubscriberApiViewer або SubscriberApiWriter
     */
    public function viewAny($user)
    {
        if (!$user) {
            return false;
        }

        return $user->hasRealmRole('SubscriberApiViewer') || 
               $user->hasRealmRole('SubscriberApiWriter');
    }

    /**
     * Дозвіл на перегляд окремого підписника
     * 
     * Вимагає роль: SubscriberApiViewer або SubscriberApiWriter
     */
    public function view($user, Subscriber $subscriber = null)
    {
        if (!$user) {
            return false;
        }

        return $user->hasRealmRole('SubscriberApiViewer') || 
               $user->hasRealmRole('SubscriberApiWriter');
    }

    /**
     * Дозвіл на створення нового підписника
     * 
     * Вимагає роль: SubscriberApiWriter
     */
    public function create($user)
    {
        if (!$user) {
            return false;
        }

        return $user->hasRealmRole('SubscriberApiWriter');
    }

    /**
     * Дозвіл на оновлення підписника
     * 
     * Вимагає роль: SubscriberApiWriter
     */
    public function update($user, Subscriber $subscriber = null)
    {
        if (!$user) {
            return false;
        }

        return $user->hasRealmRole('SubscriberApiWriter');
    }

    /**
     * Дозвіл на видалення підписника
     * 
     * Вимагає роль: SubscriberApiWriter
     */
    public function delete($user, Subscriber $subscriber = null)
    {
        if (!$user) {
            return false;
        }

        return $user->hasRealmRole('SubscriberApiWriter');
    }

    /**
     * Дозвіл на масове видалення
     * 
     * Вимагає роль: SubscriberApiWriter
     */
    public function forceDelete($user, Subscriber $subscriber = null)
    {
        if (!$user) {
            return false;
        }

        return $user->hasRealmRole('SubscriberApiWriter');
    }

    /**
     * Дозвіл на восстановлення видаленого підписника
     * 
     * Вимагає роль: SubscriberApiWriter
     */
    public function restore($user, Subscriber $subscriber = null)
    {
        if (!$user) {
            return false;
        }

        return $user->hasRealmRole('SubscriberApiWriter');
    }
}