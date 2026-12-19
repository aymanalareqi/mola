<?php

namespace App\Support;

use App\Mail\ConsultationAccessMail;
use App\Models\ConsultationRequest;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use Symfony\Component\Mailer\Exception\TransportExceptionInterface;

class ConsultationAccess
{
    public static function send(ConsultationRequest $consultation, bool $newReply = false): bool
    {
        $token = Str::random(64);
        $hash = hash('sha256', $token);

        DB::table('consultation_access_links')->where('expires_at', '<=', now())->delete();
        DB::table('consultation_access_links')->insert([
            'consultation_request_id' => $consultation->getKey(),
            'token_hash' => $hash,
            'expires_at' => now()->addMinutes(30),
        ]);

        $locale = $consultation->locale === 'en' ? 'en' : 'ar';
        $parameters = ['consultation' => $consultation->getKey(), 'token' => $token];
        $group = $consultation->isConsultation() ? 'consultation' : 'request';
        $route = 'services.'.$group.'-access';

        if ($locale === 'en') {
            $parameters['locale'] = $locale;
            $route = 'services.localized.'.$group.'-access';
        }

        try {
            Mail::to($consultation->email)->locale($locale)->send(new ConsultationAccessMail(
                reference: $consultation->getKey(),
                accessUrl: rtrim(Config::string('app.url'), '/').route($route, $parameters, absolute: false),
                newReply: $newReply,
                isConsultation: $consultation->isConsultation(),
            ));

            return true;
        } catch (TransportExceptionInterface) {
            DB::table('consultation_access_links')->where('token_hash', $hash)->delete();
            Log::warning('Unable to send consultation access email.', ['consultation_id' => $consultation->getKey()]);

            return false;
        }
    }

    public static function consume(int $reference, mixed $token): bool
    {
        if (! is_string($token) || preg_match('/\A[A-Za-z0-9]{64}\z/', $token) !== 1) {
            return false;
        }

        return DB::table('consultation_access_links')
            ->where('consultation_request_id', $reference)
            ->where('token_hash', hash('sha256', $token))
            ->where('expires_at', '>', now())
            ->delete() === 1;
    }
}
