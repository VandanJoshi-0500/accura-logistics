@component('mail::message')
# Fleet Document Expiry Reminder

Hello Admin,

This is a notification that the **{{ $documentName }}** for vehicle **{{ $vehicleNo }}** is expiring in **{{ $daysLeft }} {{ $daysLeft === 1 ? 'day' : 'days' }}**.

**Expiry Date:** {{ $expiryDateFormatted }}

Please take the necessary action to renew the document.

@component('mail::button', ['url' => route('fleet')])
View All Fleets
@endcomponent

Thanks,<br>
{{ config('app.name') }}
@endcomponent
