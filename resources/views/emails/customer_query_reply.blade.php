<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>{{ __('query_reply') }}</title>
</head>

<body>
    <p>{{ __('eear') }} {{ $query->name }},</p>

    <p>{{ __('thank_you_for_reaching_to_us') }}</p>
    <p><strong>{{ $query->subject }}</strong></p>
    <p>{{ __('your_message:') }}</p>
    <blockquote>{{ $query->message }}</blockquote>

    <p>{{ __('our_reply:') }}</p>
    <blockquote>{{ $reply->reply }}</blockquote>

    <p>{{ __('if_you_have_further_questions_feel_free_to_reply_to_this_email.') }}</p>

    <p>{{ __('best_regards,') }}<br>{{ config('app.name') }} {{ __('support_team') }}</p>
</body>

</html>