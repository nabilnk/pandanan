@extends('layout.layout') 

@section('content')
<div class="container py-5">
    <h1 class="text-center mb-5">{{ $pageTitle }}</h1>

    <div class="row justify-content-center">
        <div class="col-lg-10">

            @if ($pageView === 'restoration')
                <!-- Konten Coral Reef Restoration -->
                <p>Pandanan Marine Technopark has been started in 2020 by collaboration of several bodies including local communities, divers, governments, universities, and private sectors. The objectives are to restore the coral reef ecosystem which has been destroyed, to provide a new income livelihood income, and to increase people awareness of coral reef conservation. These objectives was formulated into a simple conceptual framework and comprehensive, which is 3E (Ecology, Economy, and Education). A simple conceptual framework is very important because the program is focusing on local community empowerment. They do not want complicated thinking. Furthermore, they only think about direct and short term economic benefit.</p>
                <div class="text-center my-4"><img src="{{ asset('images/restoration_img.jpg') }}" alt="Restoration" class="img-fluid"></div>
                <p>... Tambahkan sisa konten statis di sini ...</p>
                
            @elseif ($pageView === 'ecotourism')
                <!-- Konten Ecotourism -->
                <p>The main objective of Pandanan Marine Technopark initiative is to restore the coral reef ecosystem which was destroyed by irresponsible human activities, such as fish bombing, use of cyanides, and coral mining. The restoration is required a lot of resources from budgets to human capitals. It is not only expensive but also need knowledgeable and skillful team members. In the long-term, the initiative should be able to finance itself with or without limited supports from others.</p>
                <div class="text-center my-4"><img src="{{ asset('images/ecotourism_img.jpg') }}" alt="Ecotourism" class="img-fluid"></div>
                <p>Pandanan Community members are trained for SCUBA diving.</p>
                <ul class="list-unstyled">
                    <li>- Try SCUBA Diving for the first experience divers.</li>
                    <li>- Fun SCUBA Diving for already certified divers.</li>
                    <li>- Coral Transplantation</li>
                    <li>- Coral Maintenance</li>
                    <li>- Snorkeling</li>
                    <li>- Sunrise trip</li>
                    <li>- Pelikan hill trekking</li>
                    <li>- Betoy Turtle Release</li>
                </ul>
                <p>Tour package order can be made through this <a href="{{ route('order.create') }}">link</a> or scan this QR code.</p>
                <div class="text-center my-4"><img src="{{ asset('images/qr_ecotourism.png') }}" alt="QR Code" style="max-width: 200px;"></div>
                
            @elseif ($pageView === 'internship')
                <!-- Konten Internship -->
                <p>Internship is open during the year with different assignment programs from a week to months. The internship can be taken by students, professionals, or public. There are several thematic programs such as experiencing SCUBA diving and certification, coral transplantation and maintenance, marine biology researches, marine species identification and inventarisation, helping diving service operation, social media enrichment, and local community empowerment. The internship is conducted in the field with village atmosphere.</p>
                <div class="text-center my-4"><img src="{{ asset('images/internship_img.jpg') }}" alt="Internship" class="img-fluid"></div>
                <p>... Tambahkan tautan pendaftaran dan email admin di sini ...</p>
                
            @endif

        </div>
    </div>
</div>
@endsection