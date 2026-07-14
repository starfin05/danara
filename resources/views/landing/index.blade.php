<!DOCTYPE html>
<html lang="id">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>DANARA | Solusi Pembiayaan Terpercaya</title>

    {{-- Google Font --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

    {{-- CSS Landing --}}
    <link rel="stylesheet" href="{{ asset('assets/css/landing.css') }}">

</head>

<body>

    @include('components.landing.navbar')

    @include('components.landing.hero')

    @include('components.landing.about')

    @include('components.landing.advantages')

    @include('components.landing.services')

    @include('components.landing.how-it-works')

    @include('components.landing.faq')

    @include('components.landing.cta')

    @include('components.landing.footer')

</body>

</html>
<script>

document.querySelectorAll('.faq-question').forEach(question=>{

    question.addEventListener('click',()=>{

        const answer=question.nextElementSibling;

        const icon=question.querySelector('span');

        if(answer.style.display==="block"){

            answer.style.display="none";

            icon.innerHTML="+";

        }else{

            answer.style.display="block";

            icon.innerHTML="−";

        }

    });

});

</script>