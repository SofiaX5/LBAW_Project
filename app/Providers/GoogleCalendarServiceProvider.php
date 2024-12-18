<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use App\Models\Event;
use App\Models\User;
use Google\Client; 
use Google\Service\Calendar;
use Illuminate\Support\Facades\Auth;
use Laravel\Socialite\Facades\Socialite;


class GoogleCalendarServiceProvider extends ServiceProvider
{
    protected $calendar_service;

    public function __construct(int $user_id) {

        
        $user = User::find($user_id);
        if ($user->google_id == null) {
            $this->calendar_service = null;
            return;
        }

        Socialite::driver('google')->refreshToken($user->access_token);

        $client = new \Google_Client();
        $client->setClientId(config('179974730270-vjnte6r6as2vnnf6dcs4pknb875rqq3c.apps.googleusercontent.com'));
        $client->setClientSecret(config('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'));
        $client->setRedirectUri(config('http://127.0.0.1:8000/auth/google/call-back'));        
        $client->addScope(Calendar::CALENDAR);
        $client->setAccessType("offline");
        $client->setAccessToken($user->getAccessToken());
        
        $this->calendar_service = new \Google_Service_Calendar($client);
    }

    public function addEvent(Event $event) {
        
        if ($this->calendar_service == null) return "no_google";

        $start = new \Google_Service_Calendar_EventDateTime();
        $start->setDateTime($event->date_time->toDateTime()->format(\DateTime::RFC3339));
        $end = new \Google_Service_Calendar_EventDateTime();
        $end->setDateTime($event->date_time->add(new \DateInterval('PT2H'))->toDateTime()->format(\DateTime::RFC3339));

        $event_data = [
            'summary' => $event->name,
            'location' => $event->location,
            'start' => $start,
            'end' => $end,
        ];
        
        $calendar_event = new \Google\Service\Calendar\Event($event_data);
        $this->calendar_service->events->insert('primary', $calendar_event);

        return "added_to_calendar";
    }

    public function removeEvent(Event $event) {
        if ($this->calendar_service == null) return "no_google";

        $time_min = $event->date_time->subHour()->toDateTime()->format(\DateTime::RFC3339);

        $opt_params = [
            'timeMin' => $time_min,
        ];
        $events = $this->calendar_service->events->listEvents('primary', $opt_params);

        foreach ($events as $to_delete) {
            if ($to_delete->getSummary() == $event->name) {
                $this->calendar_service->events->delete('primary', $to_delete->getId());
                return "removed_from_calendar";
            }
        }

        return "failed_to_remove_from_calendar";
    }

    public function updateEvent(Event $old_event, Event $new_event) {
        if ($this->calendar_service == null) return "no_google";

        $time_min = $old_event->date_time->subHour()->toDateTime()->format(\DateTime::RFC3339);

        $opt_params = [
            'timeMin' => $time_min,
        ];
        $events = $this->calendar_service->events->listEvents('primary', $opt_params);

        foreach ($events as $to_update) {
            if ($to_update->getSummary() == $old_event->name) {
                $start = new \Google_Service_Calendar_EventDateTime();
                $start->setDateTime($new_event->date_time->toDateTime()->format(\DateTime::RFC3339));
                $end = new \Google_Service_Calendar_EventDateTime();
                $end->setDateTime($new_event->date_time->add(new \DateInterval('PT2H'))->toDateTime()->format(\DateTime::RFC3339));

                $to_update->setSummary($new_event->name);
                $to_update->setLocation($new_event->location);
                $to_update->setStart($start);
                $to_update->setEnd($end);

                $this->calendar_service->events->update('primary', $to_update->getId(), $to_update);
                return "updated_in_calendar";
            }
        }

        return "failed_to_update_in_calendar";
    }

    /**
     * Register services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap services.
     */
    public function boot(): void
    {
        //
    }
}
