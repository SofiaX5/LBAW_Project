<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use App\Models\Event;
use Google\Client; 
use Google\Service\Calendar;
use Illuminate\Support\Facades\Auth;


class GoogleCalendarServiceProvider extends ServiceProvider
{
    protected $calendar_service;

    public function __construct() {
        $client = new Client();
        $client->setClientId(config('179974730270-vjnte6r6as2vnnf6dcs4pknb875rqq3c.apps.googleusercontent.com'));
        $client->setClientSecret(config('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'));
        $client->setRedirectUri(config('http://127.0.0.1:8000/auth/google/call-back'));        
        $client->addScope(Calendar::CALENDAR);
        $client->setAccessToken(Auth::user()->getAccessToken());
        $this->calendar_service = new Calendar($client);
    }

    public function addEvent(Event $event) {
        $start = new \Google_Service_Calendar_EventDateTime();
        $start->setDateTime($event->date_time->toDateTime()->format(\DateTime::RFC3339));
        $end = new \Google_Service_Calendar_EventDateTime();
        $end->setDateTime($event->date_time->add(new \DateInterval('PT2H'))->toDateTime()->format(\DateTime::RFC3339));

        $event_data = [
            'summary' => $event->name,
            'start' => $start,
            'end' => $end,
        ];

        $calendar_event = new \Google\Service\Calendar\Event($event_data);
        $this->calendar_service->events->insert('primary', $calendar_event);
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
