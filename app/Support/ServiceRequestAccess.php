<?php

namespace App\Support;

use App\Mail\ServiceRequestAccessMail;
use App\Models\ElectronicServiceRequest;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use Symfony\Component\Mailer\Exception\TransportExceptionInterface;

class ServiceRequestAccess
{
    public static function send(ElectronicServiceRequest $serviceRequest, bool $newReply = false): bool
    {
        $token = Str::random(64);
        $hash = hash('sha256', $token);

        DB::table('service_request_access_links')->where('expires_at', '<=', now())->delete();
        DB::table('service_request_access_links')->insert([
            'electronic_service_request_id' => $serviceRequest->getKey(),
            'token_hash' => $hash,
            'expires_at' => now()->addMinutes(30),
        ]);

        $locale = $serviceRequest->locale === 'en' ? 'en' : 'ar';
        $parameters = ['serviceRequest' => $serviceRequest->getKey(), 'token' => $token];
        $group = $serviceRequest->isConsultation() ? 'consultation' : 'request';
        $route = 'services.'.$group.'-access';

        if ($locale === 'en') {
            $parameters['locale'] = $locale;
            $route = 'services.localized.'.$group.'-access';
        }

        try {
            Mail::to($serviceRequest->email)->locale($locale)->send(new ServiceRequestAccessMail(
                reference: $serviceRequest->getKey(),
                accessUrl: rtrim(Config::string('app.url'), '/').route($route, $parameters, absolute: false),
                newReply: $newReply,
                isConsultation: $serviceRequest->isConsultation(),
            ));

            return true;
        } catch (TransportExceptionInterface) {
            DB::table('service_request_access_links')->where('token_hash', $hash)->delete();
            Log::warning('Unable to send service request access email.', ['electronic_service_request_id' => $serviceRequest->getKey()]);

            return false;
        }
    }

    public static function consume(int $reference, mixed $token): bool
    {
        if (! is_string($token) || preg_match('/\A[A-Za-z0-9]{64}\z/', $token) !== 1) {
            return false;
        }

        return DB::table('service_request_access_links')
            ->where('electronic_service_request_id', $reference)
            ->where('token_hash', hash('sha256', $token))
            ->where('expires_at', '>', now())
            ->delete() === 1;
    }
}
