<x-mail::message>
# مرحبًا {{ $employeeName }}

تفاصيل راتبك لشهر **{{ $monthName }}**:

**الراتب: {{ number_format((float) $salaryAmount, 2) }}**

مع تحيات,<br>
{{ config('app.name') }}
</x-mail::message>
