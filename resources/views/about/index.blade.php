@extends('layouts.app')

@section('title', app()->getLocale() === 'en' ? 'About B-Realty' : 'À propos de B-Realty')

@push('styles')
    <style>
        .br-about {
            --about-green: #123e32;
            --about-teal: #087f78;
            --about-gold: #f1b348;
            color: #20332d
        }

        .br-about__hero {
            position: relative;
            overflow: hidden;
            background: linear-gradient(120deg, #102f27 0%, #1c5a48 68%, #237466 100%);
            color: #fff
        }

        .br-about__hero:after {
            position: absolute;
            right: -100px;
            bottom: -250px;
            width: 620px;
            height: 620px;
            border: 1px solid #ffffff1f;
            border-radius: 50%;
            box-shadow: 0 0 0 70px #ffffff08, 0 0 0 140px #ffffff05;
            content: ''
        }

        .br-about__hero-inner {
            position: relative;
            z-index: 1;
            max-width: 1180px;
            margin: auto;
            padding: clamp(68px, 10vw, 130px) 24px
        }

        .br-about__eyebrow {
            display: inline-block;
            color: #f8c86e;
            font-size: 12px;
            font-weight: 700;
            letter-spacing: .14em;
            text-transform: uppercase
        }

        .br-about__hero h1 {
            max-width: 820px;
            margin: 18px 0;
            font-size: clamp(38px, 6vw, 72px);
            line-height: 1.04;
            letter-spacing: -.05em
        }

        .br-about__hero p {
            max-width: 700px;
            margin: 0;
            color: #e0ece7;
            font-size: clamp(16px, 2vw, 19px);
            line-height: 1.75
        }

        .br-about__cta {
            display: inline-flex;
            margin-top: 28px;
            padding: 13px 19px;
            border-radius: 10px 0 14px 0;
            background: #f1b348;
            color: #183b30;
            font-size: 14px;
            font-weight: 700;
            text-decoration: none
        }

        .br-about__wrap {
            max-width: 1180px;
            margin: auto;
            padding: 0 24px
        }

        .br-about__intro {
            display: grid;
            grid-template-columns: .8fr 1.2fr;
            gap: clamp(28px, 7vw, 90px);
            padding: clamp(58px, 8vw, 100px) 0
        }

        .br-about__kicker {
            color: var(--about-teal);
            font-size: 12px;
            font-weight: 700;
            letter-spacing: .12em;
            text-transform: uppercase
        }

        .br-about h2 {
            margin: 10px 0 14px;
            color: #1d3029;
            font-size: clamp(27px, 3.5vw, 40px);
            line-height: 1.15;
            letter-spacing: -.035em
        }

        .br-about__copy p,
        .br-about__card p,
        .br-about__commitment p {
            margin: 0 0 14px;
            color: #58665f;
            font-size: 15px;
            line-height: 1.8
        }

        .br-about__split {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 22px;
            margin-bottom: clamp(55px, 8vw, 90px)
        }

        .br-about__panel {
            padding: 30px;
            border: 1px solid #e2eae6;
            border-radius: 18px;
            background: #f8faf9
        }

        .br-about__panel h2 {
            font-size: 27px
        }

        .br-about__services {
            padding: clamp(50px, 7vw, 82px) 0;
            background: #f2f7f4
        }

        .br-about__section-head {
            max-width: 660px;
            margin-bottom: 30px
        }

        .br-about__cards {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 16px
        }

        .br-about__card {
            padding: 25px;
            border: 1px solid #e1e9e5;
            border-radius: 16px;
            background: #fff
        }

        .br-about__number {
            display: inline-grid;
            place-items: center;
            width: 34px;
            height: 34px;
            border-radius: 50%;
            background: #dcefeb;
            color: #08746d;
            font-size: 13px;
            font-weight: 700
        }

        .br-about__card h3 {
            margin: 16px 0 9px;
            color: #20332d;
            font-size: 18px;
            line-height: 1.35
        }

        .br-about__card p {
            margin: 0;
            font-size: 14px
        }

        .br-about__why {
            display: grid;
            grid-template-columns: .85fr 1.15fr;
            gap: clamp(30px, 8vw, 100px);
            padding: clamp(58px, 8vw, 100px) 0
        }

        .br-about__list {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 12px;
            padding: 0;
            margin: 0;
            list-style: none
        }

        .br-about__list li {
            position: relative;
            padding: 15px 15px 15px 40px;
            border: 1px solid #e3ebe7;
            border-radius: 12px;
            color: #43534b;
            font-size: 14px;
            line-height: 1.55
        }

        .br-about__list li:before {
            position: absolute;
            left: 15px;
            top: 14px;
            color: var(--about-teal);
            font-weight: 800;
            content: '✓'
        }

        .br-about__commitment {
            margin: 0 0 72px;
            padding: clamp(28px, 5vw, 52px);
            border-radius: 20px;
            background: #123e32;
            color: #fff
        }

        .br-about__commitment h2 {
            color: #fff
        }

        .br-about__commitment p {
            max-width: 800px;
            color: #dce8e2
        }

        .br-about__signature {
            margin: 25px 0 0 !important;
            color: #f5c361 !important;
            font-weight: 700;
            letter-spacing: .02em
        }

        @media(max-width:850px) {

            .br-about__intro,
            .br-about__why {
                grid-template-columns: 1fr;
                gap: 18px
            }

            .br-about__cards {
                grid-template-columns: repeat(2, minmax(0, 1fr))
            }
        }

        @media(max-width:580px) {

            .br-about__cards,
            .br-about__split,
            .br-about__list {
                grid-template-columns: 1fr
            }

            .br-about__panel,
            .br-about__card {
                padding: 22px
            }

            .br-about__commitment {
                margin-bottom: 45px
            }
        }
    </style>
@endpush

@section('content')
    @php
        $english = app()->getLocale() === 'en';
    @endphp
    <div class="br-about">
        <section class="br-about__hero">
            <div class="br-about__hero-inner">
                <span class="br-about__eyebrow">{{ $english ? 'About B-Realty' : 'À propos de B-Realty' }}</span>
                <h2 style="color: white;">
                    {{ $english ? 'More than a real estate platform:' : 'Bien plus qu’une plateforme immobilière :' }}</h2>
                <h5 style="color: white;">
                    {{ $english ? 'Your bridge between the United States and the Democratic Republic of the Congo.' : 'Votre passerelle entre les États-Unis et la République démocratique du Congo.' }}
                </h5>
                <p>{{ $english ? 'We help individuals, investors, and members of the diaspora explore property opportunities and move their real estate plans forward across borders.' : 'Nous aidons les particuliers, les investisseurs et les membres de la diaspora à découvrir des opportunités et à faire avancer leurs projets immobiliers au-delà des frontières.' }}
                </p>
                <a class="br-about__cta"
                    href="{{ route('properties.index') }}">{{ $english ? 'Explore properties' : 'Découvrir les biens' }}
                    <span aria-hidden="true">&nbsp;→</span></a>
            </div>
        </section>

        <div class="br-about__wrap">
            <section class="br-about__intro">
                <div><span class="br-about__kicker">{{ $english ? 'Who we are' : 'Qui sommes-nous ?' }}</span>
                    <h2>{{ $english ? 'A connection between two real estate markets.' : 'Un lien entre deux marchés immobiliers.' }}
                    </h2>
                </div>
                <div class="br-about__copy">
                    <p>{{ $english ? 'B-REALTY is an international real estate platform designed to make it easier to access property opportunities between the United States and the Democratic Republic of the Congo.' : 'B-REALTY est une plateforme immobilière internationale conçue pour faciliter l’accès aux opportunités immobilières entre les États-Unis et la République démocratique du Congo.' }}
                    </p>
                    <p>{{ $english ? 'Our mission is to bring the American and Congolese real estate markets closer together and support individuals, investors, and diaspora communities with their property plans.' : 'Notre mission est de rapprocher les marchés immobiliers américain et congolais et d’accompagner les particuliers, les investisseurs et la diaspora dans leurs projets immobiliers.' }}
                    </p>
                    <p>{{ $english ? 'Whether you are looking to buy a home in the United States from Kinshasa, invest in real estate in the DRC from the United States, or find a place to rent, B-REALTY is here to support your journey.' : 'Que vous souhaitiez acheter une maison aux États-Unis depuis Kinshasa, investir dans l’immobilier en RDC depuis les États-Unis ou trouver un logement à louer, B-REALTY vous accompagne dans votre parcours.' }}
                    </p>
                </div>
            </section>

            <section class="br-about__split">
                <article class="br-about__panel"><span
                        class="br-about__kicker">{{ $english ? 'Our mission' : 'Notre mission' }}</span>
                    <h2>{{ $english ? 'Make real estate more accessible.' : 'Rendre l’immobilier plus accessible.' }}</h2>
                    <p>{{ $english ? 'We aim to make real estate more accessible, transparent, and simple for everyone, especially Congolese living abroad who want to invest, buy, or rent in their country of residence or origin.' : 'Rendre l’immobilier plus accessible, transparent et simple pour tous, particulièrement pour les Congolais vivant à l’étranger qui souhaitent investir, acheter ou louer dans leur pays d’accueil ou leur pays d’origine.' }}
                    </p>
                </article>
                <article class="br-about__panel"><span
                        class="br-about__kicker">{{ $english ? 'Our vision' : 'Notre vision' }}</span>
                    <h2>{{ $english ? 'Build a trusted bridge across borders.' : 'Créer un lien de référence au-delà des frontières.' }}
                    </h2>
                    <p>{{ $english ? 'We envision a leading real estate platform connecting Africa and the United States, making cross-border property projects easier to explore and creating opportunities for the African diaspora.' : 'Devenir une plateforme immobilière de référence reliant l’Afrique et les États-Unis, en facilitant les projets immobiliers internationaux et en créant des opportunités pour la diaspora africaine.' }}
                    </p>
                </article>
            </section>
        </div>

        <section class="br-about__services">
            <div class="br-about__wrap">
                <div class="br-about__section-head"><span
                        class="br-about__kicker">{{ $english ? 'What we do' : 'Nos services' }}</span>
                    <h2>{{ $english ? 'Support for every step of your property journey.' : 'Un accompagnement à chaque étape de votre projet.' }}
                    </h2>
                </div>
                <div class="br-about__cards">
                    <article class="br-about__card"><span class="br-about__number">01</span>
                        <h3>{{ $english ? 'Buying property' : 'Achat immobilier' }}</h3>
                        <p>{{ $english ? 'Explore properties listed for sale in the United States and the Democratic Republic of the Congo.' : 'Découvrez des propriétés proposées à l’achat aux États-Unis et en République démocratique du Congo.' }}
                        </p>
                    </article>
                    <article class="br-about__card"><span class="br-about__number">02</span>
                        <h3>{{ $english ? 'Renting a home' : 'Location immobilière' }}</h3>
                        <p>{{ $english ? 'Find houses, apartments, studios, and other properties that fit your needs and budget.' : 'Trouvez des maisons, appartements, studios et autres biens adaptés à vos besoins et à votre budget.' }}
                        </p>
                    </article>
                    <article class="br-about__card"><span class="br-about__number">03</span>
                        <h3>{{ $english ? 'Financing guidance' : 'Accompagnement au financement' }}</h3>
                        <p>{{ $english ? 'We can help connect you with financial partners who may offer property financing options, subject to their eligibility criteria and approval.' : 'Nous facilitons la mise en relation avec des partenaires financiers susceptibles de proposer des solutions de financement immobilier, sous réserve de leurs critères d’admissibilité et de leur approbation.' }}
                        </p>
                    </article>
                    <article class="br-about__card"><span class="br-about__number">04</span>
                        <h3>{{ $english ? 'International property investment' : 'Investissement immobilier international' }}
                        </h3>
                        <p>{{ $english ? 'Explore property investment possibilities between the United States and the DRC.' : 'Explorez les possibilités d’investissement immobilier entre les États-Unis et la RDC.' }}
                        </p>
                    </article>
                    <article class="br-about__card"><span class="br-about__number">05</span>
                        <h3>{{ $english ? 'Connecting with professionals' : 'Mise en relation avec des professionnels' }}
                        </h3>
                        <p>{{ $english ? 'Connect with real estate agents and other partner professionals who can support your project.' : 'Entrez en relation avec des agents immobiliers et d’autres professionnels partenaires pour être accompagné dans votre projet.' }}
                        </p>
                    </article>
                </div>
            </div>
        </section>

        <div class="br-about__wrap">
            <section class="br-about__why">
                <div><span class="br-about__kicker">{{ $english ? 'Why B-REALTY?' : 'Pourquoi choisir B-REALTY ?' }}</span>
                    <h2>{{ $english ? 'A platform designed around your goals.' : 'Une plateforme pensée autour de vos projets.' }}
                    </h2>
                </div>
                <ul class="br-about__list">
                    <li>{{ $english ? 'An international real estate focus.' : 'Une plateforme tournée vers l’immobilier international.' }}
                    </li>
                    <li>{{ $english ? 'Support shaped around diaspora needs.' : 'Un accompagnement adapté aux besoins de la diaspora.' }}
                    </li>
                    <li>{{ $english ? 'Property opportunities in the United States and DRC.' : 'Des opportunités immobilières aux États-Unis et en RDC.' }}
                    </li>
                    <li>{{ $english ? 'Guidance toward potential financing options.' : 'Une orientation vers des solutions de financement.' }}
                    </li>
                    <li>{{ $english ? 'Easier access to real estate professionals.' : 'Un accès facilité aux professionnels de l’immobilier.' }}
                    </li>
                    <li>{{ $english ? 'An experience built to simplify your project.' : 'Une expérience pensée pour simplifier votre projet immobilier.' }}
                    </li>
                </ul>
            </section>

            <section class="br-about__commitment">
                <span class="br-about__eyebrow">{{ $english ? 'Our commitment' : 'Notre engagement' }}</span>
                <h2>{{ $english ? 'Distance should not stand in the way of your property plans.' : 'La distance ne doit pas être un obstacle à votre projet immobilier.' }}
                </h2>
                <p>{{ $english ? 'At B-REALTY, we believe distance should not prevent you from moving forward with a real estate project.' : 'Chez B-REALTY, nous croyons que la distance ne doit pas être un obstacle à la réalisation d’un projet immobilier.' }}
                </p>
                <p class="br-about__signature">B-REALTY —
                    {{ $english ? 'Your real estate, without borders.' : 'Votre immobilier, sans frontières.' }}</p>
            </section>
        </div>
    </div>
@endsection
