@component('mail::message')
# Driving License Expiry Reminder

Hello Admin,

This is a notification that the driving license for driver **{{ $driverName }}** is expiring in 7 days.

**Expiry Date:** {{ \Carbon\Carbon::parse($expiryDate)->format('d F, Y') }}

Please take the necessary action to renew the license.

@component('mail::button', ['url' => route('driver')])
View All Drivers
@endcomponent

Thanks,<br>
{{ config('app.name') }}
@endcomponent
