<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact Form</title>
    <link rel="stylesheet" href="{{ asset('css/sanitize.css') }}">
    <link rel="stylesheet" href="{{ asset('css/thanks.css') }}">
</head>

<body>
    <main>
        <div id="thanks__page">

            <div class="page__bg">Thank you</div>

            <div class="thanks__content">
                <p class="thanks__content--text">お問い合わせありがとうございました</p>
            
                <form class="thanks__button" action="/" method="GET">
                    <input type="hidden" name="home" value="1">
                    <button class="thanks__button--submit" type="submit">HOME</button>
                </form>
            </div>
        </div>
    </main>
</body>
</html>